<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketplaceUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_and_auth_pages_include_dark_mode_controls(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('quickman-theme', false)
            ->assertSee('data-theme-toggle', false);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('quickman-theme', false)
            ->assertSee('data-theme-toggle', false)
            ->assertSee('Open admin sign in')
            ->assertSee('customer@quickman.eg')
            ->assertSee('rider1@quickman.eg')
            ->assertDontSee('Staff sign in');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('quickman-theme', false)
            ->assertSee('data-theme-toggle', false);
    }

    public function test_admin_pages_include_dark_mode_controls_and_marketplace_navigation(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'is_active' => true]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('quickman-theme', false)
            ->assertSee('data-theme-toggle', false)
            ->assertSee(route('admin.riders.index'), false)
            ->assertSee(route('admin.subscriptions.index'), false)
            ->assertSee('Riders')
            ->assertSee('Subscriptions');

        $this->post(route('logout'));

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('quickman-theme', false)
            ->assertSee('data-theme-toggle', false);
    }

    public function test_partner_and_rider_dashboards_include_dark_mode_controls(): void
    {
        $owner = User::factory()->create(['role' => UserRole::StoreOwner]);
        $store = Store::factory()->create([
            'name' => 'Theme Bistro',
            'status' => 'approved',
            'is_active' => true,
            'owner_id' => $owner->id,
        ]);
        $owner->update(['store_id' => $store->id]);

        $this->actingAs($owner)
            ->get(route('partner.dashboard'))
            ->assertOk()
            ->assertSee('quickman-theme', false)
            ->assertSee('data-theme-toggle', false)
            ->assertSee('Theme Bistro');

        $rider = User::factory()->create([
            'role' => UserRole::Rider,
            'rider_status' => 'approved',
            'is_active' => true,
        ]);

        $this->actingAs($rider)
            ->get(route('rider.dashboard'))
            ->assertOk()
            ->assertSee('quickman-theme', false)
            ->assertSee('data-theme-toggle', false)
            ->assertSee('Deliveries');
    }

    public function test_customer_order_timeline_shows_expanded_lifecycle_steps(): void
    {
        $user = User::factory()->create();
        $zone = DeliveryZone::query()->create([
            'name' => 'Maadi',
            'city' => 'Cairo',
            'hub_name' => 'QuickHub Degla',
            'hub_code' => 'QH-UI-01',
            'delivery_fee' => 20,
            'min_order_amount' => 0,
            'free_delivery_threshold' => 450,
            'eta_minutes' => 20,
            'is_active' => true,
        ]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'delivery_zone_id' => $zone->id,
            'status' => OrderStatus::NearYou,
        ]);

        $this->actingAs($user)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Ready for Pickup')
            ->assertSee('Near You')
            ->assertSee('Out for Delivery')
            ->assertSee('Delivered');
    }
}
