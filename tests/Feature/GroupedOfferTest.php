<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Bundle;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroupedOfferTest extends TestCase
{
    use RefreshDatabase;

    public function test_offers_and_bundles_pages_show_only_live_grouped_offers_with_quantities(): void
    {
        $coffee = $this->makeProduct('Offered Coffee Beans', 100, 20);
        $honey = $this->makeProduct('Offered Wild Honey', 60, 15);

        $live = $this->makeOffer('Live Morning Offer', [
            'sort_order' => 1,
            'is_featured' => true,
        ], [$coffee->id => 2, $honey->id => 1]);

        $scheduled = $this->makeOffer('Scheduled Future Offer', [
            'is_featured' => true,
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDays(3),
        ], [$coffee->id => 1, $honey->id => 1]);

        $expired = $this->makeOffer('Expired Past Offer', [
            'is_featured' => true,
            'starts_at' => now()->subDays(5),
            'ends_at' => now()->subDay(),
        ], [$coffee->id => 1, $honey->id => 1]);

        $hidden = $this->makeOffer('Hidden Draft Offer', [
            'is_featured' => true,
            'is_active' => false,
        ], [$coffee->id => 1, $honey->id => 1]);

        $this->get(route('offers.index'))
            ->assertOk()
            ->assertSee($live->name)
            ->assertSee('2× '.$coffee->name)
            ->assertSee('3 units')
            ->assertDontSee($scheduled->name)
            ->assertDontSee($expired->name)
            ->assertDontSee($hidden->name);

        $this->get(route('bundles.index'))
            ->assertOk()
            ->assertSee($live->name)
            ->assertDontSee($scheduled->name);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($live->name)
            ->assertDontSee($scheduled->name)
            ->assertDontSee($expired->name)
            ->assertDontSee($hidden->name);
    }

    public function test_admin_can_create_grouped_offer_with_quantities_and_schedule(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin, 'is_active' => true]);
        $coffee = $this->makeProduct('Create Offer Coffee', 100, 20);
        $honey = $this->makeProduct('Create Offer Honey', 60, 15);

        $this->actingAs($admin)
            ->post(route('admin.bundles.store'), [
                'name' => 'Study Night Box',
                'tagline' => 'Coffee and snacks for late sessions.',
                'description' => 'A grouped offer for long study nights.',
                'price' => 180,
                'compare_at_price' => 220,
                'accent_color' => '#1F6F50',
                'servings' => 3,
                'sort_order' => 7,
                'starts_at' => now()->addHour()->format('Y-m-d\TH:i'),
                'ends_at' => now()->addDays(4)->format('Y-m-d\TH:i'),
                'product_ids' => [$coffee->id, $honey->id],
                'quantities' => [$coffee->id => 3, $honey->id => 2],
                'is_featured' => 1,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.bundles.index'));

        $bundle = Bundle::query()->where('name', 'Study Night Box')->firstOrFail();

        $this->assertSame(7, $bundle->sort_order);
        $this->assertTrue($bundle->is_featured);
        $this->assertTrue($bundle->is_active);
        $this->assertNotNull($bundle->starts_at);
        $this->assertNotNull($bundle->ends_at);
        $this->assertDatabaseHas('bundle_product', [
            'bundle_id' => $bundle->id,
            'product_id' => $coffee->id,
            'quantity' => 3,
        ]);
        $this->assertDatabaseHas('bundle_product', [
            'bundle_id' => $bundle->id,
            'product_id' => $honey->id,
            'quantity' => 2,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.bundles.index'))
            ->assertOk()
            ->assertSee('Study Night Box')
            ->assertSee('Scheduled');

        $this->actingAs($admin)
            ->get(route('admin.bundles.edit', $bundle))
            ->assertOk()
            ->assertSee('Study Night Box')
            ->assertSee('Save offer');
    }

    public function test_admin_can_update_grouped_offer_products_quantities_and_schedule(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin, 'is_active' => true]);
        $coffee = $this->makeProduct('Update Offer Coffee', 100, 20);
        $honey = $this->makeProduct('Update Offer Honey', 60, 15);
        $cheese = $this->makeProduct('Update Offer Cheese', 80, 10);

        $bundle = $this->makeOffer('Original Offer Name', [], [$coffee->id => 1, $honey->id => 1]);

        $this->actingAs($admin)
            ->put(route('admin.bundles.update', $bundle), [
                'name' => 'Updated Offer Name',
                'tagline' => 'Freshly updated.',
                'description' => 'Updated grouped offer.',
                'price' => 199,
                'compare_at_price' => 245,
                'accent_color' => '#0D9488',
                'servings' => 4,
                'sort_order' => 2,
                'starts_at' => now()->subHour()->format('Y-m-d\TH:i'),
                'ends_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
                'product_ids' => [$coffee->id, $cheese->id],
                'quantities' => [$coffee->id => 4, $cheese->id => 2],
                'is_featured' => 1,
                'is_active' => 0,
            ])
            ->assertRedirect(route('admin.bundles.index'));

        $bundle->refresh();

        $this->assertSame('Updated Offer Name', $bundle->name);
        $this->assertSame(2, $bundle->sort_order);
        $this->assertFalse($bundle->is_active);
        $this->assertTrue($bundle->is_featured);

        $this->assertDatabaseHas('bundle_product', [
            'bundle_id' => $bundle->id,
            'product_id' => $coffee->id,
            'quantity' => 4,
        ]);
        $this->assertDatabaseHas('bundle_product', [
            'bundle_id' => $bundle->id,
            'product_id' => $cheese->id,
            'quantity' => 2,
        ]);
        $this->assertDatabaseMissing('bundle_product', [
            'bundle_id' => $bundle->id,
            'product_id' => $honey->id,
        ]);
    }

    public function test_admin_can_toggle_and_delete_grouped_offer(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin, 'is_active' => true]);
        $coffee = $this->makeProduct('Toggle Offer Coffee', 100, 20);
        $honey = $this->makeProduct('Toggle Offer Honey', 60, 15);

        $bundle = $this->makeOffer('Toggle Offer', [], [$coffee->id => 1, $honey->id => 1]);

        $this->actingAs($admin)
            ->post(route('admin.bundles.toggle', $bundle))
            ->assertRedirect();

        $this->assertFalse($bundle->fresh()->is_active);

        $this->actingAs($admin)
            ->post(route('admin.bundles.toggle', $bundle))
            ->assertRedirect();

        $this->assertTrue($bundle->fresh()->is_active);

        $this->actingAs($admin)
            ->delete(route('admin.bundles.destroy', $bundle))
            ->assertRedirect();

        $this->assertDatabaseMissing('bundles', ['id' => $bundle->id]);
        $this->assertDatabaseMissing('bundle_product', ['bundle_id' => $bundle->id]);
    }

    public function test_grouped_offer_validation_checks_products_quantities_and_dates(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin, 'is_active' => true]);
        $coffee = $this->makeProduct('Validate Offer Coffee', 100, 20);

        $this->actingAs($admin)
            ->post(route('admin.bundles.store'), [
                'name' => 'Invalid Offer',
                'price' => 100,
                'servings' => 2,
                'starts_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
                'ends_at' => now()->addDay()->format('Y-m-d\TH:i'),
                'product_ids' => [$coffee->id],
                'quantities' => [$coffee->id => 30],
            ])
            ->assertSessionHasErrors(['product_ids', 'quantities.'.$coffee->id, 'ends_at']);
    }

    public function test_adding_grouped_offer_to_cart_respects_quantities_stock_and_active_products(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer, 'is_active' => true]);
        $coffee = $this->makeProduct('Cart Offer Coffee', 100, 10);
        $honey = $this->makeProduct('Cart Offer Honey', 50, 1);
        $hidden = $this->makeProduct('Cart Offer Hidden Snack', 20, 10, false);

        $offer = $this->makeOffer('Stock Aware Offer', [], [
            $coffee->id => 3,
            $honey->id => 2,
            $hidden->id => 1,
        ]);

        $response = $this->actingAs($customer)
            ->post(route('cart.add-bundle', $offer));

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('success');
        $this->assertStringContainsString('Added 3 unit(s)', session('success'));

        $coffeeItem = CartItem::query()->where('product_id', $coffee->id)->firstOrFail();
        $this->assertSame(3, $coffeeItem->quantity);
        $this->assertDatabaseMissing('cart_items', ['product_id' => $honey->id]);
        $this->assertDatabaseMissing('cart_items', ['product_id' => $hidden->id]);

        $this->actingAs($customer)
            ->post(route('cart.add-bundle', $offer))
            ->assertRedirect(route('cart.index'));

        $this->assertSame(6, $coffeeItem->fresh()->quantity);
    }

    public function test_unavailable_or_scheduled_offer_cannot_be_added_to_cart(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer, 'is_active' => true]);
        $coffee = $this->makeProduct('Unavailable Offer Coffee', 100, 10);
        $soldOutCoffee = $this->makeProduct('Sold Out Offer Coffee', 100, 0);
        $honey = $this->makeProduct('Unavailable Offer Honey', 50, 1);

        $outOfStock = $this->makeOffer('Out Of Stock Offer', [], [$honey->id => 2, $soldOutCoffee->id => 1]);
        $scheduled = $this->makeOffer('Not Live Yet Offer', [
            'starts_at' => now()->addDay(),
        ], [$coffee->id => 1, $honey->id => 1]);

        $this->actingAs($customer)
            ->from(route('offers.index'))
            ->post(route('cart.add-bundle', $outOfStock))
            ->assertRedirect(route('offers.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('cart_items', 0);

        $this->actingAs($customer)
            ->post(route('cart.add-bundle', $scheduled))
            ->assertNotFound();
    }

    private function makeProduct(string $name, float $price, int $stock, bool $active = true): Product
    {
        $category = Category::query()->firstOrCreate(['name' => 'Offers'], ['is_active' => true]);

        return Product::factory()->create([
            'category_id' => $category->id,
            'name' => $name,
            'price' => $price,
            'stock_quantity' => $stock,
            'is_active' => $active,
            'is_featured' => false,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @param  array<int, int>  $items
     */
    private function makeOffer(string $name, array $attributes, array $items): Bundle
    {
        $bundle = Bundle::query()->create(array_merge([
            'name' => $name,
            'tagline' => 'Grouped offer tagline',
            'price' => 150,
            'compare_at_price' => 200,
            'servings' => 4,
            'is_featured' => true,
            'is_active' => true,
        ], $attributes));

        $sync = [];
        foreach ($items as $product => $quantity) {
            $sync[$product] = ['quantity' => $quantity];
        }

        $bundle->products()->sync($sync);

        return $bundle;
    }
}
