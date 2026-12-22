<?php

namespace App\Observers;

use App\Models\Product;
use App\Models\Review;
use App\Models\Scopes\StoreScope;
use App\Support\StoreContext;
use Illuminate\Support\Facades\Cache;

class ReviewObserver
{
    public function saved(Review $review): void
    {
        $this->syncProductRating($review->product_id);
    }

    public function deleted(Review $review): void
    {
        $this->syncProductRating($review->product_id);
    }

    private function syncProductRating(int $productId): void
    {
        $product = Product::query()->withoutGlobalScope(StoreScope::class)->find($productId);
        if (! $product) {
            return;
        }

        $stats = Review::query()
            ->withoutGlobalScope(StoreScope::class)
            ->where('store_id', $product->store_id)
            ->where('product_id', $productId)
            ->where('is_approved', true)
            ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as count')
            ->first();

        $product->updateQuietly([
            'rating_avg' => round((float) ($stats->avg_rating ?? 0), 2),
            'reviews_count' => (int) ($stats->count ?? 0),
        ]);

        Cache::forget(app(StoreContext::class)->cacheKey('admin.dashboard_stats', $product->store_id));
    }
}
