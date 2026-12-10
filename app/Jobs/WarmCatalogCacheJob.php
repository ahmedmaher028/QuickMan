<?php

namespace App\Jobs;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class WarmCatalogCacheJob implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        Cache::put(
            'quickman.nav_categories',
            Category::query()->active()->root()->orderBy('sort_order')->get(),
            (int) config('quickman.cache.categories_ttl', 3600)
        );

        Cache::put(
            'quickman.featured_products',
            Product::query()->with(['category', 'brand'])->active()->featured()->inStock()->limit(8)->get(),
            (int) config('quickman.cache.featured_products_ttl', 900)
        );

        Cache::put(
            'quickman.flash_deals',
            Product::query()->with(['category', 'brand'])->active()->flashDeals()->inStock()->limit(6)->get(),
            (int) config('quickman.cache.featured_products_ttl', 900)
        );
    }
}
