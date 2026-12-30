<?php

namespace App\Models;

use App\Traits\BelongsToStore;
use App\Traits\HasActiveScope;
use App\Traits\HasSlug;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Lang;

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
    'sort_order',
    'starts_at',
    'ends_at',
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
            'sort_order' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)->withPivot('quantity');
    }

    public function scopeLive(Builder $query): Builder
    {
        return $query->where('bundles.is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('bundles.starts_at')->orWhere('bundles.starts_at', '<=', now()))
            ->where(fn (Builder $q) => $q->whereNull('bundles.ends_at')->orWhere('bundles.ends_at', '>=', now()));
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('bundles.sort_order')->orderBy('bundles.name');
    }

    public function isLive(): bool
    {
        return $this->is_active
            && (! $this->starts_at || $this->starts_at->lte(now()))
            && (! $this->ends_at || $this->ends_at->gte(now()));
    }

    public function scheduleStatus(): string
    {
        if (! $this->is_active) {
            return 'hidden';
        }

        if ($this->starts_at && $this->starts_at->isFuture()) {
            return 'scheduled';
        }

        if ($this->ends_at && $this->ends_at->isPast()) {
            return 'expired';
        }

        return 'live';
    }

    public function scheduleLabel(): string
    {
        return match ($this->scheduleStatus()) {
            'live' => __('models.schedule.live'),
            'scheduled' => __('models.schedule.scheduled'),
            'expired' => __('models.schedule.expired'),
            default => __('models.schedule.hidden'),
        };
    }

    public function scheduleBadgeClass(): string
    {
        return match ($this->scheduleStatus()) {
            'live' => 'teal',
            'scheduled' => 'amber',
            'expired' => 'rose',
            default => 'slate',
        };
    }

    public function totalUnits(): int
    {
        return (int) $this->products->sum(fn (Product $product) => max(1, (int) ($product->pivot->quantity ?? 1)));
    }

    public function displayTagline(): ?string
    {
        return $this->translateSeededCopy('tagline');
    }

    public function displayDescription(): ?string
    {
        return $this->translateSeededCopy('description');
    }

    private function translateSeededCopy(string $field): ?string
    {
        $value = $this->getAttribute($field);

        if (! is_string($value) || $value === '' || app()->getLocale() === 'en') {
            return $value;
        }

        $slug = (string) $this->slug;

        foreach (['items', 'legacy'] as $section) {
            $english = Lang::get('bundles.'.$section, [], 'en');
            $entry = is_array($english) ? ($english[$slug] ?? null) : null;

            if (! is_array($entry) || ($entry[$field] ?? null) !== $value) {
                continue;
            }

            $localized = Lang::get('bundles.'.$section);

            if (is_array($localized) && isset($localized[$slug][$field])) {
                return (string) $localized[$slug][$field];
            }
        }

        return $value;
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
