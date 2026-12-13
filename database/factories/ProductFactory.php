<?php

namespace Database\Factories;

use App\Enums\ProductBadge;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = ucfirst(fake()->unique()->words(3, true));
        $price = fake()->randomFloat(2, 18, 420);

        return [
            'category_id' => Category::query()->inRandomOrder()->value('id') ?? 1,
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 9999),
            'sku' => 'QM-'.strtoupper(Str::random(6)),
            'barcode' => fake()->ean13(),
            'short_description' => fake()->sentence(10),
            'description' => fake()->paragraph(3),
            'price' => $price,
            'compare_at_price' => fake()->boolean(30) ? round($price * 1.22, 2) : null,
            'cost_price' => round($price * 0.68, 2),
            'unit_label' => fake()->randomElement(['1 pc', '500g', '1 kg', '250ml', '1 L', '6 pcs']),
            'stock_quantity' => fake()->numberBetween(0, 85),
            'low_stock_threshold' => 10,
            'weight_grams' => fake()->numberBetween(100, 1500),
            'badge' => fake()->boolean(45) ? fake()->randomElement(ProductBadge::cases()) : null,
            'origin' => fake()->randomElement(['Egypt', 'Fayoum', 'Alexandria', 'Beheira', 'Imported']),
            'rating_avg' => fake()->randomFloat(2, 3.8, 5.0),
            'reviews_count' => fake()->numberBetween(2, 48),
            'sales_count' => fake()->numberBetween(5, 320),
            'is_featured' => fake()->boolean(25),
            'is_flash_deal' => false,
            'is_active' => true,
        ];
    }

    public function flashDeal(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_flash_deal' => true,
            'badge' => ProductBadge::FlashDrop,
            'compare_at_price' => round((float) $attributes['price'] * 1.35, 2),
            'flash_ends_at' => now()->addHours(fake()->numberBetween(6, 36)),
        ]);
    }
}
