<?php

namespace Tests\Feature;

use App\Models\DeliveryZone;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_address_is_saved_as_default_and_later_defaults_replace_it(): void
    {
        $user = User::factory()->create();
        $zone = $this->createZone();

        $payload = [
            'label' => 'Home',
            'delivery_zone_id' => $zone->id,
            'street' => '12 Nile Street',
            'building' => '4',
            'floor' => '2',
            'apartment' => '5',
            'phone' => '01012345678',
        ];

        $this->actingAs($user)
            ->post(route('account.addresses.store'), $payload)
            ->assertRedirect();

        $home = $user->addresses()->where('label', 'Home')->firstOrFail();
        $this->assertTrue($home->is_default);

        $this->actingAs($user)
            ->post(route('account.addresses.store'), [...$payload, 'label' => 'Work'])
            ->assertRedirect();

        $work = $user->addresses()->where('label', 'Work')->firstOrFail();
        $this->assertFalse($work->is_default);
        $this->assertTrue($home->fresh()->is_default);

        $this->actingAs($user)
            ->post(route('account.addresses.store'), [...$payload, 'label' => 'Parents', 'is_default' => 1])
            ->assertRedirect();

        $parents = $user->addresses()->where('label', 'Parents')->firstOrFail();
        $this->assertTrue($parents->is_default);
        $this->assertFalse($home->fresh()->is_default);
        $this->assertSame(1, $user->addresses()->where('is_default', true)->count());
    }

    public function test_customer_can_update_profile_details(): void
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'phone' => '01012345678',
        ]);

        $this->actingAs($user)
            ->patch(route('account.profile.update'), [
                'name' => 'New Name',
                'phone' => '01112345678',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'New Name',
            'phone' => '01112345678',
        ]);
    }

    public function test_account_dashboard_renders_for_authenticated_customer(): void
    {
        $user = User::factory()->create(['name' => 'Mariam Sherif']);

        $this->actingAs($user)
            ->get(route('account.index'))
            ->assertOk()
            ->assertSee('Mariam Sherif');
    }

    private function createZone(): DeliveryZone
    {
        return DeliveryZone::query()->create([
            'name' => 'Maadi',
            'city' => 'Cairo',
            'hub_name' => 'QuickHub Degla',
            'hub_code' => 'QH-ACC-01',
            'delivery_fee' => 20,
            'min_order_amount' => 0,
            'free_delivery_threshold' => 450,
            'eta_minutes' => 20,
            'is_active' => true,
        ]);
    }
}
