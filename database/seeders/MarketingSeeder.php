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
                'title' => 'Fresh groceries and bakery, delivered in about 25 minutes.',
                'subtitle' => 'Shop local produce, small-batch coffee, and everyday essentials from the hub nearest you.',
                'badge_text' => 'Same-day delivery',
                'cta_label' => 'Start shopping',
                'cta_url' => '/shop',
                'image_path' => null,
                'bg_gradient' => 'linear-gradient(135deg, #16382B 0%, #1F5C43 62%, #2F7D5A 100%)',
                'placement' => 'hero',
                'sort_order' => 1,
                'starts_at' => now()->subDays(7),
                'ends_at' => now()->addMonths(3),
                'is_active' => true,
            ],
            [
                'title' => 'Weekly deals on coffee, bakery and pantry staples.',
                'subtitle' => 'Save up to 25% on small-batch roasts and fresh bakes while stocks last.',
                'badge_text' => "This week's deals",
                'cta_label' => 'Shop deals',
                'cta_url' => '/deals',
                'image_path' => 'assets/products/ethiopian-yirgacheffe-beans.jpg',
                'bg_gradient' => 'linear-gradient(125deg, #7C2D12 0%, #C2410C 62%, #EA7A3C 100%)',
                'placement' => 'promo',
                'sort_order' => 2,
                'starts_at' => now()->subDays(3),
                'ends_at' => now()->addDays(21),
                'is_active' => true,
            ],
            [
                'title' => 'Bundle your week and save up to 18%.',
                'subtitle' => 'Grouped boxes for breakfast, meal prep and family dinners, ready in one tap.',
                'badge_text' => 'Grouped offers',
                'cta_label' => 'Browse offers',
                'cta_url' => '/offers',
                'image_path' => 'assets/products/french-butter-croissants.jpg',
                'bg_gradient' => 'linear-gradient(125deg, #0F3D33 0%, #0F766E 70%, #149487 100%)',
                'placement' => 'promo',
                'sort_order' => 3,
                'starts_at' => now()->subDay(),
                'ends_at' => now()->addWeeks(6),
                'is_active' => true,
            ],
            [
                'title' => 'Weekend flash drop — 20% off farm produce.',
                'subtitle' => 'Starts Friday morning across all hubs while stocks last.',
                'badge_text' => 'Coming soon',
                'cta_label' => 'Preview deals',
                'cta_url' => '/deals',
                'image_path' => null,
                'bg_gradient' => 'linear-gradient(125deg, #92400E 0%, #D97706 65%, #F59E0B 100%)',
                'placement' => 'promo',
                'sort_order' => 4,
                'starts_at' => now()->addDays(3),
                'ends_at' => now()->addDays(10),
                'is_active' => true,
            ],
            [
                'title' => 'Fresh from the farm, delivered in about 25 minutes.',
                'subtitle' => 'Hand-picked produce, warm bakery and everyday essentials from hubs near you.',
                'badge_text' => 'Shop the market',
                'cta_label' => 'Browse groceries',
                'cta_url' => '/shop',
                'image_path' => 'assets/products/ismailia-sweet-strawberries.jpg',
                'bg_gradient' => 'linear-gradient(125deg, #14532D 0%, #1F6F50 60%, #34A36B 100%)',
                'placement' => 'shop',
                'sort_order' => 1,
                'starts_at' => now()->subWeek(),
                'ends_at' => now()->addMonths(2),
                'is_active' => true,
            ],
            [
                'title' => 'Grouped offers, priced to save.',
                'subtitle' => 'Breakfast boxes, meal prep kits and family feasts — add a whole group to your cart in one tap.',
                'badge_text' => 'Weekly bundles',
                'cta_label' => 'View offers',
                'cta_url' => '/offers',
                'image_path' => 'assets/products/country-sourdough-boule.jpg',
                'bg_gradient' => 'linear-gradient(125deg, #0F3D33 0%, #0F766E 70%, #149487 100%)',
                'placement' => 'offers',
                'sort_order' => 1,
                'starts_at' => now()->subWeek(),
                'ends_at' => now()->addMonths(2),
                'is_active' => true,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::query()->updateOrCreate(['title' => $banner['title']], $banner);
        }

        $coupons = [
            ['code' => 'QUICK50', 'title' => 'EGP 50 Off Your First Cart', 'description' => 'Welcome gift for orders above EGP 200.', 'type' => CouponType::Fixed, 'value' => 50, 'min_order_amount' => 200, 'max_discount_amount' => null, 'usage_limit' => 500, 'usage_limit_per_user' => 1, 'times_used' => 84, 'expires_at' => now()->addMonths(4)],
            ['code' => 'DAWN15', 'title' => '15% Off Morning Runs', 'description' => 'Save up to EGP 120 on fresh bakery & coffee.', 'type' => CouponType::Percentage, 'value' => 15, 'min_order_amount' => 180, 'max_discount_amount' => 120, 'usage_limit' => 1000, 'usage_limit_per_user' => 3, 'times_used' => 142, 'expires_at' => now()->addMonths(3)],
            ['code' => 'FREEDROP', 'title' => 'Free QuickNow Delivery', 'description' => 'Zero delivery fee on any cart above EGP 150.', 'type' => CouponType::FreeDelivery, 'value' => 0, 'min_order_amount' => 150, 'max_discount_amount' => null, 'usage_limit' => 800, 'usage_limit_per_user' => 5, 'times_used' => 209, 'expires_at' => now()->addMonths(2)],
            ['code' => 'FRESH20', 'title' => '20% Off Farm Produce', 'description' => 'Max discount EGP 90 on organic market orders.', 'type' => CouponType::Percentage, 'value' => 20, 'min_order_amount' => 250, 'max_discount_amount' => 90, 'usage_limit' => 300, 'usage_limit_per_user' => 2, 'times_used' => 63, 'expires_at' => now()->addWeeks(6)],
            ['code' => 'WEEKEND75', 'title' => 'EGP 75 Off Family Feast', 'description' => 'Great for Friday Grill Night bundles.', 'type' => CouponType::Fixed, 'value' => 75, 'min_order_amount' => 500, 'max_discount_amount' => null, 'usage_limit' => 250, 'usage_limit_per_user' => 1, 'times_used' => 41, 'expires_at' => now()->addMonths(1)],
        ];

        foreach ($coupons as $c) {
            Coupon::query()->firstOrCreate(['code' => $c['code']], array_merge($c, ['starts_at' => now()->subDays(10), 'is_active' => true]));
        }

        $settings = [
            ['key' => 'store_name', 'value' => 'QuickMan', 'group' => 'general', 'type' => 'string', 'label' => 'Storefront Name', 'description' => 'Displayed in header, emails, and invoices.'],
            ['key' => 'store_tagline', 'value' => 'Fresh groceries and everyday essentials from your neighborhood.', 'group' => 'general', 'type' => 'string', 'label' => 'Brand Tagline', 'description' => 'Primary positioning copy on the homepage.'],
            ['key' => 'support_phone', 'value' => '+20 100 555 0199', 'group' => 'general', 'type' => 'string', 'label' => 'Support Hotline', 'description' => 'Visible in footer and order tracking page.'],
            ['key' => 'support_email', 'value' => 'hello@quickman.eg', 'group' => 'general', 'type' => 'string', 'label' => 'Support Email', 'description' => 'Sender and contact email for customers.'],
            ['key' => 'quicknow_fee', 'value' => '25', 'group' => 'delivery', 'type' => 'float', 'label' => 'Default QuickNow Fee (EGP)', 'description' => 'Fallback fee when zone override is absent.'],
            ['key' => 'quickdawn_fee', 'value' => '15', 'group' => 'delivery', 'type' => 'float', 'label' => 'Default QuickDawn Fee (EGP)', 'description' => 'Scheduled next-morning drop fee.'],
            ['key' => 'free_delivery_threshold', 'value' => '450', 'group' => 'delivery', 'type' => 'float', 'label' => 'Free Delivery Threshold (EGP)', 'description' => 'Cart subtotal needed for free delivery.'],
            ['key' => 'announcement_bar_text', 'value' => 'Free delivery on orders over EGP 450 · Use QUICK50 for EGP 50 off your first order', 'group' => 'marketing', 'type' => 'string', 'label' => 'Top Announcement Bar', 'description' => 'Shown across the storefront top ribbon.'],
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
