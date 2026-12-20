<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewAggregationTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_rating_tracks_only_approved_reviews(): void
    {
        $category = Category::query()->create(['name' => 'Coffee', 'is_active' => true]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'rating_avg' => 0,
            'reviews_count' => 0,
        ]);

        $customer = User::factory()->create();

        $approved = Review::query()->create([
            'product_id' => $product->id,
            'user_id' => $customer->id,
            'rating' => 4,
            'title' => 'Solid everyday roast',
            'body' => 'Smooth and consistent.',
            'is_approved' => true,
        ]);

        $product->refresh();
        $this->assertSame(1, $product->reviews_count);
        $this->assertEquals(4.0, (float) $product->rating_avg);

        $pending = Review::query()->create([
            'product_id' => $product->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 1,
            'title' => 'Waiting for moderation',
            'body' => 'Pending review.',
            'is_approved' => false,
        ]);

        $product->refresh();
        $this->assertSame(1, $product->reviews_count);
        $this->assertEquals(4.0, (float) $product->rating_avg);

        $approved->update(['is_approved' => false]);
        $pending->update(['is_approved' => true, 'rating' => 2]);

        $product->refresh();
        $this->assertSame(1, $product->reviews_count);
        $this->assertEquals(2.0, (float) $product->rating_avg);

        $pending->delete();

        $product->refresh();
        $this->assertSame(0, $product->reviews_count);
        $this->assertEquals(0.0, (float) $product->rating_avg);
    }

    public function test_review_submission_creates_or_updates_customer_review(): void
    {
        $category = Category::query()->create(['name' => 'Bakery', 'is_active' => true]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
            'rating_avg' => 0,
            'reviews_count' => 0,
        ]);
        $user = User::factory()->create();

        $payload = [
            'rating' => 5,
            'title' => 'Great crust',
            'body' => 'Warm and fresh on arrival.',
        ];

        $this->actingAs($user)
            ->post(route('products.reviews.store', $product), $payload)
            ->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'rating' => 5,
            'is_approved' => true,
        ]);

        $this->actingAs($user)
            ->post(route('products.reviews.store', $product), [
                'rating' => 3,
                'title' => 'Updated thoughts',
                'body' => 'Good but arrived slightly cool.',
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('reviews', 1);
        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'rating' => 3,
        ]);

        $product->refresh();
        $this->assertSame(1, $product->reviews_count);
        $this->assertEquals(3.0, (float) $product->rating_avg);
    }
}
