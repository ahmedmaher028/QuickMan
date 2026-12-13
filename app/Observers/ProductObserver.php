<?php

namespace App\Observers;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class ProductObserver
{
    public function saved(Product $product): void
    {
        Cache::forget('quickman.featured_products');
        Cache::forget('quickman.flash_deals');
        Cache::forget('quickman.admin.dashboard_stats');
    }

    public function deleted(Product $product): void
    {
        Cache::forget('quickman.featured_products');
        Cache::forget('quickman.flash_deals');
        Cache::forget('quickman.admin.dashboard_stats');
    }
}
