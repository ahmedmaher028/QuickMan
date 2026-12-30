<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_switch_locale_and_session_persists_the_choice(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('dir="ltr"', false)
            ->assertSee('language-switcher', false)
            ->assertSee(route('locale.switch', 'en'), false)
            ->assertSee(route('locale.switch', 'ar'), false);

        $this->from(route('home'))
            ->get(route('locale.switch', 'ar'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('locale', 'ar');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('lang="ar"', false)
            ->assertSee('dir="rtl"', false)
            ->assertSee('إلى أين نوصل طلبك؟')
            ->assertSee('data-deal-ended="انتهى العرض"', false)
            ->assertSee('data-unit-hours="س"', false);

        $this->from(route('home'))
            ->get(route('locale.switch', 'en'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('locale', 'en');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('dir="ltr"', false)
            ->assertDontSee('dir="rtl"', false);
    }

    public function test_unsupported_locale_returns_not_found(): void
    {
        $this->get('/locale/fr')->assertNotFound();
        $this->get(route('locale.switch', 'ar'))->assertRedirect();
    }

    public function test_authenticated_user_locale_is_saved_and_used_in_new_sessions(): void
    {
        $user = User::factory()->create(['locale' => 'en']);

        $this->actingAs($user)
            ->from(route('home'))
            ->get(route('locale.switch', 'ar'))
            ->assertRedirect(route('home'));

        $this->assertSame('ar', $user->fresh()->locale);

        $this->flushSession();
        $this->actingAs($user->fresh());

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('lang="ar"', false)
            ->assertSee('dir="rtl"', false);
    }

    public function test_session_locale_takes_priority_over_the_saved_user_locale(): void
    {
        $user = User::factory()->create(['locale' => 'ar']);

        $this->actingAs($user)
            ->withSession(['locale' => 'en'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('dir="ltr"', false);
    }

    public function test_arabic_renders_rtl_with_translated_storefront_and_auth_content(): void
    {
        $category = Category::query()->create(['name' => 'Bakery', 'is_active' => true]);
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Fresh Baladi Bread',
            'price' => 42,
            'is_featured' => true,
            'is_active' => true,
            'stock_quantity' => 10,
        ]);

        $this->withSession(['locale' => 'ar']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl"', false)
            ->assertSee('إلى أين نوصل طلبك؟')
            ->assertSee('Fresh Baladi Bread')
            ->assertSee('ج.م 42');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl"', false)
            ->assertSee('مرحبًا بعودتك')
            ->assertSee('فتح تسجيل دخول الإدارة');

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl"', false)
            ->assertSee('تسجيل الدخول إلى إدارة QuickMan')
            ->assertSee('admin@quickman.eg')
            ->assertSee('alex.admin@quickman.eg')
            ->assertDontSee('Sign in to QuickMan Admin');
    }

    public function test_authenticated_layouts_render_rtl_arabic_with_language_switcher(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);

        $owner = User::factory()->create([
            'role' => UserRole::StoreOwner,
            'is_active' => true,
        ]);
        $store = Store::factory()->create([
            'owner_id' => $owner->id,
            'status' => 'approved',
            'is_active' => true,
        ]);
        $owner->update(['store_id' => $store->id]);

        $rider = User::factory()->create([
            'role' => UserRole::Rider,
            'rider_status' => 'approved',
            'is_active' => true,
        ]);

        $this->withSession(['locale' => 'ar']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl"', false)
            ->assertSee('نظرة عامة على المتجر')
            ->assertSee('language-switcher', false)
            ->assertSee('data-theme-toggle', false);

        $this->actingAs($owner)
            ->get(route('partner.dashboard'))
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl"', false)
            ->assertSee('مرحبًا بعودتك، '.$owner->name)
            ->assertSee('language-switcher', false)
            ->assertSee('data-theme-toggle', false);

        $this->actingAs($rider)
            ->get(route('rider.dashboard'))
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl"', false)
            ->assertSee('أهلًا '.$rider->name)
            ->assertSee('language-switcher', false)
            ->assertSee('data-theme-toggle', false);
    }

    public function test_validation_messages_follow_the_selected_locale(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->from(route('login'))
            ->post(route('login.attempt'), [])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'حقل البريد الإلكتروني مطلوب.']);
    }

    public function test_helpers_use_translated_currency_and_eta_labels(): void
    {
        App::setLocale('ar');
        $this->assertSame('25-35 دقيقة', delivery_eta_label(25));
        $this->assertSame('ج.م 145.50', format_egp(145.5));

        App::setLocale('en');
        $this->assertSame('25-35 min', delivery_eta_label(25));
        $this->assertSame('EGP 145.50', format_egp(145.5));
    }
}
