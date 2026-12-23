<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Services\StoreContext;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class WarmCacheCommand extends Command
{
    protected $signature = 'quickman:warm-cache';

    protected $description = 'Pre-warm storefront categories, featured products, and flash drops caches';

    public function handle(StoreContext $context): int
    {
        $stores = Store::query()->active()->orderBy('id')->get();

        if ($stores->isEmpty()) {
            $stores = collect([Store::defaultStore()]);
        }

        $ttl = (int) config('quickman.cache.categories_ttl', 3600);
        $featuredTtl = (int) config('quickman.cache.featured_products_ttl', 900);

        foreach ($stores as $store) {
            $context->run($store, function () use ($context, $ttl, $featuredTtl): void {
                Cache::put(
                    $context->cacheKey('nav_categories'),
                    Category::query()->active()->root()->orderBy('sort_order')->limit(8)->get()->toArray(),
                    $ttl
                );

                Cache::put(
                    $context->cacheKey('featured_products'),
                    Product::query()->active()->featured()->inStock()->orderByDesc('sales_count')->limit(8)->pluck('id')->all(),
                    $featuredTtl
                );

                Cache::put(
                    $context->cacheKey('flash_deals'),
                    Product::query()->active()->flashDeals()->inStock()->limit(4)->pluck('id')->all(),
                    $featuredTtl
                );
            });
        }

        $this->components->info("Storefront catalog caches warmed for {$stores->count()} store(s).");

        return self::SUCCESS;
    }
}
