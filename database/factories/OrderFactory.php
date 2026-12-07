<?php

namespace Database\Factories;

use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 120, 1450);
        $deliveryFee = fake()->randomElement([0, 15, 25]);
        $discount = fake()->boolean(30) ? round($subtotal * 0.1, 2) : 0;
        $total = max(0, $subtotal - $discount + $deliveryFee);
        $status = fake()->randomElement(OrderStatus::cases());

        return [
            'order_number' => 'QM-'.now()->format('ymd').'-'.strtoupper(Str::random(5)),
            'user_id' => User::query()->inRandomOrder()->value('id') ?? User::factory(),
            'delivery_zone_id' => DeliveryZone::query()->inRandomOrder()->value('id') ?? 1,
            'delivery_type' => fake()->randomElement(DeliveryType::cases()),
            'status' => $status,
            'payment_method' => fake()->randomElement(PaymentMethod::cases()),
            'payment_status' => $status === OrderStatus::Delivered ? PaymentStatus::Paid : PaymentStatus::Pending,
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'delivery_fee' => $deliveryFee,
            'tax_amount' => 0,
            'tip_amount' => fake()->randomElement([0, 10, 20]),
            'total' => $total,
            'cashback_earned' => round($total * 0.02, 2),
            'shipping_snapshot' => [
                'label' => 'Home',
                'zone_name' => 'Maadi',
                'city' => 'Cairo',
                'street' => fake()->streetAddress(),
                'building' => (string) fake()->buildingNumber(),
                'formatted' => fake()->streetAddress().', Maadi, Cairo',
            ],
            'estimated_delivery_at' => now()->addMinutes(30),
        ];
    }
}
