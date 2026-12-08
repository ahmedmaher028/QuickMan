<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class RecommendationService
{
    public function relatedTo(Product $product, int $limit = 4): Collection
    {
        return Product::query()
            ->with(['category', 'brand'])
            ->active()
            ->inStock()
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->orderByDesc('sales_count')
            ->limit($limit)
            ->get();
    }

    public function frequentlyBoughtTogether(Product $product, int $limit = 4): Collection
    {
        return Product::query()
            ->with(['category', 'brand'])
            ->active()
            ->inStock()
            ->where('id', '!=', $product->id)
            ->where('category_id', '!=', $product->category_id)
            ->orderByDesc('sales_count')
            ->limit($limit)
            ->get();
    }
}
