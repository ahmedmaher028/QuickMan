<?php

namespace App\Observers;

use App\Models\Category;
use App\Services\StoreContext;
use Illuminate\Support\Facades\Cache;

class CategoryObserver
{
    public function saved(Category $category): void
    {
        $this->forgetCache($category);
    }

    public function deleted(Category $category): void
    {
        $this->forgetCache($category);
    }

    private function forgetCache(Category $category): void
    {
        $context = app(StoreContext::class);

        Cache::forget($context->cacheKey('nav_categories', $category->store_id));
    }
}
