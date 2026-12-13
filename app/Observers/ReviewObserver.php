<?php

namespace App\Observers;

use App\Models\Review;

class ReviewObserver
{
    public function saved(Review $review): void
    {
        $this->syncProductRating($review);
    }

    public function deleted(Review $review): void
    {
        $this->syncProductRating($review);
    }

    private function syncProductRating(Review $review): void
    {
        $product = $review->product;
        if (! $product) {
            return;
        }

        $stats = $product->reviews()->where('is_approved', true)
            ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as count')
            ->first();

        $product->updateQuietly([
            'rating_avg' => round((float) ($stats->avg_rating ?? 0), 2),
            'reviews_count' => (int) ($stats->count ?? 0),
        ]);
    }
}
