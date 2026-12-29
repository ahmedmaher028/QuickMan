<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class MarketplaceOnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_join_store_page(): void
    {
        $this->get(route('join.store'))
            ->assertOk()
            ->assertSee('Store application')
            ->assertSee('Cairo')
            ->assertSee('Menofia');
    }

    public function test_store_application_creates_pending_store_and_owner_account(): void
    {
        Notification::fake();

        $response = $this->post(route('join.store.submit'), [
            'store_name' => 'Nile Bakery',
            'store_type' => 'bakery',
            'name' => 'Layla Mahmoud',
            'email' => 'layla@nilebakery.test',
            'phone' => '01012345678',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'city' => 'Maadi',
            'address' => '14 Road 9, Maadi',
            'tagline' => 'Fresh baked every morning',
            'description' => 'Neighborhood bakery in Maadi.',
            'business_license' => 'LIC-99881',
        ]);

        $store = Store::query()->where('name', 'Nile Bakery')->firstOrFail();
        $owner = User::query()->where('email', 'layla@nilebakery.test')->firstOrFail();

        $response->assertRedirect(route('partner.dashboard'));
        $this->assertAuthenticatedAs($owner);
        $this->assertSame('pending', $store->status);
        $this->assertFalse($store->is_active);
        $this->assertSame('bakery', $store->type);
        $this->assertSame($owner->id, $store->owner_id);
        $this->assertSame($store->id, $owner->store_id);
        $this->assertSame(UserRole::StoreOwner, $owner->role);
        $this->assertNull($owner->email_verified_at);
        Notification::assertSentTo($owner, VerifyEmail::class);

        $this->get(route('partner.dashboard'))
            ->assertOk()
            ->assertSee('Nile Bakery')
            ->assertSee('Pending review');
    }

    public function test_non_store_owners_cannot_access_partner_dashboard(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get(route('partner.dashboard'))
            ->assertForbidden();

        $this->get(route('partner.dashboard'))->assertForbidden();
    }

    public function test_pending_store_owner_can_browse_but_not_create_products_until_approved(): void
    {
        $owner = User::factory()->create([
            'role' => UserRole::StoreOwner,
            'email_verified_at' => now(),
        ]);
        $store = Store::factory()->create([
            'name' => 'Pending Kitchen',
            'status' => 'pending',
            'is_active' => false,
            'owner_id' => $owner->id,
        ]);
        $owner->update(['store_id' => $store->id]);

        $this->actingAs($owner)
            ->get(route('partner.products.index'))
            ->assertOk()
            ->assertSee('Pending Kitchen');

        $this->actingAs($owner)
            ->post(route('partner.categories.store'), ['name' => 'Bowls'])
            ->assertForbidden();

        $superAdmin = User::factory()->create(['role' => UserRole::SuperAdmin]);
        $this->actingAs($superAdmin)
            ->post(route('admin.stores.approve', $store))
            ->assertRedirect();

        $this->assertSame('approved', $store->fresh()->status);
        $this->assertTrue($store->fresh()->is_active);

        $this->actingAs($owner)
            ->post(route('partner.categories.store'), ['name' => 'Bowls'])
            ->assertRedirect();

        $category = Category::query()->withoutGlobalScope('store')->where('store_id', $store->id)->where('name', 'Bowls')->firstOrFail();
        $this->assertSame($store->id, $category->store_id);

        $this->actingAs($owner)
            ->post(route('partner.products.store'), [
                'category_id' => $category->id,
                'name' => 'Chicken Power Bowl',
                'sku' => 'KITCHEN-001',
                'short_description' => 'Grilled chicken and rice.',
                'price' => 120,
                'unit_label' => '1 bowl',
                'stock_quantity' => 15,
                'is_active' => 1,
            ])
            ->assertRedirect(route('partner.products.index'));

        $this->assertDatabaseHas('products', [
            'store_id' => $store->id,
            'name' => 'Chicken Power Bowl',
            'sku' => 'KITCHEN-001',
        ]);
        $this->assertSame(1, Product::query()->withoutGlobalScope('store')->where('store_id', $store->id)->count());
    }

    public function test_super_admin_can_reject_suspend_and_reactivate_a_store(): void
    {
        $superAdmin = User::factory()->create(['role' => UserRole::SuperAdmin]);
        $store = Store::factory()->create(['name' => 'Seasonal Market', 'status' => 'pending', 'is_active' => false]);

        $this->actingAs($superAdmin)
            ->post(route('admin.stores.reject', $store), ['rejection_reason' => 'Missing license'])
            ->assertRedirect();
        $this->assertSame('rejected', $store->fresh()->status);
        $this->assertSame('Missing license', $store->fresh()->rejection_reason);

        $this->actingAs($superAdmin)
            ->post(route('admin.stores.approve', $store))
            ->assertRedirect();
        $this->assertSame('approved', $store->fresh()->status);

        $this->actingAs($superAdmin)
            ->post(route('admin.stores.suspend', $store))
            ->assertRedirect();
        $this->assertSame('suspended', $store->fresh()->status);
        $this->assertFalse($store->fresh()->is_active);

        $this->actingAs($superAdmin)
            ->post(route('admin.stores.reactivate', $store))
            ->assertRedirect();
        $this->assertSame('approved', $store->fresh()->status);
        $this->assertTrue($store->fresh()->is_active);
    }
}
