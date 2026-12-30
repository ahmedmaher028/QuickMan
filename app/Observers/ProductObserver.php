<?php

namespace App\Observers;

use App\Models\Product;
use App\Services\StoreContext;
use Illuminate\Support\Facades\Cache;

class ProductObserver
{
    public function saved(Product $product): void
    {
        $this->forgetCaches($product);
    }

    public function deleted(Product $product): void
    {
        $this->forgetCaches($product);
    }

    private function forgetCaches(Product $product): void
    {
        $context = app(StoreContext::class);
        $storeId = $product->store_id;

        Cache::forget($context->cacheKey('featured_products', $storeId));
        Cache::forget($context->cacheKey('flash_deals', $storeId));
        Cache::forget($context->cacheKey('admin.dashboard_stats', $storeId));
    }
}
