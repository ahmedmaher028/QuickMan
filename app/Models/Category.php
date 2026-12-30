<?php

namespace App\Models;

use App\Traits\BelongsToStore;
use App\Traits\HasActiveScope;
use App\Traits\HasSlug;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Lang;

#[Fillable([
    'store_id',
    'parent_id',
    'name',
    'slug',
    'description',
    'icon',
    'image_path',
    'color_hex',
    'sort_order',
    'is_featured',
    'is_active',
])]
class Category extends Model
{
    use BelongsToStore, HasActiveScope, HasFactory, HasSlug, LogsActivity, SoftDeletes;

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeRoot(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true)->orderBy('sort_order');
    }

    public function displayName(): string
    {
        return (string) translate_seeded_value('categories.names.'.$this->slug, $this->name);
    }

    public static function translateName(?string $value): ?string
    {
        if ($value === null || $value === '' || app()->getLocale() === 'en') {
            return $value;
        }

        $english = Lang::get('categories.names', [], 'en');

        if (! is_array($english)) {
            return $value;
        }

        $slug = array_search($value, $english, true);

        if ($slug === false) {
            return $value;
        }

        $localized = Lang::get('categories.names.'.$slug);

        return is_string($localized) && $localized !== '' ? $localized : $value;
    }

    public function displayDescription(): ?string
    {
        return translate_seeded_value('categories.descriptions.'.$this->slug, $this->description);
    }
}
