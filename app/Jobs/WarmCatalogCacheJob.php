<?php

namespace App\Jobs;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Support\StoreContext;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class WarmCatalogCacheJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public ?int $storeId = null) {}

    public function handle(): void
    {
        $context = app(StoreContext::class);
        $store = $this->storeId ? Store::query()->find($this->storeId) : null;

        $warm = function () use ($context): void {
            Cache::put(
                $context->cacheKey('nav_categories'),
                Category::query()->active()->root()->orderBy('sort_order')->limit(8)->get()->toArray(),
                (int) config('quickman.cache.categories_ttl', 3600)
            );

            Cache::put(
                $context->cacheKey('featured_products'),
                Product::query()->active()->featured()->inStock()->orderByDesc('sales_count')->limit(8)->pluck('id')->all(),
                (int) config('quickman.cache.featured_products_ttl', 900)
            );

            Cache::put(
                $context->cacheKey('flash_deals'),
                Product::query()->active()->flashDeals()->inStock()->limit(4)->pluck('id')->all(),
                (int) config('quickman.cache.featured_products_ttl', 900)
            );
        };

        if ($store) {
            $context->run($store, $warm);

            return;
        }

        $warm();
    }
}
