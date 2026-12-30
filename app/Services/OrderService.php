<?php

namespace App\Services;

use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\WalletTransactionType;
use App\Exceptions\EmptyCartException;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidOrderTransitionException;
use App\Exceptions\ZoneUnavailableException;
use App\Models\Address;
use App\Models\Cart;
use App\Models\DeliverySlot;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\User;
use App\Notifications\OrderConfirmationNotification;
use App\Notifications\OrderStatusUpdatedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        private readonly CheckoutCalculator $calculator,
        private readonly CouponService $coupons,
        private readonly InventoryService $inventory,
        private readonly PaymentService $payments,
        private readonly CartService $cartService,
        private readonly WalletService $wallet,
        private readonly AnalyticsService $analytics,
    ) {}

    public function place(User $user, Cart $cart, array $data): Order
    {
        $cart->loadMissing('items.product');

        if ($cart->isEmpty()) {
            throw new EmptyCartException;
        }

        $zoneId = (int) $data['delivery_zone_id'];
        $addressId = (int) $data['address_id'];
        $deliveryType = $data['delivery_type'] instanceof DeliveryType
            ? $data['delivery_type']
            : DeliveryType::from($data['delivery_type']);
        $paymentMethod = $data['payment_method'] instanceof PaymentMethod
            ? $data['payment_method']
            : PaymentMethod::from($data['payment_method']);
        $deliverySlotId = isset($data['delivery_slot_id']) ? (int) $data['delivery_slot_id'] : null;
        $couponCode = filled($data['coupon_code'] ?? null) ? strtoupper(trim((string) $data['coupon_code'])) : null;
        $notes = $data['notes'] ?? null;
        $tipAmount = max(0.0, (float) ($data['tip_amount'] ?? 0));
        $leaveAtDoor = (bool) ($data['leave_at_door'] ?? false);

        $zone = DeliveryZone::query()->findOrFail($zoneId);
        if (! $zone->is_active) {
            throw new ZoneUnavailableException($zone->displayName());
        }

        $address = Address::query()->with('deliveryZone')->where('user_id', $user->id)->findOrFail($addressId);

        foreach ($cart->items as $item) {
            if (! $item->product || ! $item->product->is_active || $item->quantity > $item->product->stock_quantity) {
                throw new InsufficientStockException(
                    $item->product?->displayName() ?? 'Item',
                    $item->quantity,
                    $item->product?->stock_quantity ?? 0,
                );
            }
        }

        $coupon = null;
        if ($couponCode) {
            $coupon = $this->coupons->validate($couponCode, $cart->subtotal(), $user);
        }

        $summary = $this->calculator->calculate(
            cart: $cart,
            deliveryType: $deliveryType,
            zone: $zone,
            coupon: $coupon,
            user: $user,
            tipAmount: $tipAmount,
        );

        $order = DB::transaction(function () use (
            $user,
            $cart,
            $deliveryType,
            $paymentMethod,
            $deliverySlotId,
            $notes,
            $leaveAtDoor,
            $zone,
            $address,
            $coupon,
            $summary,
        ): Order {
            $slot = null;
            if ($deliveryType === DeliveryType::QuickDawn && $deliverySlotId) {
                $slot = DeliverySlot::query()->lockForUpdate()->find($deliverySlotId);
                if ($slot && $slot->hasCapacity()) {
                    $slot->increment('reserved_count');
                }
            }

            $order = Order::query()->create([
                'order_number' => 'QM-'.now()->format('ym').'-'.strtoupper(Str::random(5)),
                'user_id' => $user->id,
                'delivery_zone_id' => $zone->id,
                'delivery_slot_id' => $slot?->id,
                'address_id' => $address->id,
                'coupon_id' => $coupon?->id,
                'subscription_id' => $summary['subscription_id'] ?? null,
                'delivery_type' => $deliveryType,
                'status' => OrderStatus::Pending,
                'payment_method' => $paymentMethod,
                'subtotal' => $summary['subtotal'],
                'discount_amount' => $summary['discount_amount'],
                'subscription_discount_amount' => $summary['subscription_discount_amount'] ?? 0,
                'delivery_fee' => $summary['delivery_fee'],
                'tax_amount' => $summary['tax_amount'],
                'tip_amount' => $summary['tip_amount'],
                'total' => $summary['total'],
                'cashback_earned' => $summary['estimated_cashback'],
                'coupon_code' => $coupon?->code,
                'shipping_snapshot' => $address->toSnapshot(),
                'notes' => $notes,
                'leave_at_door' => $leaveAtDoor,
                'estimated_delivery_at' => $deliveryType === DeliveryType::QuickNow
                    ? now()->addMinutes((int) $zone->eta_minutes)
                    : ($slot ? $slot->slot_date->copy()->setTimeFromTimeString((string) $slot->starts_at) : now()->addDay()),
            ]);

            foreach ($cart->items as $item) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'product_sku' => $item->product->sku,
                    'unit_label' => $item->product->unit_label,
                    'image_path' => $item->product->image_path,
                    'unit_price' => $item->product->price,
                    'quantity' => $item->quantity,
                    'line_total' => $item->lineTotal(),
                ]);

                $this->inventory->decrement($item->product, $item->quantity);
            }

            if ($coupon) {
                $coupon->increment('times_used');
            }

            $charge = $this->payments->charge($order, $paymentMethod);
            $order->update([
                'payment_status' => $charge['status'],
                'payment_reference' => $charge['reference'],
            ]);

            OrderStatusHistory::query()->create([
                'order_id' => $order->id,
                'changed_by' => $user->id,
                'from_status' => null,
                'to_status' => OrderStatus::Pending,
                'note' => $charge['message'],
            ]);

            $this->cartService->clear($cart);

            return $order->load(['items', 'deliveryZone', 'deliverySlot', 'user']);
        });

        $this->analytics->forgetCache();

        if ($order->user) {
            $order->user->notify(new OrderConfirmationNotification($order));
        }

        return $order;
    }

    public function transition(Order $order, OrderStatus $nextStatus, ?User $actor = null, ?string $note = null): Order
    {
        $from = $order->status;

        if ($from === $nextStatus) {
            return $order;
        }

        if (! $from->canTransitionTo($nextStatus)) {
            throw new InvalidOrderTransitionException($from, $nextStatus);
        }

        DB::transaction(function () use ($order, $from, $nextStatus, $actor, $note): void {
            $timestamps = match ($nextStatus) {
                OrderStatus::Confirmed => ['confirmed_at' => now()],
                OrderStatus::Preparing => ['preparing_at' => now()],
                OrderStatus::Packed => ['packed_at' => now()],
                OrderStatus::ReadyForPickup => ['ready_for_pickup_at' => now()],
                OrderStatus::OutForDelivery => ['dispatched_at' => now()],
                OrderStatus::NearYou => ['near_you_at' => now()],
                OrderStatus::Delivered => [
                    'delivered_at' => now(),
                    'payment_status' => PaymentStatus::Paid,
                ],
                OrderStatus::Cancelled => ['cancelled_at' => now(), 'cancellation_reason' => $note],
                OrderStatus::Refunded => ['payment_status' => PaymentStatus::Refunded],
                default => [],
            };

            $order->update(array_merge(['status' => $nextStatus], $timestamps));

            OrderStatusHistory::query()->create([
                'order_id' => $order->id,
                'changed_by' => $actor?->id,
                'from_status' => $from,
                'to_status' => $nextStatus,
                'note' => $note ?? __('flash.order.transitioned', ['status' => $nextStatus->label()]),
            ]);
        });

        $order->refresh();

        $this->analytics->forgetCache();
        $order->loadMissing('user');

        if ($order->user) {
            $order->user->notify(new OrderStatusUpdatedNotification($order, $nextStatus));

            if ($nextStatus === OrderStatus::Delivered && (float) $order->cashback_earned > 0) {
                $points = (int) round((float) $order->total * config('quickman.loyalty.points_per_egp', 1));
                $order->user->increment('loyalty_points', $points);

                $this->wallet->credit(
                    user: $order->user,
                    amount: (float) $order->cashback_earned,
                    type: WalletTransactionType::Cashback,
                    description: __('flash.order.cashback_description', ['number' => $order->order_number]),
                    order: $order,
                );
            }
        }

        return $order;
    }

    public function cancel(Order $order, ?User $actor = null, ?string $reason = null): Order
    {
        $order->loadMissing('items.product', 'user');

        $cancelled = $this->transition($order, OrderStatus::Cancelled, $actor, $reason ?? __('flash.order.cancelled_default'));

        if ($cancelled->payment_status === PaymentStatus::Paid) {
            $this->payments->refund($cancelled, $reason);
            $cancelled->update(['payment_status' => PaymentStatus::Refunded]);
        }

        $cancelled->loadMissing('items.product', 'deliverySlot');

        foreach ($cancelled->items as $item) {
            if ($item->product) {
                $item->product->increment('stock_quantity', $item->quantity);
            }
        }

        if ($cancelled->deliverySlot && $cancelled->deliverySlot->reserved_count > 0) {
            $cancelled->deliverySlot->decrement('reserved_count');
        }

        $this->analytics->forgetCache();

        return $cancelled;
    }

    public function reorder(Order $order): int
    {
        $order->loadMissing('items.product');
        $added = 0;

        foreach ($order->items as $item) {
            if ($item->product && $item->product->is_active && $item->product->stock_quantity > 0) {
                $qty = min($item->quantity, $item->product->stock_quantity);
                $this->cartService->addProduct($item->product, $qty);
                $added++;
            }
        }

        return $added;
    }
}
