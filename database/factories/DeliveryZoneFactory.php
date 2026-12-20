<?php

namespace Database\Factories;

use App\Models\DeliveryZone;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<DeliveryZone>
 */
class DeliveryZoneFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->city(),
            'city' => 'Cairo',
            'hub_name' => 'QuickHub '.fake()->lastName(),
            'hub_code' => 'QH-'.strtoupper(Str::random(6)),
            'delivery_fee' => 20,
            'min_order_amount' => 0,
            'free_delivery_threshold' => 450,
            'eta_minutes' => 25,
            'coverage_notes' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
