<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Services\StoreContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class MultiTenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_scoped_models_are_filtered_and_assigned_to_the_active_store(): void
    {
        $context = app(StoreContext::class);
        $defaultStore = Store::defaultStore();
        $alexandria = Store::factory()->create(['name' => 'QuickMan Alexandria', 'slug' => 'quickman-alexandria']);

        $alexandriaCategory = $context->run($alexandria, fn () => Category::query()->create([
            'name' => 'Alexandria Produce',
            'is_active' => true,
        ]));

        $this->assertSame($alexandria->id, $alexandriaCategory->store_id);
        $this->assertDatabaseHas('categories', ['id' => $alexandriaCategory->id, 'store_id' => $alexandria->id]);

        $context->set($defaultStore);
        $defaultCategory = Category::query()->create([
            'name' => 'Cairo Produce',
            'is_active' => true,
        ]);

        $this->assertSame($defaultStore->id, $defaultCategory->store_id);
        $this->assertTrue(Category::query()->whereKey($defaultCategory->id)->exists());
        $this->assertFalse(Category::query()->whereKey($alexandriaCategory->id)->exists());

        $context->run($alexandria, function () use ($alexandriaCategory, $defaultCategory): void {
            $this->assertTrue(Category::query()->whereKey($alexandriaCategory->id)->exists());
            $this->assertFalse(Category::query()->whereKey($defaultCategory->id)->exists());
        });
    }

    public function test_store_context_restores_previous_store_when_callback_throws(): void
    {
        $context = app(StoreContext::class);
        $defaultStore = Store::defaultStore();
        $alexandria = Store::factory()->create(['name' => 'QuickMan Alexandria', 'slug' => 'quickman-alexandria']);
        $context->set($defaultStore);

        try {
            $context->run($alexandria, fn () => throw new RuntimeException('boom'));
        } catch (RuntimeException) {
            // Expected: context must still be restored in the finally block.
        }

        $this->assertSame($defaultStore->id, $context->id());
    }

    public function test_storefront_displays_products_for_the_selected_store_only(): void
    {
        $defaultStore = Store::defaultStore();
        $alexandria = Store::factory()->create(['name' => 'QuickMan Alexandria', 'slug' => 'quickman-alexandria']);
        $context = app(StoreContext::class);

        $context->run($defaultStore, fn () => Product::factory()->create([
            'name' => 'Cairo Sourdough',
            'is_featured' => true,
            'is_active' => true,
            'stock_quantity' => 20,
        ]));

        $alexandriaProduct = $context->run($alexandria, fn () => Product::factory()->create([
            'name' => 'Alexandria Mangoes',
            'is_featured' => true,
            'is_active' => true,
            'stock_quantity' => 20,
        ]));

        $this->assertSame($alexandria->id, $alexandriaProduct->store_id);

        $this->withSession(['current_store_id' => $alexandria->id])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Alexandria Mangoes')
            ->assertDontSee('Cairo Sourdough');
    }

    public function test_store_admin_only_sees_records_for_their_assigned_store(): void
    {
        $defaultStore = Store::defaultStore();
        $alexandria = Store::factory()->create(['name' => 'QuickMan Alexandria', 'slug' => 'quickman-alexandria']);
        $context = app(StoreContext::class);

        $context->run($defaultStore, fn () => Product::factory()->create(['name' => 'Cairo Only Product']));

        $alexandriaProduct = $context->run($alexandria, fn () => Product::factory()->create([
            'name' => 'Alexandria Only Product',
        ]));

        $admin = User::factory()->create([
            'store_id' => $alexandria->id,
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee($alexandriaProduct->name)
            ->assertDontSee('Cairo Only Product');
    }
}
