<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'unit_label' => $this->unit_label,
            'price' => (float) $this->price,
            'compare_at_price' => $this->compare_at_price ? (float) $this->compare_at_price : null,
            'discount_percent' => $this->discount_percentage,
            'stock_quantity' => $this->stock_quantity,
            'in_stock' => $this->isInStock(),
            'badge' => $this->badge?->value,
            'rating_avg' => (float) $this->rating_avg,
            'reviews_count' => $this->reviews_count,
            'category' => $this->whenLoaded('category', fn () => ['name' => $this->category->name, 'slug' => $this->category->slug]),
            'brand' => $this->whenLoaded('brand', fn () => ['name' => $this->brand->name, 'slug' => $this->brand->slug]),
            'is_flash_deal' => $this->is_flash_deal,
        ];
    }
}
