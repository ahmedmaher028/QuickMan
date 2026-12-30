<?php

return [
    'brand' => [
        'name' => env('QUICKMAN_BRAND_NAME', 'QuickMan'),
        'tagline' => 'Fresh groceries and everyday essentials from your neighborhood hub.',
        'support_email' => env('QUICKMAN_SUPPORT_EMAIL', 'hello@quickman.eg'),
        'support_phone' => env('QUICKMAN_SUPPORT_PHONE', '+20 100 555 0199'),
        'currency' => env('QUICKMAN_CURRENCY', 'EGP'),
        'currency_symbol' => 'EGP',
        'primary_color' => '#0F172A',
        'accent_color' => '#FF6B2B',
    ],

    'delivery' => [
        'quicknow_fee' => (float) env('QUICKMAN_QUICKNOW_FEE', 25.00),
        'quickdawn_fee' => (float) env('QUICKMAN_QUICKDAWN_FEE', 15.00),
        'free_delivery_threshold' => (float) env('QUICKMAN_FREE_DELIVERY_THRESHOLD', 450.00),
        'default_eta_minutes' => 25,
        'max_slot_capacity' => 40,
        'dawn_slot_windows' => [
            ['label' => 'Early Rise', 'starts_at' => '05:00', 'ends_at' => '07:00', 'period' => 'early_morning'],
            ['label' => 'Fresh Morning', 'starts_at' => '07:00', 'ends_at' => '09:00', 'period' => 'morning'],
            ['label' => 'Brunch Drop', 'starts_at' => '09:00', 'ends_at' => '11:00', 'period' => 'late_morning'],
            ['label' => 'Midday Run', 'starts_at' => '11:00', 'ends_at' => '13:00', 'period' => 'midday'],
        ],
    ],

    'loyalty' => [
        'welcome_bonus' => 50.00,
        'points_per_egp' => 1,
        'cashback_rate_standard' => 0.015,
        'cashback_rate_quickpass' => 0.04,
        'quickpass_monthly_fee' => 99.00,
    ],

    'inventory' => [
        'low_stock_threshold' => (int) env('QUICKMAN_LOW_STOCK_THRESHOLD', 10),
        'critical_stock_threshold' => 3,
        'auto_hide_out_of_stock' => false,
    ],

    'cart' => [
        'cookie_name' => 'quickman_cart_token',
        'cookie_lifetime_minutes' => 60 * 24 * 30,
        'abandoned_after_days' => 7,
        'max_quantity_per_item' => 25,
    ],

    'cache' => [
        'categories_ttl' => 3600,
        'banners_ttl' => 1800,
        'featured_products_ttl' => 900,
        'settings_ttl' => 3600,
        'zones_ttl' => 3600,
        'analytics_ttl' => 300,
    ],

    'pagination' => [
        'storefront_products' => 12,
        'admin_default' => 15,
        'reviews' => 8,
    ],

    'uploads' => [
        'disk' => env('QUICKMAN_MEDIA_DISK', 'public'),
        'max_size_kb' => 4096,
        'allowed_mimes' => ['jpg', 'jpeg', 'png', 'webp', 'svg'],
    ],

    'tax' => [
        'vat_rate' => (float) env('QUICKMAN_VAT_RATE', 0.00),
    ],
];
