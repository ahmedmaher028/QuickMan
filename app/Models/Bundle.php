<?php

namespace App\Models;

use App\Traits\BelongsToStore;
use App\Traits\HasActiveScope;
use App\Traits\HasSlug;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'store_id',
    'name',
    'slug',
    'tagline',
    'description',
    'price',
    'compare_at_price',
    'image_path',
    'accent_color',
    'servings',
    'is_featured',
    'is_active',
])]
class Bundle extends Model
{
    use BelongsToStore, HasActiveScope, HasSlug, LogsActivity;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'servings' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)->withPivot('quantity');
    }

    protected function discountPercentage(): Attribute
    {
        return Attribute::get(fn () => discount_percent((float) $this->price, $this->compare_at_price ? (float) $this->compare_at_price : null));
    }

    protected function savingsAmount(): Attribute
    {
        return Attribute::get(fn () => $this->compare_at_price ? max(0, round((float) $this->compare_at_price - (float) $this->price, 2)) : 0);
    }
}
