<?php

namespace Database\Seeders;

use App\Enums\CouponType;
use App\Models\Banner;
use App\Models\Coupon;
use App\Models\NewsletterSubscriber;
use App\Models\StoreSetting;
use Illuminate\Database\Seeder;

class MarketingSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'title' => 'Warm bakery & farm groceries at your door in 25 minutes.',
                'subtitle' => 'Order instantly with QuickNow or reserve your exact morning window with QuickDawn starting at 5:00 AM.',
                'badge_text' => 'QUICKNOW · 25 MIN AVG',
                'cta_label' => 'Explore Fresh Market',
                'cta_url' => '/shop',
                'bg_gradient' => 'linear-gradient(130deg, #0F172A 0%, #1E293B 58%, #FF6B2B 145%)',
                'placement' => 'hero',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'QuickDrops: up to 25% off artisan pastries & coffee.',
                'subtitle' => 'Freshly pulled flash deals refreshed daily from our micro-bakery and Cairo roasteries.',
                'badge_text' => 'LIVE FLASH DROPS',
                'cta_label' => 'Grab Flash Deals',
                'cta_url' => '/deals',
                'bg_gradient' => 'linear-gradient(125deg, #7C2D12 0%, #C2410C 55%, #FFB020 130%)',
                'placement' => 'promo',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Unlock 4% cashback on every order with QuickPass.',
                'subtitle' => 'Free QuickDawn slots, priority rider dispatch, and instant QuickWallet rewards.',
                'badge_text' => 'QUICKPASS MEMBERSHIP',
                'cta_label' => 'See Bundles & Perks',
                'cta_url' => '/bundles',
                'bg_gradient' => 'linear-gradient(125deg, #064E3B 0%, #0D9488 65%, #14B8A6 130%)',
                'placement' => 'promo',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::query()->firstOrCreate(['title' => $banner['title']], $banner);
        }

        $coupons = [
            ['code' => 'QUICK50', 'title' => 'EGP 50 Off Your First Basket', 'description' => 'Welcome gift for orders above EGP 200.', 'type' => CouponType::Fixed, 'value' => 50, 'min_order_amount' => 200, 'max_discount_amount' => null, 'usage_limit' => 500, 'usage_limit_per_user' => 1, 'times_used' => 84, 'expires_at' => now()->addMonths(4)],
            ['code' => 'DAWN15', 'title' => '15% Off Morning Runs', 'description' => 'Save up to EGP 120 on fresh bakery & coffee.', 'type' => CouponType::Percentage, 'value' => 15, 'min_order_amount' => 180, 'max_discount_amount' => 120, 'usage_limit' => 1000, 'usage_limit_per_user' => 3, 'times_used' => 142, 'expires_at' => now()->addMonths(3)],
            ['code' => 'FREEDROP', 'title' => 'Free QuickNow Delivery', 'description' => 'Zero delivery fee on any basket above EGP 150.', 'type' => CouponType::FreeDelivery, 'value' => 0, 'min_order_amount' => 150, 'max_discount_amount' => null, 'usage_limit' => 800, 'usage_limit_per_user' => 5, 'times_used' => 209, 'expires_at' => now()->addMonths(2)],
            ['code' => 'FRESH20', 'title' => '20% Off Farm Produce', 'description' => 'Max discount EGP 90 on organic market orders.', 'type' => CouponType::Percentage, 'value' => 20, 'min_order_amount' => 250, 'max_discount_amount' => 90, 'usage_limit' => 300, 'usage_limit_per_user' => 2, 'times_used' => 63, 'expires_at' => now()->addWeeks(6)],
            ['code' => 'WEEKEND75', 'title' => 'EGP 75 Off Family Feast', 'description' => 'Great for Friday Grill Night bundles.', 'type' => CouponType::Fixed, 'value' => 75, 'min_order_amount' => 500, 'max_discount_amount' => null, 'usage_limit' => 250, 'usage_limit_per_user' => 1, 'times_used' => 41, 'expires_at' => now()->addMonths(1)],
        ];

        foreach ($coupons as $c) {
            Coupon::query()->firstOrCreate(['code' => $c['code']], array_merge($c, ['starts_at' => now()->subDays(10), 'is_active' => true]));
        }

        $settings = [
            ['key' => 'store_name', 'value' => 'QuickMan', 'group' => 'general', 'type' => 'string', 'label' => 'Storefront Name', 'description' => 'Displayed in header, emails, and invoices.'],
            ['key' => 'store_tagline', 'value' => 'Your neighborhood, delivered at lightning speed.', 'group' => 'general', 'type' => 'string', 'label' => 'Brand Tagline', 'description' => 'Primary positioning copy on the homepage.'],
            ['key' => 'support_phone', 'value' => '+20 100 555 0199', 'group' => 'general', 'type' => 'string', 'label' => 'Support Hotline', 'description' => 'Visible in footer and order tracking page.'],
            ['key' => 'support_email', 'value' => 'hello@quickman.eg', 'group' => 'general', 'type' => 'string', 'label' => 'Support Email', 'description' => 'Sender and contact email for customers.'],
            ['key' => 'quicknow_fee', 'value' => '25', 'group' => 'delivery', 'type' => 'float', 'label' => 'Default QuickNow Fee (EGP)', 'description' => 'Fallback fee when zone override is absent.'],
            ['key' => 'quickdawn_fee', 'value' => '15', 'group' => 'delivery', 'type' => 'float', 'label' => 'Default QuickDawn Fee (EGP)', 'description' => 'Scheduled next-morning drop fee.'],
            ['key' => 'free_delivery_threshold', 'value' => '450', 'group' => 'delivery', 'type' => 'float', 'label' => 'Free Delivery Threshold (EGP)', 'description' => 'Basket subtotal needed for free delivery.'],
            ['key' => 'announcement_bar_text', 'value' => 'Use code QUICK50 for EGP 50 off your first basket · Free delivery over EGP 450!', 'group' => 'marketing', 'type' => 'string', 'label' => 'Top Announcement Bar', 'description' => 'Shown across the storefront top ribbon.'],
            ['key' => 'announcement_bar_enabled', 'value' => '1', 'group' => 'marketing', 'type' => 'boolean', 'label' => 'Enable Announcement Bar', 'description' => 'Toggle the promotional top bar on or off.'],
            ['key' => 'maintenance_mode', 'value' => '0', 'group' => 'system', 'type' => 'boolean', 'label' => 'Order Intake Paused', 'description' => 'Temporarily pause new checkout submissions.'],
        ];

        foreach ($settings as $s) {
            StoreSetting::query()->firstOrCreate(['key' => $s['key']], $s);
        }

        $subscribers = [
            ['email' => 'maya.k@example.com', 'name' => 'Maya Karim', 'zone_preference' => 'Maadi'],
            ['email' => 'adam.z@example.com', 'name' => 'Adam Zaher', 'zone_preference' => 'Zamalek'],
            ['email' => 'dina.h@example.com', 'name' => 'Dina Hamed', 'zone_preference' => 'New Cairo'],
            ['email' => 'khaled.m@example.com', 'name' => 'Khaled Magdy', 'zone_preference' => 'Smouha'],
        ];

        foreach ($subscribers as $sub) {
            NewsletterSubscriber::query()->firstOrCreate(
                ['email' => $sub['email']],
                array_merge($sub, ['is_subscribed' => true, 'subscribed_at' => now()->subDays(rand(1, 20))])
            );
        }
    }
}
