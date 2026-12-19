<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_featured_categories_and_products(): void
    {
        $category = Category::query()->create([
            'name' => 'Bakery',
            'is_featured' => true,
            'is_active' => true,
        ]);

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Country Sourdough Boule',
            'is_featured' => true,
            'is_active' => true,
            'stock_quantity' => 10,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($category->name)
            ->assertSee($product->name);
    }

    public function test_shop_page_filters_products_by_category_and_search(): void
    {
        $bakery = Category::query()->create(['name' => 'Bakery', 'is_active' => true]);
        $produce = Category::query()->create(['name' => 'Farm Produce', 'is_active' => true]);

        $bread = Product::factory()->create([
            'category_id' => $bakery->id,
            'name' => 'Fayoum Sourdough Loaf',
            'is_active' => true,
        ]);

        $apples = Product::factory()->create([
            'category_id' => $produce->id,
            'name' => 'Wadi El Natrun Apples',
            'is_active' => true,
        ]);

        $this->get(route('shop.index'))
            ->assertOk()
            ->assertSee($bread->name)
            ->assertSee($apples->name);

        $this->get(route('shop.index', ['category' => $bakery->slug]))
            ->assertOk()
            ->assertSee($bread->name)
            ->assertDontSee($apples->name);

        $this->get(route('shop.index', ['q' => 'Apples']))
            ->assertOk()
            ->assertSee($apples->name)
            ->assertDontSee($bread->name);

        $this->get(route('categories.show', $bakery))
            ->assertOk()
            ->assertSee($bread->name)
            ->assertDontSee($apples->name);
    }

    public function test_product_page_shows_only_approved_reviews(): void
    {
        $category = Category::query()->create(['name' => 'Coffee', 'is_active' => true]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Yirgacheffe Roast',
            'is_active' => true,
        ]);

        $customer = User::factory()->create(['name' => 'Mona Hassan']);

        Review::query()->create([
            'product_id' => $product->id,
            'user_id' => $customer->id,
            'rating' => 5,
            'title' => 'Bright and floral',
            'body' => 'Crisp acidity and a clean finish.',
            'is_approved' => true,
        ]);

        Review::query()->create([
            'product_id' => $product->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 1,
            'title' => 'Unmoderated review',
            'body' => 'This pending review should stay hidden.',
            'is_approved' => false,
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Crisp acidity and a clean finish.')
            ->assertDontSee('This pending review should stay hidden.');
    }

    public function test_cart_item_can_be_added_updated_and_removed(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'name' => 'Fresh Milk',
            'price' => 42,
            'stock_quantity' => 10,
        ]);

        $this->actingAs($user)
            ->post(route('cart.add', $product), ['quantity' => 2])
            ->assertRedirect();

        $item = CartItem::query()->where('product_id', $product->id)->firstOrFail();
        $this->assertSame(2, $item->quantity);

        $this->actingAs($user)
            ->patch(route('cart.update', $item), ['quantity' => 3])
            ->assertRedirect();

        $this->assertSame(3, $item->fresh()->quantity);

        $this->actingAs($user)
            ->delete(route('cart.remove', $item))
            ->assertRedirect();

        $this->assertDatabaseMissing('cart_items', ['id' => $item->id]);
    }

    public function test_adding_more_than_available_stock_fails_gracefully(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock_quantity' => 3]);

        $this->actingAs($user)
            ->post(route('cart.add', $product), ['quantity' => 5])
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('cart_items', ['product_id' => $product->id]);
    }

    public function test_customer_cannot_change_another_customers_cart_item(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $product = Product::factory()->create(['stock_quantity' => 10]);

        $cart = Cart::query()->create(['user_id' => $owner->id]);
        $item = $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price_snapshot' => $product->price,
        ]);

        $this->actingAs($other)
            ->patch(route('cart.update', $item), ['quantity' => 5])
            ->assertNotFound();

        $this->actingAs($other)
            ->delete(route('cart.remove', $item))
            ->assertNotFound();

        $this->assertDatabaseHas('cart_items', ['id' => $item->id, 'quantity' => 2]);
    }
}
