<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\Store;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RiderMarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_join_rider_page(): void
    {
        $this->get(route('join.rider'))
            ->assertOk()
            ->assertSee('Rider application')
            ->assertSee('Vehicle');
    }

    public function test_rider_application_creates_pending_account_without_logging_in(): void
    {
        Notification::fake();

        $this->post(route('join.rider.submit'), [
            'name' => 'Kareem Rider',
            'email' => 'kareem.rider@quickman.test',
            'phone' => '01122334455',
            'vehicle_type' => 'motorcycle',
            'vehicle_plate' => 'CAI-9988',
            'city' => 'Maadi',
            'notes' => 'Available evenings and weekends.',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('join.rider'));

        $this->assertGuest();

        $rider = User::query()->where('email', 'kareem.rider@quickman.test')->firstOrFail();

        $this->assertSame(UserRole::Rider, $rider->role);
        $this->assertSame('pending', $rider->rider_status);
        $this->assertTrue($rider->is_active);
        $this->assertFalse($rider->isApprovedRider());
        $this->assertSame('motorcycle', $rider->vehicle_type);
        $this->assertSame('CAI-9988', $rider->vehicle_plate);
        $this->assertStringContainsString('Preferred area: Maadi', (string) $rider->rider_notes);
        $this->assertNull($rider->email_verified_at);
        Notification::assertSentTo($rider, VerifyEmail::class);
    }

    public function test_pending_rider_cannot_sign_in_and_admin_can_approve(): void
    {
        $rider = User::factory()->create([
            'email' => 'pending.rider@quickman.test',
            'role' => UserRole::Rider,
            'rider_status' => 'pending',
            'is_active' => true,
        ]);

        $this->from(route('login'))
            ->post(route('login.attempt'), [
                'email' => 'pending.rider@quickman.test',
                'password' => 'password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();

        $admin = User::factory()->create(['role' => UserRole::Admin, 'store_id' => $rider->store_id]);

        $this->actingAs($admin)
            ->get(route('admin.riders.index'))
            ->assertOk()
            ->assertSee($rider->name)
            ->assertSee('Pending review');

        $this->actingAs($admin)
            ->post(route('admin.riders.approve', $rider))
            ->assertRedirect();

        $rider->refresh();
        $this->assertSame('approved', $rider->rider_status);
        $this->assertNotNull($rider->rider_approved_at);
        $this->assertTrue($rider->isApprovedRider());

        $this->post(route('logout'));

        $this->post(route('login.attempt'), [
            'email' => 'pending.rider@quickman.test',
            'password' => 'password',
        ])->assertRedirect(route('rider.dashboard'));
    }

    public function test_rejected_and_suspended_riders_are_blocked(): void
    {
        $rider = User::factory()->create([
            'role' => UserRole::Rider,
            'rider_status' => 'suspended',
            'is_active' => true,
        ]);

        $this->actingAs($rider)
            ->get(route('rider.dashboard'))
            ->assertForbidden();

        $this->actingAs($rider)
            ->get(route('rider.deliveries.index'))
            ->assertForbidden();
    }

    public function test_admin_can_assign_delivery_zones_to_rider(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $rider = User::factory()->create(['role' => UserRole::Rider, 'rider_status' => 'approved']);
        $zone = $this->zone(['name' => 'Maadi', 'hub_code' => 'QH-RIDER-01']);
        $otherZone = $this->zone(['name' => 'Zamalek', 'hub_code' => 'QH-RIDER-02']);

        $this->actingAs($admin)
            ->post(route('admin.riders.zones', $rider), ['zone_ids' => [$zone->id]])
            ->assertRedirect();

        $this->assertDatabaseHas('delivery_zone_rider', [
            'user_id' => $rider->id,
            'delivery_zone_id' => $zone->id,
        ]);
        $this->assertDatabaseMissing('delivery_zone_rider', [
            'user_id' => $rider->id,
            'delivery_zone_id' => $otherZone->id,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.riders.zones', $rider), ['zone_ids' => [$otherZone->id]])
            ->assertRedirect();

        $this->assertDatabaseMissing('delivery_zone_rider', [
            'user_id' => $rider->id,
            'delivery_zone_id' => $zone->id,
        ]);
        $this->assertDatabaseHas('delivery_zone_rider', [
            'user_id' => $rider->id,
            'delivery_zone_id' => $otherZone->id,
        ]);
    }

    public function test_rider_dashboard_lists_only_available_deliveries_in_assigned_zones(): void
    {
        $rider = User::factory()->create([
            'role' => UserRole::Rider,
            'rider_status' => 'approved',
            'email_verified_at' => now(),
        ]);
        $assignedZone = $this->zone(['name' => 'Maadi', 'hub_code' => 'QH-RIDER-10']);
        $otherZone = $this->zone(['name' => 'Zamalek', 'hub_code' => 'QH-RIDER-11']);
        $rider->riderZones()->attach($assignedZone->id);

        $customer = User::factory()->create(['name' => 'Mariam Customer']);

        $assignedOrder = $this->order([
            'user_id' => $customer->id,
            'delivery_zone_id' => $assignedZone->id,
            'status' => OrderStatus::Packed,
            'order_number' => 'QM-RIDER-0001',
        ]);
        $otherOrder = $this->order([
            'user_id' => $customer->id,
            'delivery_zone_id' => $otherZone->id,
            'status' => OrderStatus::Packed,
            'order_number' => 'QM-RIDER-0002',
        ]);

        $this->actingAs($rider)
            ->get(route('rider.dashboard'))
            ->assertOk()
            ->assertSee($assignedZone->name)
            ->assertSee($assignedOrder->order_number)
            ->assertDontSee($otherOrder->order_number);

        $this->actingAs($rider)
            ->post(route('rider.deliveries.claim', $assignedOrder))
            ->assertRedirect(route('rider.deliveries.show', $assignedOrder));
        $this->assertSame($rider->id, $assignedOrder->fresh()->rider_id);

        $this->actingAs($rider)
            ->post(route('rider.deliveries.claim', $otherOrder))
            ->assertSessionHas('error');
        $this->assertNull($otherOrder->fresh()->rider_id);
    }

    public function test_rider_can_advance_assigned_order_status_but_not_unassigned_orders(): void
    {
        $rider = User::factory()->create([
            'role' => UserRole::Rider,
            'rider_status' => 'approved',
        ]);
        $otherRider = User::factory()->create([
            'role' => UserRole::Rider,
            'rider_status' => 'approved',
        ]);
        $zone = $this->zone(['name' => 'Maadi', 'hub_code' => 'QH-RIDER-20']);
        $order = $this->order([
            'delivery_zone_id' => $zone->id,
            'status' => OrderStatus::ReadyForPickup,
            'rider_id' => $rider->id,
        ]);

        $this->actingAs($otherRider)
            ->post(route('rider.deliveries.status', $order), ['status' => 'out_for_delivery'])
            ->assertForbidden();

        $this->actingAs($rider)
            ->post(route('rider.deliveries.status', $order), ['status' => 'delivered'])
            ->assertRedirect();
        $this->assertSame(OrderStatus::ReadyForPickup, $order->fresh()->status);

        $this->actingAs($rider)
            ->post(route('rider.deliveries.status', $order), ['status' => 'out_for_delivery', 'note' => 'Picked up'])
            ->assertRedirect();
        $this->assertSame(OrderStatus::OutForDelivery, $order->fresh()->status);
        $this->assertNotNull($order->fresh()->dispatched_at);

        $this->actingAs($rider)
            ->post(route('rider.deliveries.status', $order), ['status' => 'near_you'])
            ->assertRedirect();
        $this->assertSame(OrderStatus::NearYou, $order->fresh()->status);
        $this->assertNotNull($order->fresh()->near_you_at);

        $this->actingAs($rider)
            ->post(route('rider.deliveries.status', $order), ['status' => 'delivered'])
            ->assertRedirect();
        $this->assertSame(OrderStatus::Delivered, $order->fresh()->status);
        $this->assertNotNull($order->fresh()->delivered_at);
    }

    public function test_partner_can_update_order_status_within_their_permissions(): void
    {
        $owner = User::factory()->create(['role' => UserRole::StoreOwner]);
        $store = Store::factory()->create([
            'name' => 'Partner Bistro',
            'status' => 'approved',
            'is_active' => true,
            'owner_id' => $owner->id,
        ]);
        $owner->update(['store_id' => $store->id]);

        $zone = $this->zone(['name' => 'Partner Zone', 'hub_code' => 'QH-PARTNER-01']);
        $order = $this->order([
            'store_id' => $store->id,
            'delivery_zone_id' => $zone->id,
            'status' => OrderStatus::Pending,
        ]);

        $this->actingAs($owner)
            ->get(route('partner.orders.show', $order))
            ->assertOk()
            ->assertSee($order->order_number);

        $this->actingAs($owner)
            ->post(route('partner.orders.status', $order), ['status' => 'confirmed'])
            ->assertRedirect();
        $this->assertSame(OrderStatus::Confirmed, $order->fresh()->status);

        $this->actingAs($owner)
            ->post(route('partner.orders.status', $order), ['status' => 'preparing'])
            ->assertRedirect();
        $this->assertSame(OrderStatus::Preparing, $order->fresh()->status);

        $this->actingAs($owner)
            ->post(route('partner.orders.status', $order), ['status' => 'delivered'])
            ->assertSessionHas('error');
        $this->assertSame(OrderStatus::Preparing, $order->fresh()->status);
    }

    private function zone(array $overrides = []): DeliveryZone
    {
        return DeliveryZone::query()->create(array_merge([
            'name' => 'Maadi',
            'city' => 'Cairo',
            'hub_name' => 'QuickHub Test',
            'hub_code' => 'QH-TEST-'.fake()->unique()->numerify('###'),
            'delivery_fee' => 20,
            'min_order_amount' => 0,
            'free_delivery_threshold' => 450,
            'eta_minutes' => 20,
            'is_active' => true,
        ], $overrides));
    }

    private function order(array $overrides = []): Order
    {
        return Order::factory()->create(array_merge([
            'status' => OrderStatus::Pending,
            'payment_status' => PaymentStatus::Pending,
            'payment_method' => PaymentMethod::CashOnDelivery,
        ], $overrides));
    }
}
