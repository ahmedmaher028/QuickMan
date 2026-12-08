<?php

namespace App\Actions\Orders;

use App\Actions\Coupons\ApplyCouponAction;
use App\Actions\Inventory\AdjustStockAction;
use App\DTOs\CheckoutData;
use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Events\OrderPlaced;
use App\Exceptions\EmptyCartException;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\ZoneUnavailableException;
use App\Models\Address;
use App\Models\Cart;
use App\Models\DeliverySlot;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\User;
use App\Services\CartService;
use App\Services\CheckoutCalculator;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PlaceOrderAction
{
    public function __construct(
        private readonly CheckoutCalculator $calculator,
        private readonly ApplyCouponAction $applyCoupon,
        private readonly AdjustStockAction $adjustStock,
        private readonly PaymentGatewayManager $payments,
        private readonly CartService $cartService,
    ) {}

    public function execute(User $user, Cart $cart, CheckoutData $data): Order
    {
        $cart->loadMissing('items.product');

        if ($cart->isEmpty()) {
            throw new EmptyCartException;
        }

        $zone = DeliveryZone::query()->findOrFail($data->zoneId);
        if (! $zone->is_active) {
            throw new ZoneUnavailableException($zone->name);
        }

        $address = Address::query()->with('deliveryZone')->where('user_id', $user->id)->findOrFail($data->addressId);

        foreach ($cart->items as $item) {
            if (! $item->product || ! $item->product->is_active || $item->quantity > $item->product->stock_quantity) {
                throw new InsufficientStockException(
                    $item->product?->name ?? 'Item',
                    $item->quantity,
                    $item->product?->stock_quantity ?? 0,
                );
            }
        }

        $coupon = null;
        if ($data->couponCode) {
            $coupon = $this->applyCoupon->execute($data->couponCode, $cart->subtotal(), $user);
        }

        $summary = $this->calculator->calculate(
            cart: $cart,
            deliveryType: $data->deliveryType,
            zone: $zone,
            coupon: $coupon,
            user: $user,
            tipAmount: $data->tipAmount,
        );

        $order = DB::transaction(function () use ($user, $cart, $data, $zone, $address, $coupon, $summary): Order {
            $slot = null;
            if ($data->deliveryType === DeliveryType::QuickDawn && $data->deliverySlotId) {
                $slot = DeliverySlot::query()->lockForUpdate()->find($data->deliverySlotId);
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
                'delivery_type' => $data->deliveryType,
                'status' => OrderStatus::Pending,
                'payment_method' => $data->paymentMethod,
                'subtotal' => $summary->subtotal,
                'discount_amount' => $summary->discountAmount,
                'delivery_fee' => $summary->deliveryFee,
                'tax_amount' => $summary->taxAmount,
                'tip_amount' => $summary->tipAmount,
                'total' => $summary->total,
                'cashback_earned' => $summary->estimatedCashback,
                'coupon_code' => $coupon?->code,
                'shipping_snapshot' => $address->toSnapshot(),
                'notes' => $data->notes,
                'leave_at_door' => $data->leaveAtDoor,
                'estimated_delivery_at' => $data->deliveryType === DeliveryType::QuickNow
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

                $this->adjustStock->decrement($item->product, $item->quantity);
            }

            if ($coupon) {
                $coupon->increment('times_used');
            }

            $charge = $this->payments->driver($data->paymentMethod)->charge($order);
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

        OrderPlaced::dispatch($order);

        return $order;
    }
}
