<?php

namespace Database\Factories;

use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Store>
 */
class StoreFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 9999),
            'domain' => null,
            'tagline' => fake()->sentence(8),
            'description' => fake()->paragraph(2),
            'email' => fake()->safeEmail(),
            'phone' => '+20 100 '.fake()->numerify('### ####'),
            'address' => fake()->streetAddress(),
            'city' => fake()->randomElement(['Cairo', 'Alexandria', 'Giza', 'Menofia']),
            'currency' => 'EGP',
            'timezone' => 'Africa/Cairo',
            'primary_color' => '#1F6F50',
            'is_active' => true,
            'is_default' => false,
        ];
    }
}
