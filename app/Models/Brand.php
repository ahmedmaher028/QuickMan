<?php

namespace App\Models;

use App\Traits\BelongsToStore;
use App\Traits\HasActiveScope;
use App\Traits\HasSlug;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Lang;

#[Fillable([
    'store_id',
    'name',
    'slug',
    'description',
    'logo_path',
    'origin_country',
    'is_local_artisan',
    'is_featured',
    'is_active',
])]
class Brand extends Model
{
    use BelongsToStore, HasActiveScope, HasSlug, LogsActivity;

    protected function casts(): array
    {
        return [
            'is_local_artisan' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeArtisan(Builder $query): Builder
    {
        return $query->where('is_local_artisan', true);
    }

    public function displayDescription(): ?string
    {
        return translate_seeded_value('brands.descriptions.'.$this->slug, $this->description);
    }

    public function displayOriginCountry(): ?string
    {
        $value = $this->origin_country;

        if ($value === null || $value === '') {
            return $value;
        }

        $localized = Lang::get('countries.items');

        return is_array($localized) ? translate_exact_map($localized, (string) $value) : $value;
    }
}
