<?php

namespace App\Observers;

use App\Models\Product;
use App\Models\Review;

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
        $product = Product::query()->find($productId);
        if (! $product) {
            return;
        }

        $stats = Review::query()
            ->where('product_id', $productId)
            ->where('is_approved', true)
            ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as count')
            ->first();

        $product->updateQuietly([
            'rating_avg' => round((float) ($stats->avg_rating ?? 0), 2),
            'reviews_count' => (int) ($stats->count ?? 0),
        ]);
    }
}
