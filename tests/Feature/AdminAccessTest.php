<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Services\StoreContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_renders_with_demo_credentials(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Sign in to QuickMan Admin')
            ->assertSee('admin@quickman.eg')
            ->assertSee('alex.admin@quickman.eg');
    }

    public function test_admin_can_sign_in_through_admin_login(): void
    {
        $admin = User::factory()->create([
            'email' => 'staff@quickman.test',
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);

        $this->post(route('admin.login.attempt'), [
            'email' => 'staff@quickman.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->assertNotNull($admin->fresh()->last_login_at);
    }

    public function test_customer_cannot_sign_in_through_admin_login(): void
    {
        User::factory()->create([
            'email' => 'customer@quickman.test',
            'role' => UserRole::Customer,
            'is_active' => true,
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.attempt'), [
                'email' => 'customer@quickman.test',
                'password' => 'password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_inactive_staff_cannot_sign_in_through_admin_login(): void
    {
        User::factory()->create([
            'email' => 'suspended@quickman.test',
            'role' => UserRole::Admin,
            'is_active' => false,
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.attempt'), [
                'email' => 'suspended@quickman.test',
                'password' => 'password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected_on_admin_login(): void
    {
        User::factory()->create([
            'email' => 'staff@quickman.test',
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.attempt'), [
                'email' => 'staff@quickman.test',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_signed_in_staff_are_redirected_away_from_admin_login(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin, 'is_active' => true]);

        $this->actingAs($admin)
            ->get(route('admin.login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_inactive_staff_session_is_redirected_to_admin_login(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin, 'is_active' => false]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_super_admin_can_view_store_management_with_scoped_stats(): void
    {
        $superAdmin = User::factory()->create(['role' => UserRole::SuperAdmin, 'is_active' => true]);
        $defaultStore = Store::defaultStore();
        $alexandria = Store::factory()->create([
            'name' => 'QuickMan Alexandria',
            'slug' => 'quickman-alexandria',
            'city' => 'Alexandria',
        ]);
        $context = app(StoreContext::class);

        $context->run($defaultStore, fn () => Product::factory()->create(['name' => 'Cairo Only Product']));
        $context->run($alexandria, fn () => Product::factory()->create(['name' => 'Alexandria Only Product']));
        User::factory()->create(['store_id' => $alexandria->id, 'role' => UserRole::Customer]);
        User::factory()->create(['store_id' => $alexandria->id, 'role' => UserRole::Customer]);

        $response = $this->actingAs($superAdmin)->get(route('admin.stores.index'));

        $response->assertOk()
            ->assertSee('Storefronts')
            ->assertSee('QuickMan Alexandria')
            ->assertSee($defaultStore->name);

        $response->assertViewHas('storeStats', function (Collection $stats) use ($alexandria, $defaultStore): bool {
            return $stats[$alexandria->id]['customers'] === 2
                && $stats[$alexandria->id]['products'] === 1
                && $stats[$defaultStore->id]['products'] === 1;
        });
    }

    public function test_non_super_admin_cannot_manage_stores(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin, 'is_active' => true]);
        $store = Store::factory()->create(['name' => 'QuickMan Alexandria']);

        $this->actingAs($admin)
            ->get(route('admin.stores.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->put(route('admin.stores.update', $store), ['name' => 'Renamed Store'])
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('admin.stores.switch'), ['store_id' => $store->id])
            ->assertForbidden();

        $this->assertNotSame('Renamed Store', $store->fresh()->name);
    }

    public function test_super_admin_can_update_store_details(): void
    {
        $superAdmin = User::factory()->create(['role' => UserRole::SuperAdmin, 'is_active' => true]);
        $store = Store::factory()->create(['name' => 'QuickMan Alexandria']);

        $this->actingAs($superAdmin)
            ->put(route('admin.stores.update', $store), [
                'name' => 'QuickMan Alexandria Hub',
                'domain' => 'alex.quickman.eg',
                'tagline' => 'Fresh from the Mediterranean.',
                'email' => 'alex@quickman.eg',
                'phone' => '01000000000',
                'address' => '14 Corniche Road',
                'city' => 'Alexandria',
                'primary_color' => '#1F6F50',
                'is_active' => 1,
            ])
            ->assertRedirect();

        $store->refresh();

        $this->assertSame('QuickMan Alexandria Hub', $store->name);
        $this->assertSame('alex.quickman.eg', $store->domain);
        $this->assertSame('Alexandria', $store->city);
        $this->assertTrue($store->is_active);
    }

    public function test_default_store_cannot_be_deactivated(): void
    {
        $superAdmin = User::factory()->create(['role' => UserRole::SuperAdmin, 'is_active' => true]);
        $defaultStore = Store::defaultStore();

        $this->actingAs($superAdmin)
            ->from(route('admin.stores.index'))
            ->put(route('admin.stores.update', $defaultStore), [
                'name' => $defaultStore->name,
                'is_active' => 0,
            ])
            ->assertRedirect(route('admin.stores.index'))
            ->assertSessionHasErrors('store');

        $this->assertTrue($defaultStore->fresh()->is_active);
    }

    public function test_super_admin_can_switch_active_store_for_admin_pages(): void
    {
        $superAdmin = User::factory()->create(['role' => UserRole::SuperAdmin, 'is_active' => true]);
        $alexandria = Store::factory()->create([
            'name' => 'QuickMan Alexandria',
            'slug' => 'quickman-alexandria',
        ]);
        $context = app(StoreContext::class);

        $context->run($alexandria, fn () => Product::factory()->create(['name' => 'Alexandria Only Product']));

        $this->actingAs($superAdmin)
            ->post(route('admin.stores.switch'), ['store_id' => $alexandria->id])
            ->assertRedirect()
            ->assertSessionHas('current_store_id', $alexandria->id);

        $this->actingAs($superAdmin)
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Alexandria Only Product')
            ->assertSee('QuickMan Alexandria');
    }

    public function test_switching_to_an_inactive_store_is_rejected(): void
    {
        $superAdmin = User::factory()->create(['role' => UserRole::SuperAdmin, 'is_active' => true]);
        $inactive = Store::factory()->create([
            'name' => 'QuickMan Closed',
            'slug' => 'quickman-closed',
            'is_active' => false,
        ]);

        $this->actingAs($superAdmin)
            ->post(route('admin.stores.switch'), ['store_id' => $inactive->id])
            ->assertSessionHasErrors('store_id')
            ->assertSessionMissing('current_store_id');

        $this->post(route('store.switch'), ['store_id' => $inactive->id])
            ->assertSessionHasErrors('store_id');
    }

    public function test_storefront_displays_store_selector_and_switches_active_store(): void
    {
        $defaultStore = Store::defaultStore();
        $alexandria = Store::factory()->create([
            'name' => 'QuickMan Alexandria',
            'slug' => 'quickman-alexandria',
        ]);
        $context = app(StoreContext::class);

        $context->run($defaultStore, fn () => Product::factory()->create([
            'name' => 'Cairo Sourdough',
            'is_featured' => true,
            'is_active' => true,
            'stock_quantity' => 20,
        ]));
        $context->run($alexandria, fn () => Product::factory()->create([
            'name' => 'Alexandria Mangoes',
            'is_featured' => true,
            'is_active' => true,
            'stock_quantity' => 20,
        ]));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Choose store')
            ->assertSee('QuickMan Alexandria')
            ->assertSee('Cairo Sourdough')
            ->assertDontSee('Alexandria Mangoes');

        $this->post(route('store.switch'), ['store_id' => $alexandria->id])
            ->assertRedirect()
            ->assertSessionHas('current_store_id', $alexandria->id);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Alexandria Mangoes')
            ->assertDontSee('Cairo Sourdough');
    }
}
