<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Enums\WalletTransactionType;
use App\Models\ActivityLog;
use App\Models\Address;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Bundle;
use App\Models\Category;
use App\Models\City;
use App\Models\Coupon;
use App\Models\DeliverySlot;
use App\Models\DeliveryZone;
use App\Models\Governorate;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\Role;
use App\Models\Store;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Services\InventoryService;
use App\Services\SettingService;
use Carbon\Carbon;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\DeliveryZoneSeeder;
use Database\Seeders\LocationSeeder;
use Database\Seeders\MarketingSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SubscriptionPlanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;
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
            ->assertSee('(كلمة المرور: <code>password</code>)', false)
            ->assertSee('فتح تسجيل دخول الإدارة');

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl"', false)
            ->assertSee('— إدارة QuickMan', false)
            ->assertSee('تسجيل الدخول إلى إدارة QuickMan')
            ->assertSee('(كلمة المرور: <code class="adm-code">password</code>)', false)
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
            ->assertSee('— إدارة QuickMan', false)
            ->assertSee('نظرة عامة على المتجر')
            ->assertSee('language-switcher', false)
            ->assertSee('data-theme-toggle', false);

        $this->actingAs($owner)
            ->get(route('partner.dashboard'))
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl"', false)
            ->assertSee('— شريك QuickMan', false)
            ->assertSee('مرحبًا بعودتك، '.$owner->name)
            ->assertSee('language-switcher', false)
            ->assertSee('data-theme-toggle', false);

        $this->actingAs($rider)
            ->get(route('rider.dashboard'))
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl"', false)
            ->assertSee('— طيار QuickMan', false)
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

    public function test_legacy_marketing_copy_translates_and_preserves_custom_edits(): void
    {
        App::setLocale('ar');

        $legacyBanner = Banner::query()->create([
            'title' => 'Warm bakery & farm groceries at your door in 25 minutes.',
            'subtitle' => 'Order instantly with QuickNow or reserve your exact morning window with QuickDawn starting at 5:00 AM.',
            'badge_text' => 'QUICKNOW · 25 MIN AVG',
            'cta_label' => 'Explore Fresh Market',
        ]);

        $this->assertSame('مخبوزات دافئة وبقالة المزارع عند بابك خلال 25 دقيقة.', $legacyBanner->displayTitle());
        $this->assertSame(
            'اطلب فورًا عبر QuickNow أو احجز نافذتك الصباحية بدقة مع QuickDawn بدءًا من 5:00 صباحًا.',
            $legacyBanner->displaySubtitle()
        );
        $this->assertSame('QUICKNOW · متوسط 25 دقيقة', $legacyBanner->displayBadgeText());
        $this->assertSame('استكشف السوق الطازج', $legacyBanner->displayCtaLabel());

        $legacyCoupon = Coupon::query()->create([
            'code' => 'QUICK50',
            'title' => 'EGP 50 Off Your First Basket',
            'description' => 'Welcome gift for orders above EGP 200.',
            'type' => 'fixed',
            'value' => 50,
        ]);

        $this->assertSame('خصم 50 ج.م على أول سلة لك', $legacyCoupon->displayTitle());
        $this->assertSame('هدية ترحيبية للطلبات فوق 200 ج.م.', $legacyCoupon->displayDescription());

        $legacyBundle = Bundle::query()->create([
            'name' => 'Fresh Farm Harvest Box',
            'slug' => 'fresh-farm-harvest-box',
            'tagline' => 'Six daily-picked organic essentials.',
            'description' => 'Direct from Fayoum & Ismailia growers to your kitchen counter inside one chilled eco crate.',
            'price' => 420,
        ]);

        $this->assertSame('ستة أساسيات عضوية تُقطف يوميًا.', $legacyBundle->displayTagline());
        $this->assertSame(
            'مباشرة من مزارعي الفيوم والإسماعيلية إلى مطبخك داخل صندوق بيئي مبرد.',
            $legacyBundle->displayDescription()
        );

        $currentBundle = Bundle::query()->create([
            'name' => 'Cairo Morning Ritual',
            'slug' => 'cairo-morning-ritual',
            'tagline' => 'Croissants, sourdough, eggs & Ethiopian beans.',
            'description' => 'Everything for a slow weekend breakfast: two boxes of butter croissants, a country sourdough boule, free-range eggs and freshly roasted beans.',
            'price' => 495,
        ]);

        $this->assertSame('كرواسون وخبز ساوردو وبيض وحبوب قهوة إثيوبية.', $currentBundle->displayTagline());
        $this->assertSame(
            'كل ما يلزم لفطور عطلة هادئ: علبتان من الكرواسون بالزبدة، ورغيف ساوردو ريفي، وبيض حر، وحبوب قهوة محمصة طازجة.',
            $currentBundle->displayDescription()
        );

        $legacyBanner->update(['subtitle' => 'Custom legacy subtitle']);
        $legacyCoupon->update(['description' => 'Custom coupon detail']);
        $legacyBundle->update(['description' => 'Custom bundle detail']);

        $this->assertSame('Custom legacy subtitle', $legacyBanner->displaySubtitle());
        $this->assertSame('مخبوزات دافئة وبقالة المزارع عند بابك خلال 25 دقيقة.', $legacyBanner->displayTitle());
        $this->assertSame('Custom coupon detail', $legacyCoupon->displayDescription());
        $this->assertSame('Custom bundle detail', $legacyBundle->displayDescription());

        App::setLocale('en');

        $this->assertSame('Warm bakery & farm groceries at your door in 25 minutes.', $legacyBanner->displayTitle());
        $this->assertSame('Six daily-picked organic essentials.', $legacyBundle->displayTagline());
        $this->assertSame('EGP 50 Off Your First Basket', $legacyCoupon->displayTitle());
    }

    public function test_catalog_seeded_copy_units_and_snapshotted_order_items_translate(): void
    {
        App::setLocale('ar');

        $category = Category::query()->create([
            'name' => 'QuickBakery',
            'slug' => 'quick-bakery',
            'description' => 'Warm sourdough, flaky croissants, and traditional baladi baked before sunrise.',
            'is_active' => true,
        ]);

        $brand = Brand::query()->create([
            'name' => 'Qahwa Lab',
            'slug' => 'qahwa-lab',
            'description' => 'Single-origin specialty beans roasted weekly in Cairo.',
            'origin_country' => 'Ethiopia / Egypt',
            'is_active' => true,
        ]);

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Country Sourdough Boule',
            'slug' => 'country-sourdough-boule',
            'short_description' => 'Naturally leavened 36-hour sourdough with crackling crust.',
            'description' => 'Naturally leavened 36-hour sourdough with crackling crust. Carefully chilled, quality-checked, and dispatched from your nearest QuickHub in insulated bags so every bite lands fresh at your doorstep.',
            'unit_label' => '650g loaf',
            'origin' => 'Egypt',
            'is_active' => true,
        ]);

        $this->assertSame('رغيف 650 جم', $product->displayUnitLabel());
        $this->assertSame(
            'خبز ساوردو مخمّر طبيعيًا لمدة 36 ساعة بقشرة مقرمشة.',
            $product->displayShortDescription()
        );
        $this->assertSame(
            'خبز ساوردو مخمّر طبيعيًا لمدة 36 ساعة بقشرة مقرمشة. تبقى مبردة ومفحوصة الجودة وتُرسل من أقرب مركز QuickHub إليك في أكياس معزولة لتصل كل لقمة طازجة إلى باب منزلك.',
            $product->displayDescription()
        );
        $this->assertSame('مصر', $product->displayOrigin());
        $this->assertSame(
            'حبوب قهوة مختصة من مصدر واحد تُحمّص أسبوعيًا في القاهرة.',
            $brand->displayDescription()
        );
        $this->assertSame('إثيوبيا / مصر', $brand->displayOriginCountry());
        $this->assertSame(
            'خبز ساوردو دافئ وكرواسون هش وخبز بلدي تقليدي يُخبز قبل شروق الشمس.',
            $category->displayDescription()
        );
        $this->assertSame('500 جم', Product::translateUnitLabel('500g'));
        $this->assertSame('1 pc', Product::translateUnitLabel('1 pc'));
        $this->assertNull(Product::translateUnitLabel(null));
        $this->assertSame('المخبوزات', $category->displayName());
        $this->assertSame('رغيف ساوردو ريفي', $product->displayName());
        $this->assertSame('المخبوزات', Category::translateName('QuickBakery'));
        $this->assertSame('رغيف ساوردو ريفي', Product::translateName('Country Sourdough Boule'));
        $this->assertSame('Custom Category', Category::translateName('Custom Category'));
        $this->assertSame('Custom Product', Product::translateName('Custom Product'));

        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);
        $item = OrderItem::query()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'unit_label' => '650g loaf',
            'unit_price' => 80,
            'quantity' => 1,
            'line_total' => 80,
        ]);

        $this->assertSame('650g loaf', $item->unit_label);
        $this->assertSame('رغيف 650 جم', $item->displayUnitLabel());
        $this->assertSame('رغيف ساوردو ريفي', $item->displayProductName());

        $this->withSession(['locale' => 'ar'])
            ->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('<title>رغيف ساوردو ريفي — QuickMan</title>', false)
            ->assertSee('<strong>رغيف ساوردو ريفي</strong>', false)
            ->assertSee('المخبوزات')
            ->assertSee('رغيف 650 جم')
            ->assertSee('خبز ساوردو مخمّر طبيعيًا لمدة 36 ساعة بقشرة مقرمشة.')
            ->assertSee('مصر')
            ->assertDontSee('Country Sourdough Boule')
            ->assertDontSee('QuickBakery')
            ->assertDontSee('Naturally leavened 36-hour sourdough with crackling crust.');

        $this->actingAs($user)
            ->withSession(['locale' => 'ar'])
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('رغيف ساوردو ريفي')
            ->assertSee('رغيف 650 جم')
            ->assertDontSee('Country Sourdough Boule');

        App::setLocale('en');

        $this->assertSame('650g loaf', $product->displayUnitLabel());
        $this->assertSame('Country Sourdough Boule', $product->displayName());
        $this->assertSame('QuickBakery', $category->displayName());
        $this->assertSame('Country Sourdough Boule', Product::translateName('Country Sourdough Boule'));
        $this->assertSame('QuickBakery', Category::translateName('QuickBakery'));
        $this->assertSame('Country Sourdough Boule', $item->displayProductName());
        $this->assertSame('Egypt', $product->displayOrigin());
        $this->assertSame('Ethiopia / Egypt', $brand->displayOriginCountry());
        $this->assertSame($product->description, $product->displayDescription());

        App::setLocale('ar');

        $product->update([
            'name' => 'Hand-written product name',
            'short_description' => 'Hand-written product summary',
            'description' => 'Hand-written product story',
            'unit_label' => '1 pc',
            'origin' => 'Fayoum',
        ]);
        $brand->update(['description' => 'Hand-written brand story', 'origin_country' => 'Customland']);
        $category->update(['name' => 'Hand-written category name', 'description' => 'Hand-written category story']);
        $product->refresh();
        $brand->refresh();
        $category->refresh();

        $this->assertSame('Hand-written product name', $product->displayName());
        $this->assertSame('Hand-written category name', $category->displayName());
        $this->assertSame('Hand-written product name', Product::translateName('Hand-written product name'));
        $this->assertSame('Hand-written category name', Category::translateName('Hand-written category name'));
        $this->assertSame('رغيف ساوردو ريفي', $item->fresh()->displayProductName());
        $this->assertSame('Country Sourdough Boule', $item->fresh()->product_name);
        $this->assertSame('Hand-written product summary', $product->displayShortDescription());
        $this->assertSame('Hand-written product story', $product->displayDescription());
        $this->assertSame('1 pc', $product->displayUnitLabel());
        $this->assertSame('Fayoum', $product->displayOrigin());
        $this->assertSame('Hand-written brand story', $brand->displayDescription());
        $this->assertSame('Customland', $brand->displayOriginCountry());
        $this->assertSame('Hand-written category story', $category->displayDescription());
    }

    public function test_seeded_catalog_name_maps_match_catalog_seeder(): void
    {
        App::setLocale('en');
        $this->seed(CatalogSeeder::class);

        $categories = Category::query()->get();
        $products = Product::query()->get();

        $this->assertCount(10, $categories);
        $this->assertCount(44, $products);

        foreach ($categories as $category) {
            $key = 'categories.names.'.$category->slug;

            $this->assertTrue(Lang::has($key, 'en'), $key);
            $this->assertTrue(Lang::has($key, 'ar'), $key);
            $this->assertSame($category->name, Lang::get($key, [], 'en'), $key);

            $arabic = Lang::get($key, [], 'ar');
            $this->assertIsString($arabic, $key);
            $this->assertNotSame('', $arabic, $key);
            $this->assertNotSame($category->name, $arabic, $key);
            $this->assertMatchesRegularExpression('/\p{Arabic}/u', $arabic, $key);

            App::setLocale('ar');
            $this->assertSame($arabic, $category->displayName(), $key);
            $this->assertSame($arabic, Category::translateName($category->name), $key);
            App::setLocale('en');
        }

        foreach ($products as $product) {
            $key = 'products.names.'.$product->slug;

            $this->assertTrue(Lang::has($key, 'en'), $key);
            $this->assertTrue(Lang::has($key, 'ar'), $key);
            $this->assertSame($product->name, Lang::get($key, [], 'en'), $key);

            $arabic = Lang::get($key, [], 'ar');
            $this->assertIsString($arabic, $key);
            $this->assertNotSame('', $arabic, $key);
            $this->assertNotSame($product->name, $arabic, $key);
            $this->assertMatchesRegularExpression('/\p{Arabic}/u', $arabic, $key);

            App::setLocale('ar');
            $this->assertSame($arabic, $product->displayName(), $key);
            $this->assertSame($arabic, Product::translateName($product->name), $key);
            App::setLocale('en');
        }
    }

    public function test_seeded_catalog_names_render_localized_on_storefront_and_admin_pages(): void
    {
        App::setLocale('en');
        $this->seed(CatalogSeeder::class);

        $dairy = Category::query()->where('slug', 'dairy-eggs')->firstOrFail();
        $milk = Product::query()->where('slug', 'whole-farm-fresh-milk')->firstOrFail();
        $admin = User::factory()->create([
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);

        $this->withSession(['locale' => 'ar']);

        $this->get(route('categories.show', $dairy))
            ->assertOk()
            ->assertSee('<title>الألبان والبيض — QuickMan</title>', false)
            ->assertSee('<strong>الألبان والبيض</strong>', false)
            ->assertSee('<h1>الألبان والبيض</h1>', false)
            ->assertSee('حليب مزرعة طازج كامل الدسم')
            ->assertSee('المخبوزات')
            ->assertDontSee('Dairy & Eggs')
            ->assertDontSee('Whole Farm Fresh Milk')
            ->assertDontSee('QuickBakery');

        $this->get(route('products.show', $milk))
            ->assertOk()
            ->assertSee('<title>حليب مزرعة طازج كامل الدسم — QuickMan</title>', false)
            ->assertSee('<strong>حليب مزرعة طازج كامل الدسم</strong>', false)
            ->assertSee('<h1>حليب مزرعة طازج كامل الدسم</h1>', false)
            ->assertSee('الألبان والبيض')
            ->assertDontSee('Whole Farm Fresh Milk')
            ->assertDontSee('Dairy & Eggs');

        $this->actingAs($admin)
            ->withSession(['locale' => 'ar'])
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('المخبوزات')
            ->assertSee('الألبان والبيض')
            ->assertDontSee('QuickBakery')
            ->assertDontSee('Dairy & Eggs');

        $this->actingAs($admin)
            ->withSession(['locale' => 'ar'])
            ->get(route('admin.products.index', ['category' => 'dairy-eggs']))
            ->assertOk()
            ->assertSee('حليب مزرعة طازج كامل الدسم')
            ->assertSee('بيض بني حر')
            ->assertSee('الألبان والبيض')
            ->assertSee('المخبوزات')
            ->assertDontSee('Whole Farm Fresh Milk')
            ->assertDontSee('Free-Range Brown Eggs')
            ->assertDontSee('Dairy & Eggs')
            ->assertDontSee('QuickBakery');

        $this->actingAs($admin)
            ->withSession(['locale' => 'ar'])
            ->get(route('admin.products.edit', $milk))
            ->assertOk()
            ->assertSee('<h2 style="font-size: 20px;">حليب مزرعة طازج كامل الدسم</h2>', false)
            ->assertSee('value="Whole Farm Fresh Milk"', false)
            ->assertSee('الألبان والبيض')
            ->assertSee('المخبوزات')
            ->assertDontSee('Dairy & Eggs');
    }

    public function test_seeded_catalog_names_render_localized_in_partner_dashboard(): void
    {
        App::setLocale('en');
        $this->seed(CatalogSeeder::class);

        $store = Store::defaultStore();
        $milk = Product::query()->where('slug', 'whole-farm-fresh-milk')->firstOrFail();
        $owner = User::factory()->create([
            'role' => UserRole::StoreOwner,
            'is_active' => true,
        ]);
        $store->update(['owner_id' => $owner->id, 'status' => 'approved', 'is_active' => true]);
        $owner->update(['store_id' => $store->id]);

        $this->actingAs($owner)
            ->withSession(['locale' => 'ar'])
            ->get(route('partner.products.index', ['search' => 'Whole']))
            ->assertOk()
            ->assertSee('حليب مزرعة طازج كامل الدسم')
            ->assertSee('الألبان والبيض')
            ->assertSee('المخبوزات')
            ->assertDontSee('Whole Farm Fresh Milk')
            ->assertDontSee('Dairy & Eggs')
            ->assertDontSee('QuickBakery');

        $this->actingAs($owner)
            ->withSession(['locale' => 'ar'])
            ->get(route('partner.products.edit', $milk))
            ->assertOk()
            ->assertSee('<title>تعديل حليب مزرعة طازج كامل الدسم — شريك QuickMan</title>', false)
            ->assertSee('<h2>حليب مزرعة طازج كامل الدسم</h2>', false)
            ->assertSee('value="Whole Farm Fresh Milk"', false)
            ->assertSee('الألبان والبيض')
            ->assertSee('المخبوزات')
            ->assertDontSee('Dairy & Eggs');
    }

    public function test_activity_log_translates_seeded_catalog_subjects_and_stock_descriptions(): void
    {
        App::setLocale('en');

        $category = Category::query()->create([
            'name' => 'Dairy & Eggs',
            'slug' => 'dairy-eggs',
            'is_active' => true,
        ]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Whole Farm Fresh Milk',
            'slug' => 'whole-farm-fresh-milk',
            'stock_quantity' => 74,
            'low_stock_threshold' => 10,
            'is_active' => true,
        ]);
        $customCategory = Category::query()->create([
            'name' => 'Custom Pantry',
            'slug' => 'custom-pantry',
            'is_active' => true,
        ]);
        $customProduct = Product::factory()->create([
            'category_id' => $customCategory->id,
            'name' => 'House Granola',
            'slug' => 'house-granola',
            'stock_quantity' => 5,
            'is_active' => true,
        ]);

        $createdProductLog = ActivityLog::query()
            ->where('description', 'Created Product Whole Farm Fresh Milk')
            ->firstOrFail();
        $createdCategoryLog = ActivityLog::query()
            ->where('description', 'Created Category Dairy & Eggs')
            ->firstOrFail();

        $legacyArabicLog = ActivityLog::query()->create([
            'event' => 'updated',
            'description' => 'تم التحديث: منتج Whole Farm Fresh Milk',
        ]);
        $legacyArabicCategoryLog = ActivityLog::query()->create([
            'event' => 'updated',
            'description' => 'تم الحذف: فئة Dairy & Eggs',
        ]);
        $customLog = ActivityLog::query()->create([
            'event' => 'created',
            'description' => 'Created Product House Granola',
        ]);
        $englishRestockLog = ActivityLog::query()->create([
            'event' => 'stock_adjusted',
            'description' => 'Restocked Whole Farm Fresh Milk (+7)',
        ]);
        $englishStockLog = ActivityLog::query()->create([
            'event' => 'stock_adjusted',
            'description' => 'Updated stock for Whole Farm Fresh Milk (12 → 3)',
        ]);

        App::setLocale('ar');

        $this->assertSame('تم الإنشاء: منتج حليب مزرعة طازج كامل الدسم', $createdProductLog->displayDescription());
        $this->assertSame('تم الإنشاء: فئة الألبان والبيض', $createdCategoryLog->displayDescription());
        $this->assertSame('تم التحديث: منتج حليب مزرعة طازج كامل الدسم', $legacyArabicLog->displayDescription());
        $this->assertSame('تم الحذف: فئة الألبان والبيض', $legacyArabicCategoryLog->displayDescription());
        $this->assertSame('تم الإنشاء: منتج House Granola', $customLog->displayDescription());
        $this->assertSame(
            'تمت إعادة تعبئة المخزون لـ حليب مزرعة طازج كامل الدسم (+7)',
            $englishRestockLog->displayDescription()
        );
        $this->assertSame(
            'تم تحديث مخزون حليب مزرعة طازج كامل الدسم (12 → 3)',
            $englishStockLog->displayDescription()
        );

        $inventory = app(InventoryService::class);

        $inventory->restock($product, 10, 'Morning delivery');
        $restockLog = ActivityLog::query()
            ->where('event', 'stock_adjusted')
            ->where('description', 'تمت إعادة تعبئة المخزون لـ Whole Farm Fresh Milk (+10)')
            ->firstOrFail();

        $this->assertSame(
            'تمت إعادة تعبئة المخزون لـ حليب مزرعة طازج كامل الدسم (+10)',
            $restockLog->displayDescription()
        );

        $inventory->setExact($product->fresh(), 5, 'Stock count');
        $stockUpdatedLog = ActivityLog::query()
            ->where('event', 'stock_adjusted')
            ->where('description', 'تم تحديث مخزون Whole Farm Fresh Milk (84 → 5)')
            ->firstOrFail();

        $this->assertSame(
            'تم تحديث مخزون حليب مزرعة طازج كامل الدسم (84 → 5)',
            $stockUpdatedLog->displayDescription()
        );

        $inventory->restock($customProduct, 3);
        $customStockLog = ActivityLog::query()
            ->where('event', 'stock_adjusted')
            ->where('description', 'تمت إعادة تعبئة المخزون لـ House Granola (+3)')
            ->firstOrFail();

        $this->assertSame('تمت إعادة تعبئة المخزون لـ House Granola (+3)', $customStockLog->displayDescription());

        App::setLocale('en');

        $this->assertSame('Created Product Whole Farm Fresh Milk', $createdProductLog->displayDescription());
        $this->assertSame('Created Category Dairy & Eggs', $createdCategoryLog->displayDescription());
        $this->assertSame('Updated Product Whole Farm Fresh Milk', $legacyArabicLog->displayDescription());
        $this->assertSame('Deleted Category Dairy & Eggs', $legacyArabicCategoryLog->displayDescription());
        $this->assertSame('Restocked Whole Farm Fresh Milk (+7)', $englishRestockLog->displayDescription());
        $this->assertSame('Updated stock for Whole Farm Fresh Milk (12 → 3)', $englishStockLog->displayDescription());
        $this->assertSame('Restocked Whole Farm Fresh Milk (+10)', $restockLog->displayDescription());
        $this->assertSame('Updated stock for Whole Farm Fresh Milk (84 → 5)', $stockUpdatedLog->displayDescription());
        $this->assertSame('Restocked House Granola (+3)', $customStockLog->displayDescription());
    }

    public function test_address_labels_landmarks_and_mansoura_zone_translate(): void
    {
        App::setLocale('ar');

        $this->assertSame('المنصورة', translate_location_name('cities', 'Mansoura'));
        $this->assertSame('وسط المنصورة', translate_location_name('zones', 'Mansoura Central'));
        $this->assertSame('QuickHub الجامعة', translate_location_name('hubs', 'QuickHub University'));
        $this->assertSame('New Borg', translate_location_name('cities', 'New Borg'));

        $user = User::factory()->create();
        $zone = DeliveryZone::query()->create([
            'name' => 'Mansoura Central',
            'slug' => 'mansoura-central',
            'city' => 'Mansoura',
            'hub_name' => 'QuickHub University',
            'hub_code' => 'QH-MNS-01',
            'delivery_fee' => 20,
            'min_order_amount' => 100,
            'free_delivery_threshold' => 400,
            'eta_minutes' => 25,
            'is_active' => true,
        ]);

        $this->assertSame('وسط المنصورة', $zone->displayName());
        $this->assertSame('المنصورة', $zone->displayCity());
        $this->assertSame('QuickHub الجامعة', $zone->displayHubName());

        $home = Address::query()->create([
            'user_id' => $user->id,
            'delivery_zone_id' => $zone->id,
            'label' => 'Home',
            'street' => '12 El Gomhoria St',
            'building' => '4',
            'landmark' => 'Near QuickHub University',
            'is_default' => true,
        ]);

        $this->assertSame('المنزل', $home->displayLabel());
        $this->assertSame('بالقرب من QuickHub الجامعة', $home->displayLandmark());
        $this->assertSame('12 El Gomhoria St, مبنى 4, وسط المنصورة', $home->formatted_address);

        $work = Address::query()->create([
            'user_id' => $user->id,
            'delivery_zone_id' => $zone->id,
            'label' => 'Work',
            'street' => '5 Port Said St',
            'building' => '8',
            'landmark' => 'Near QuickHub Degla',
        ]);

        $this->assertSame('العمل', $work->displayLabel());
        $this->assertSame('بالقرب من QuickHub الدقلة', $work->displayLandmark());

        $custom = Address::query()->create([
            'user_id' => $user->id,
            'delivery_zone_id' => $zone->id,
            'label' => 'Parents',
            'street' => '9 Corniche Rd',
            'building' => '2',
            'landmark' => 'Near Corner Bakery',
        ]);

        $this->assertSame('Parents', $custom->displayLabel());
        $this->assertSame('Near Corner Bakery', $custom->displayLandmark());

        $custom->update(['landmark' => 'Opposite the park']);
        $this->assertSame('Opposite the park', $custom->displayLandmark());

        App::setLocale('en');

        $this->assertSame('Home', $home->displayLabel());
        $this->assertSame('Near QuickHub University', $home->displayLandmark());
    }

    public function test_activity_log_translates_delivery_zone_and_legacy_subject_copy(): void
    {
        App::setLocale('ar');

        $cases = [
            'Created DeliveryZone Mansoura Central' => 'تم الإنشاء: منطقة توصيل وسط المنصورة',
            'Created Delivery zone Shibin El Kom' => 'تم الإنشاء: منطقة توصيل شبين الكوم',
            'Updated DeliveryZone Custom Zone' => 'تم التحديث: منطقة توصيل Custom Zone',
            'تم التحديث: Delivery zone Maadi' => 'تم التحديث: منطقة توصيل المعادي',
            'Created Banner Warm bakery & farm groceries at your door in 25 minutes.' => 'تم الإنشاء: بانر مخبوزات دافئة وبقالة المزارع عند بابك خلال 25 دقيقة.',
            'Updated Coupon EGP 50 Off Your First Basket' => 'تم التحديث: كوبون خصم 50 ج.م على أول سلة لك',
            'Created Coupon EGP 50 Off Your First Cart' => 'تم الإنشاء: كوبون خصم 50 ج.م على أول سلة لك',
        ];

        foreach ($cases as $description => $expected) {
            $log = ActivityLog::query()->create([
                'event' => 'created',
                'description' => $description,
            ]);

            $this->assertSame($expected, $log->displayDescription(), $description);
        }

        App::setLocale('en');

        $legacyLog = ActivityLog::query()
            ->where('description', 'Created DeliveryZone Mansoura Central')
            ->firstOrFail();

        $this->assertSame('Created Delivery zone Mansoura Central', $legacyLog->displayDescription());
    }

    public function test_store_layout_translates_legacy_seeded_settings_and_preserves_custom_settings(): void
    {
        $settings = app(SettingService::class);
        $settings->set('announcement_bar_enabled', true);

        $settings->set('store_tagline', 'Fresh groceries and everyday essentials from your neighborhood.');
        $settings->set('announcement_bar_text', 'Free delivery on orders over EGP 450 · Use QUICK50 for EGP 50 off your first order');

        $this->withSession(['locale' => 'ar'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('content="بقالة طازجة ومستلزمات يومية من الحي الذي تسكن فيه."', false)
            ->assertSee('توصيل مجاني للطلبات فوق 450 ج.م · استخدم كود QUICK50 لخصم 50 ج.م على أول طلب')
            ->assertDontSee('Free delivery on orders over EGP 450');

        $settings->set('store_tagline', 'Your neighborhood, delivered at lightning speed.');
        $settings->set('announcement_bar_text', 'Use code QUICK50 for EGP 50 off your first basket · Free delivery over EGP 450!');

        $this->withSession(['locale' => 'ar'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('content="بقالة طازجة ومستلزمات يومية من الحي الذي تسكن فيه."', false)
            ->assertSee('توصيل مجاني للطلبات فوق 450 ج.م · استخدم كود QUICK50 لخصم 50 ج.م على أول طلب')
            ->assertDontSee('Use code QUICK50 for EGP 50 off your first basket');

        $settings->set('store_tagline', 'Custom neighborhood promise');
        $settings->set('announcement_bar_text', 'Custom announcement ribbon');

        $this->withSession(['locale' => 'ar'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('content="Custom neighborhood promise"', false)
            ->assertSee('Custom announcement ribbon')
            ->assertDontSee('بقالة طازجة ومستلزمات يومية من الحي الذي تسكن فيه.');

        $this->withSession(['locale' => 'en'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('content="Custom neighborhood promise"', false)
            ->assertSee('Custom announcement ribbon');
    }
}
