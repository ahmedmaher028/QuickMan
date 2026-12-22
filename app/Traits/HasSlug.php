<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::creating(function (Model $model): void {
            $source = $model->slugSourceAttribute();
            $slugField = $model->slugAttribute();

            if (blank($model->getAttribute($slugField)) && filled($model->getAttribute($source))) {
                $model->setAttribute($slugField, static::generateUniqueSlug($model, (string) $model->getAttribute($source)));
            }
        });
    }

    public function slugSourceAttribute(): string
    {
        return 'name';
    }

    public function slugAttribute(): string
    {
        return 'slug';
    }

    protected static function generateUniqueSlug(Model $model, string $value): string
    {
        $base = Str::slug($value) ?: 'item';
        $slug = $base;
        $counter = 1;
        $field = $model->slugAttribute();

        $query = static::query();

        if (in_array(BelongsToStore::class, class_uses_recursive($model), true)) {
            $query->withoutGlobalScope(\App\Models\Scopes\StoreScope::class)
                ->where('store_id', $model->getAttribute('store_id') ?? app(\App\Support\StoreContext::class)->id());
        }

        while ($query->where($field, $slug)->when($model->exists, fn ($q) => $q->whereKeyNot($model->getKey()))->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return $this->slugAttribute();
    }
}
