<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login_from_admin(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_customer_cannot_access_admin_routes(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer]);

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_pages_render(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);

        $this->actingAs($admin);

        $routes = [
            'admin.dashboard',
            'admin.products.index',
            'admin.products.create',
            'admin.categories.index',
            'admin.brands.index',
            'admin.bundles.index',
            'admin.orders.index',
            'admin.customers.index',
            'admin.coupons.index',
            'admin.banners.index',
            'admin.reviews.index',
            'admin.tickets.index',
            'admin.zones.index',
            'admin.staff.index',
            'admin.audit-logs.index',
            'admin.settings.index',
        ];

        foreach ($routes as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_admin_can_create_a_product(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $category = Category::query()->create(['name' => 'Bakery']);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => 'Sourdough Boule',
                'sku' => 'QM-TEST-001',
                'category_id' => $category->id,
                'price' => 120,
                'compare_at_price' => 140,
                'cost_price' => 70,
                'unit_label' => '1 loaf',
                'stock_quantity' => 12,
                'low_stock_threshold' => 3,
                'short_description' => 'Baked fresh every morning.',
                'origin' => 'Cairo',
                'is_active' => 1,
                'is_featured' => 1,
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'sku' => 'QM-TEST-001',
            'name' => 'Sourdough Boule',
            'category_id' => $category->id,
            'is_featured' => true,
        ]);
    }

    public function test_admin_can_transition_order_status(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $customer = User::factory()->create();
        $zone = $this->createZone();

        $order = Order::factory()->create([
            'user_id' => $customer->id,
            'delivery_zone_id' => $zone->id,
            'status' => OrderStatus::Pending,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.orders.status', $order), [
                'status' => 'confirmed',
                'note' => 'Confirmed at hub',
            ])
            ->assertRedirect();

        $this->assertSame(OrderStatus::Confirmed, $order->fresh()->status);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'to_status' => 'confirmed',
            'note' => 'Confirmed at hub',
        ]);
    }

    public function test_admin_can_only_assign_active_riders(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $zone = $this->createZone();

        $order = Order::factory()->create([
            'user_id' => $customer->id,
            'delivery_zone_id' => $zone->id,
            'status' => OrderStatus::Confirmed,
            'rider_id' => null,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.orders.rider', $order), ['rider_id' => $customer->id])
            ->assertSessionHasErrors('rider_id');

        $this->assertNull($order->fresh()->rider_id);

        $rider = User::factory()->create([
            'role' => UserRole::Rider,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.orders.rider', $order), ['rider_id' => $rider->id])
            ->assertRedirect();

        $this->assertSame($rider->id, $order->fresh()->rider_id);
    }

    public function test_super_admin_can_adjust_customer_wallet(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin]);
        $customer = User::factory()->create([
            'role' => UserRole::Customer,
            'wallet_balance' => 0,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.customers.wallet', $customer), [
                'direction' => 'credit',
                'amount' => 50,
                'description' => 'Goodwill credit',
            ])
            ->assertRedirect();

        $this->assertEquals(50.0, (float) $customer->fresh()->wallet_balance);
        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $customer->id,
            'amount' => 50,
            'description' => 'Goodwill credit',
        ]);
    }

    public function test_admin_can_approve_a_review(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $category = Category::query()->create(['name' => 'Dairy']);
        $product = Product::factory()->create(['category_id' => $category->id]);

        $review = Review::query()->create([
            'product_id' => $product->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 4,
            'title' => 'Good yogurt',
            'body' => 'Thick and not too sour.',
            'is_approved' => false,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.reviews.toggle', $review))
            ->assertRedirect();

        $this->assertTrue($review->fresh()->is_approved);
    }

    private function createZone(): DeliveryZone
    {
        return DeliveryZone::query()->create([
            'name' => 'Maadi',
            'city' => 'Cairo',
            'hub_name' => 'QuickHub Degla',
            'hub_code' => 'QH-ADM-01',
            'delivery_fee' => 20,
            'min_order_amount' => 0,
            'free_delivery_threshold' => 450,
            'eta_minutes' => 20,
            'is_active' => true,
        ]);
    }
}
