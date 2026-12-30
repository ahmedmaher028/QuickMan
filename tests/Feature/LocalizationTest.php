<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Enums\WalletTransactionType;
use App\Models\ActivityLog;
use App\Models\Banner;
use App\Models\Category;
use App\Models\City;
use App\Models\Coupon;
use App\Models\DeliverySlot;
use App\Models\DeliveryZone;
use App\Models\Governorate;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\Role;
use App\Models\Store;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\WalletTransaction;
use Carbon\Carbon;
use Database\Seeders\DeliveryZoneSeeder;
use Database\Seeders\LocationSeeder;
use Database\Seeders\MarketingSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SubscriptionPlanSeeder;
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

    public function test_local_datetime_helper_uses_localized_connector(): void
    {
        App::setLocale('en');
        $this->assertSame(
            'Dec 29, 2026 at 2:30 PM',
            format_local_datetime(Carbon::create(2026, 12, 29, 14, 30))
        );

        App::setLocale('ar');
        $this->assertSame(
            'ديسمبر 29, 2026 الساعة 2:30 م',
            format_local_datetime(Carbon::create(2026, 12, 29, 14, 30))
        );
        $this->assertSame('', format_local_datetime(null));
    }

    public function test_seeded_display_copy_translates_in_arabic_and_preserves_admin_edits(): void
    {
        $this->seed([
            LocationSeeder::class,
            DeliveryZoneSeeder::class,
            SubscriptionPlanSeeder::class,
            MarketingSeeder::class,
            RolePermissionSeeder::class,
        ]);

        App::setLocale('ar');

        $cairo = Governorate::query()->where('slug', 'cairo')->firstOrFail();
        $this->assertSame('القاهرة', $cairo->displayName());

        $maadi = City::query()->where('slug', 'maadi')->firstOrFail();
        $this->assertSame('المعادي', $maadi->displayName());

        $zone = DeliveryZone::query()->where('slug', 'maadi')->firstOrFail();
        $this->assertSame('المعادي', $zone->displayName());
        $this->assertSame('المعادي', $zone->displayCity());
        $this->assertSame('QuickHub الدقلة', $zone->displayHubName());

        $slot = DeliverySlot::query()
            ->where('delivery_zone_id', $zone->id)
            ->where('label', 'Fresh Morning')
            ->firstOrFail();
        $this->assertSame('صباح جديد', $slot->displayLabel());

        $plan = SubscriptionPlan::query()->where('slug', 'quickpass-monthly')->firstOrFail();
        $this->assertSame('QuickPass شهري', $plan->displayName());
        $this->assertSame([
            'توصيل مجاني على كل طلب',
            'خصم 5% على جميع الطلبات',
            'أولوية في تعيين المندوب',
        ], $plan->displayPerks());

        $banner = Banner::query()
            ->where('placement', 'hero')
            ->where('title', 'Fresh groceries and bakery, delivered in about 25 minutes.')
            ->firstOrFail();
        $this->assertSame('بقالة ومخبوزات طازجة تصلك في نحو 25 دقيقة.', $banner->displayTitle());
        $this->assertSame(
            'تسوّق المنتجات المحلية والقهوة المحمصة بكميات صغيرة ومستلزماتك اليومية من أقرب مركز QuickHub إليك.',
            $banner->displaySubtitle()
        );
        $this->assertSame('توصيل في نفس اليوم', $banner->displayBadgeText());
        $this->assertSame('ابدأ التسوق', $banner->displayCtaLabel());
        $this->assertSame('بانر رئيسي', $banner->placementLabel());
        $this->assertSame('مباشر', $banner->scheduleLabel());

        $coupon = Coupon::query()->where('code', 'QUICK50')->firstOrFail();
        $this->assertSame('خصم 50 ج.م على أول سلة لك', $coupon->displayTitle());
        $this->assertSame('هدية ترحيبية للطلبات فوق 200 ج.م.', $coupon->displayDescription());

        $role = Role::query()->where('slug', 'operations_manager')->firstOrFail();
        $this->assertSame('مدير العمليات', $role->displayName());
        $this->assertSame('مراكز التخزين والفترات والمخزون والطلبات وتوزيع الطيارين.', $role->displayDescription());

        // Admin-edited copy must remain exactly as stored.
        $banner->update(['subtitle' => 'Custom banner subtitle']);
        $this->assertSame('Custom banner subtitle', $banner->displaySubtitle());
        $this->assertSame('بقالة ومخبوزات طازجة تصلك في نحو 25 دقيقة.', $banner->displayTitle());

        $coupon->update(['title' => 'Custom coupon title']);
        $this->assertSame('Custom coupon title', $coupon->displayTitle());
        $this->assertSame('هدية ترحيبية للطلبات فوق 200 ج.م.', $coupon->displayDescription());

        $plan->update([
            'name' => 'Custom Plan Name',
            'perks' => ['Free delivery on every order', 'Custom perk'],
        ]);
        $plan->refresh();
        $this->assertSame('Custom Plan Name', $plan->displayName());
        $this->assertSame(['توصيل مجاني على كل طلب', 'Custom perk'], $plan->displayPerks());

        $role->update(['name' => 'Ops Lead', 'description' => 'Custom role description']);
        $role->refresh();
        $this->assertSame('Ops Lead', $role->displayName());
        $this->assertSame('Custom role description', $role->displayDescription());

        $zone->update(['name' => 'Custom Zone', 'hub_name' => 'Custom Hub']);
        $zone->refresh();
        $this->assertSame('Custom Zone', $zone->displayName());
        $this->assertSame('Custom Hub', $zone->displayHubName());
    }

    public function test_order_product_wallet_and_audit_display_copy_is_localized(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $zone = DeliveryZone::query()->create([
            'name' => 'Maadi',
            'slug' => 'maadi',
            'city' => 'Maadi',
            'hub_name' => 'QuickHub Degla',
            'hub_code' => 'QH-TEST-01',
            'delivery_fee' => 20,
            'min_order_amount' => 0,
            'free_delivery_threshold' => 400,
            'eta_minutes' => 20,
            'is_active' => true,
        ]);

        $order = Order::factory()->create([
            'user_id' => $user->id,
            'delivery_zone_id' => $zone->id,
            'cancellation_reason' => 'Customer updated schedule',
            'shipping_snapshot' => [
                'street' => '12 Nile St',
                'building' => '4',
                'floor' => '2',
                'apartment' => '7',
                'zone_name' => 'Maadi',
            ],
        ]);

        $history = OrderStatusHistory::query()->create([
            'order_id' => $order->id,
            'to_status' => OrderStatus::Pending,
            'note' => 'Order placed via QuickMan storefront.',
        ]);

        $activity = ActivityLog::query()->create([
            'user_id' => $user->id,
            'event' => 'created',
            'description' => 'Created Product Espresso',
        ]);

        $seededActivity = ActivityLog::query()->create([
            'event' => 'seeded',
            'description' => 'Initialized QuickMan marketplace catalog, hubs, and operations data.',
        ]);

        $wallet = WalletTransaction::query()->create([
            'user_id' => $user->id,
            'type' => WalletTransactionType::Bonus,
            'amount' => 50,
            'balance_after' => 50,
            'reference' => 'TEST-BONUS-1',
            'description' => 'QuickMan welcome wallet bonus',
        ]);

        $product = Product::factory()->create([
            'nutrition_info' => [
                'Calories' => '210 kcal',
                'Protein' => '12 g',
                'Carbs' => '28 g',
                'Storage' => 'Keep chilled 2–4°C',
            ],
            'storage_instructions' => 'Store refrigerated at 2–4°C and enjoy within 72 hours of opening.',
        ]);

        $store = Store::factory()->create(['city' => 'Cairo']);

        App::setLocale('ar');

        $this->assertSame('القاهرة', $store->displayCity());
        $this->assertSame('القاهرة', translate_location_name('governorates', 'Cairo'));
        $this->assertSame('New Borg', translate_location_name('governorates', 'New Borg'));

        $this->assertSame('قام العميل بتحديث جدول التوصيل', $order->displayCancellationReason());
        $order->update(['cancellation_reason' => 'Customer changed plans']);
        $this->assertSame('Customer changed plans', $order->displayCancellationReason());

        $this->assertSame('12 Nile St, مبنى 4, دور 2, شقة 7, المعادي', $order->displayShippingAddress());

        $this->assertSame('تم تقديم الطلب عبر متجر QuickMan.', $history->displayNote());
        $history->update(['note' => 'Custom support note']);
        $this->assertSame('Custom support note', $history->fresh()->displayNote());

        $this->assertSame('إنشاء', $activity->displayEvent());
        $this->assertSame('تم الإنشاء: منتج Espresso', $activity->displayDescription());
        $this->assertSame('تهيئة البيانات', $seededActivity->displayEvent());
        $this->assertSame(
            'تمت تهيئة كتالوج سوق QuickMan والمراكز وبيانات العمليات.',
            $seededActivity->displayDescription()
        );

        $this->assertSame('مكافأة QuickWallet الترحيبية', $wallet->displayDescription());
        $wallet->update(['description' => 'Manual wallet adjustment']);
        $this->assertSame('Manual wallet adjustment', $wallet->fresh()->displayDescription());

        $this->assertSame([
            ['label' => 'السعرات الحرارية', 'value' => '210 kcal'],
            ['label' => 'البروتين', 'value' => '12 g'],
            ['label' => 'الكربوهيدرات', 'value' => '28 g'],
            ['label' => 'التخزين', 'value' => 'يُحفظ مبردًا عند 2–4°م'],
        ], $product->displayNutritionInfo());
        $this->assertSame(
            'يُحفظ مبردًا عند 2–4°م ويُستهلك خلال 72 ساعة من الفتح.',
            $product->displayStorageInstructions()
        );

        $role = Role::query()->where('slug', 'admin')->firstOrFail();
        $this->assertSame('مدير', $role->displayName());
    }

    public function test_seeded_arabic_copy_renders_on_storefront_and_admin_pages(): void
    {
        $this->seed([
            LocationSeeder::class,
            DeliveryZoneSeeder::class,
            SubscriptionPlanSeeder::class,
            MarketingSeeder::class,
            RolePermissionSeeder::class,
        ]);

        $admin = User::factory()->create([
            'role' => UserRole::SuperAdmin,
            'is_active' => true,
        ]);

        ActivityLog::query()->create([
            'event' => 'created',
            'description' => 'Created Product Espresso',
        ]);

        $this->withSession(['locale' => 'ar']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('بقالة ومخبوزات طازجة تصلك في نحو 25 دقيقة.')
            ->assertSee('المعادي')
            ->assertSee('QuickHub الدقلة')
            ->assertDontSee('Fresh groceries and bakery, delivered in about 25 minutes.');

        $this->get(route('subscriptions.index'))
            ->assertOk()
            ->assertSee('QuickPass شهري')
            ->assertSee('توصيل مجاني على كل طلب')
            ->assertDontSee('QuickPass Monthly');

        $this->actingAs($admin);

        $this->get(route('admin.banners.index'))
            ->assertOk()
            ->assertSee('بانر رئيسي')
            ->assertSee('بقالة ومخبوزات طازجة تصلك في نحو 25 دقيقة.');

        $this->get(route('admin.zones.index'))
            ->assertOk()
            ->assertSee('المعادي')
            ->assertSee('QuickHub الدقلة');

        $this->get(route('admin.staff.index'))
            ->assertOk()
            ->assertSee('مدير العمليات')
            ->assertSee('مراكز التخزين والفترات والمخزون والطلبات وتوزيع الطيارين.');

        $this->get(route('admin.audit-logs.index'))
            ->assertOk()
            ->assertSee('إنشاء')
            ->assertSee('تم الإنشاء: منتج Espresso');
    }
}
