<?php

namespace Database\Seeders;

use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\SupportTicketStatus;
use App\Enums\UserRole;
use App\Enums\WalletTransactionType;
use App\Models\ActivityLog;
use App\Models\Address;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\Review;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\SupportTicket;
use App\Models\TicketMessage;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CommerceSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::query()->where('role', UserRole::Customer->value)->get();
        $riders = User::query()->where('role', UserRole::Rider->value)->get();
        $supportAgent = User::query()->where('role', UserRole::SupportAgent->value)->first();
        $zones = DeliveryZone::all();
        $products = Product::all();

        if ($customers->isEmpty() || $zones->isEmpty() || $products->isEmpty()) {
            return;
        }

        // Seed addresses for customers
        foreach ($customers as $i => $customer) {
            $zone = $zones[$i % $zones->count()];
            Address::query()->firstOrCreate(
                ['user_id' => $customer->id, 'label' => 'Home'],
                [
                    'delivery_zone_id' => $zone->id,
                    'street' => 'Road '.(9 + $i).', Block '.($i + 1),
                    'building' => (string) (12 + $i * 3),
                    'floor' => (string) (($i % 5) + 1),
                    'apartment' => (string) (10 + $i),
                    'landmark' => 'Near '.$zone->hub_name,
                    'phone' => $customer->phone,
                    'is_default' => true,
                ]
            );
        }

        // Seed 18 realistic orders spanning the last 14 days
        $statuses = [
            OrderStatus::Delivered, OrderStatus::Delivered, OrderStatus::Delivered, OrderStatus::Delivered,
            OrderStatus::Delivered, OrderStatus::Delivered,
            OrderStatus::NearYou, OrderStatus::OutForDelivery,
            OrderStatus::ReadyForPickup, OrderStatus::ReadyForPickup,
            OrderStatus::Packed, OrderStatus::Packed,
            OrderStatus::Preparing, OrderStatus::Confirmed,
            OrderStatus::Pending, OrderStatus::Pending,
            OrderStatus::Cancelled, OrderStatus::Refunded,
        ];

        foreach ($statuses as $idx => $status) {
            $orderNumber = sprintf('QM-2612-%04d', 1001 + $idx);
            if (Order::query()->where('order_number', $orderNumber)->exists()) {
                continue;
            }

            $customer = $customers[$idx % $customers->count()];
            $address = $customer->defaultAddress ?? $customer->addresses()->first();
            $zone = $address?->deliveryZone ?? $zones->first();
            $pickedProducts = $products->random(rand(2, 5));
            $subtotal = 0;

            $itemsPayload = [];
            foreach ($pickedProducts as $product) {
                $qty = rand(1, 3);
                $lineTotal = round((float) $product->price * $qty, 2);
                $subtotal += $lineTotal;
                $itemsPayload[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'unit_label' => $product->unit_label,
                    'image_path' => $product->image_path,
                    'unit_price' => $product->price,
                    'quantity' => $qty,
                    'line_total' => $lineTotal,
                ];
            }

            $riderStatuses = [
                OrderStatus::NearYou,
                OrderStatus::OutForDelivery,
                OrderStatus::Delivered,
                OrderStatus::Refunded,
            ];

            $deliveryFee = $subtotal >= (float) $zone->free_delivery_threshold ? 0 : (float) $zone->delivery_fee;
            $discount = $idx % 3 === 0 ? round($subtotal * 0.1, 2) : 0;
            $tip = in_array($status, [OrderStatus::Delivered, OrderStatus::NearYou, OrderStatus::OutForDelivery], true) ? [0, 10, 15, 20][$idx % 4] : 0;
            $total = max(0, $subtotal - $discount + $deliveryFee + $tip);
            $createdAt = now()->subDays(13 - min(13, intdiv($idx * 13, count($statuses))))->subHours(rand(0, 8));
            $step = $status === OrderStatus::Refunded ? 8 : $status->step();

            $order = Order::query()->create([
                'order_number' => $orderNumber,
                'user_id' => $customer->id,
                'rider_id' => in_array($status, $riderStatuses, true) && $riders->isNotEmpty() ? $riders->random()->id : null,
                'delivery_zone_id' => $zone->id,
                'address_id' => $address?->id,
                'delivery_type' => $idx % 3 === 0 ? DeliveryType::QuickDawn : DeliveryType::QuickNow,
                'status' => $status,
                'payment_method' => [PaymentMethod::CashOnDelivery, PaymentMethod::Card, PaymentMethod::Wallet][$idx % 3],
                'payment_status' => $status === OrderStatus::Delivered ? PaymentStatus::Paid : ($status === OrderStatus::Refunded ? PaymentStatus::Refunded : PaymentStatus::Pending),
                'payment_reference' => $idx % 3 !== 0 ? 'PAY-'.strtoupper(Str::random(8)) : null,
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'delivery_fee' => $deliveryFee,
                'tax_amount' => 0,
                'tip_amount' => $tip,
                'total' => $total,
                'cashback_earned' => $status === OrderStatus::Delivered ? round($total * $customer->cashbackRate(), 2) : 0,
                'shipping_snapshot' => $address ? $address->toSnapshot() : ['formatted' => $zone->name.', '.$zone->city, 'zone_name' => $zone->name, 'city' => $zone->city],
                'leave_at_door' => $idx % 2 === 0,
                'estimated_delivery_at' => $createdAt->copy()->addMinutes((int) $zone->eta_minutes),
                'confirmed_at' => $step >= 2 ? $createdAt->copy()->addMinutes(2) : null,
                'preparing_at' => $step >= 3 ? $createdAt->copy()->addMinutes(5) : null,
                'packed_at' => $step >= 4 ? $createdAt->copy()->addMinutes(9) : null,
                'ready_for_pickup_at' => $step >= 5 ? $createdAt->copy()->addMinutes(12) : null,
                'dispatched_at' => $step >= 6 ? $createdAt->copy()->addMinutes(14) : null,
                'near_you_at' => $step >= 7 ? $createdAt->copy()->addMinutes(21) : null,
                'delivered_at' => $status === OrderStatus::Delivered || $status === OrderStatus::Refunded ? $createdAt->copy()->addMinutes(26) : null,
                'cancelled_at' => $status === OrderStatus::Cancelled ? $createdAt->copy()->addMinutes(7) : null,
                'cancellation_reason' => $status === OrderStatus::Cancelled ? 'Customer updated schedule' : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            foreach ($itemsPayload as $row) {
                OrderItem::query()->create(array_merge($row, ['order_id' => $order->id]));
            }

            OrderStatusHistory::query()->create([
                'order_id' => $order->id,
                'changed_by' => $customer->id,
                'from_status' => null,
                'to_status' => OrderStatus::Pending,
                'note' => 'Order placed via QuickMan storefront.',
                'created_at' => $createdAt,
            ]);

            if ($status !== OrderStatus::Pending) {
                OrderStatusHistory::query()->create([
                    'order_id' => $order->id,
                    'changed_by' => $supportAgent?->id,
                    'from_status' => OrderStatus::Pending,
                    'to_status' => $status,
                    'note' => 'Status updated by QuickHub operations.',
                    'created_at' => $createdAt->copy()->addMinutes(10),
                ]);
            }
        }

        // Seed a demo QuickPass subscription for the primary demo customer.
        $demoCustomer = $customers->firstWhere('email', 'customer@quickman.eg');
        $demoPlan = SubscriptionPlan::query()->where('slug', 'quickpass-plus-monthly')->first();
        if ($demoCustomer && $demoPlan) {
            $existingSubscription = Subscription::query()
                ->withoutGlobalScope('store')
                ->where('user_id', $demoCustomer->id)
                ->where('store_id', $demoCustomer->store_id)
                ->whereIn('status', ['active', 'cancelled'])
                ->exists();

            if (! $existingSubscription) {
                $startsAt = now();
                $endsAt = now()->addDays((int) $demoPlan->duration_days);
                Subscription::query()->create([
                    'store_id' => $demoCustomer->store_id,
                    'user_id' => $demoCustomer->id,
                    'subscription_plan_id' => $demoPlan->id,
                    'status' => 'active',
                    'starts_at' => $startsAt,
                    'ends_at' => $endsAt,
                    'price_paid' => $demoPlan->price,
                    'payment_method' => 'card',
                    'auto_renew' => true,
                ]);
                $demoCustomer->update([
                    'is_quickpass_member' => true,
                    'quickpass_expires_at' => $endsAt,
                ]);
            }
        }

        // Seed Wallet Transactions
        foreach ($customers->take(6) as $idx => $customer) {
            WalletTransaction::query()->firstOrCreate(
                ['reference' => 'WLT-BONUS-'.str_pad((string) $customer->id, 4, '0', STR_PAD_LEFT)],
                [
                    'user_id' => $customer->id,
                    'type' => WalletTransactionType::Bonus,
                    'amount' => 50.00,
                    'balance_after' => (float) $customer->wallet_balance,
                    'description' => 'QuickMan welcome wallet bonus',
                ]
            );
        }

        // Seed Reviews
        $reviewTexts = [
            ['rating' => 5, 'title' => 'Warm on arrival!', 'body' => 'Legitimately arrived still warm in 21 minutes. Best sourdough in Maadi.'],
            ['rating' => 5, 'title' => 'Super fresh quality', 'body' => 'Packed neatly in chilled bags, zero bruised produce. Ordering again tomorrow morning.'],
            ['rating' => 4, 'title' => 'Great taste, fast rider', 'body' => 'QuickMan rider was polite and followed the leave-at-door note cleanly.'],
            ['rating' => 5, 'title' => 'My daily staple', 'body' => 'Switched our whole office coffee & breakfast drop to QuickDawn slots.'],
        ];

        foreach ($products->take(10) as $idx => $product) {
            $customer = $customers[$idx % $customers->count()];
            $copy = $reviewTexts[$idx % count($reviewTexts)];

            Review::query()->firstOrCreate(
                ['user_id' => $customer->id, 'product_id' => $product->id],
                [
                    'rating' => $copy['rating'],
                    'title' => $copy['title'],
                    'body' => $copy['body'],
                    'is_verified_purchase' => true,
                    'is_approved' => $idx !== 9, // Keep one pending review for admin moderation queue
                ]
            );
        }

        // Seed Wishlists
        foreach ($customers->take(4) as $customer) {
            foreach ($products->random(3) as $product) {
                Wishlist::query()->firstOrCreate([
                    'user_id' => $customer->id,
                    'product_id' => $product->id,
                ]);
            }
        }

        // Seed Support Tickets
        $tickets = [
            ['subject' => 'Missing mint bunch from morning order', 'category' => 'order', 'priority' => 'high', 'status' => SupportTicketStatus::Open],
            ['subject' => 'How do I activate QuickPass annual billing?', 'category' => 'quickpass', 'priority' => 'normal', 'status' => SupportTicketStatus::InProgress],
            ['subject' => 'Delivery zone expansion inquiry for Shorouk City', 'category' => 'coverage', 'priority' => 'low', 'status' => SupportTicketStatus::Resolved],
        ];

        foreach ($tickets as $idx => $t) {
            $number = 'TKT-2612-'.str_pad((string) ($idx + 101), 3, '0', STR_PAD_LEFT);
            $customer = $customers[$idx % $customers->count()];
            $ticket = SupportTicket::query()->firstOrCreate(
                ['ticket_number' => $number],
                [
                    'user_id' => $customer->id,
                    'assigned_to' => $supportAgent?->id,
                    'subject' => $t['subject'],
                    'category' => $t['category'],
                    'priority' => $t['priority'],
                    'status' => $t['status'],
                    'resolved_at' => $t['status'] === SupportTicketStatus::Resolved ? now()->subDay() : null,
                ]
            );

            if ($ticket->messages()->count() === 0) {
                TicketMessage::query()->create([
                    'support_ticket_id' => $ticket->id,
                    'user_id' => $customer->id,
                    'body' => 'Hi QuickMan team, reaching out regarding: '.$t['subject'].'. Thanks for the quick help!',
                    'is_staff_reply' => false,
                ]);

                if ($supportAgent && $t['status'] !== SupportTicketStatus::Open) {
                    TicketMessage::query()->create([
                        'support_ticket_id' => $ticket->id,
                        'user_id' => $supportAgent->id,
                        'body' => 'Hi '.$customer->name.'! We have reviewed your request and applied a QuickWallet check. Let us know if you need anything else.',
                        'is_staff_reply' => true,
                    ]);
                }
            }
        }

        // Seed sample audit log entries
        if (ActivityLog::query()->count() === 0) {
            $admin = User::query()->where('email', 'admin@quickman.eg')->first();
            ActivityLog::query()->create([
                'user_id' => $admin?->id,
                'event' => 'seeded',
                'description' => 'Initialized QuickMan marketplace catalog, hubs, and operations data.',
                'properties' => ['zones' => $zones->count(), 'products' => $products->count()],
            ]);
        }
    }
}
