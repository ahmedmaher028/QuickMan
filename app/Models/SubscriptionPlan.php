<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Lang;

#[Fillable([
    'name',
    'slug',
    'billing_cycle',
    'price',
    'duration_days',
    'discount_percent',
    'free_delivery',
    'perks',
    'is_active',
    'is_popular',
    'sort_order',
])]
class SubscriptionPlan extends Model
{
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'discount_percent' => 'decimal:2',
            'duration_days' => 'integer',
            'free_delivery' => 'boolean',
            'perks' => 'array',
            'is_active' => 'boolean',
            'is_popular' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function cycleLabel(): string
    {
        return $this->billing_cycle === 'yearly' ? __('models.subscription_plan.cycle.yearly') : __('models.subscription_plan.cycle.monthly');
    }

    public function monthlyEquivalent(): float
    {
        $months = max(1, (int) round($this->duration_days / 30));

        return round((float) $this->price / $months, 2);
    }

    public function displayName(): string
    {
        return (string) translate_seeded_value('plans.'.$this->slug.'.name', $this->name);
    }

    /**
     * @return list<string>
     */
    public function displayPerks(): array
    {
        $perks = is_array($this->perks) ? array_values($this->perks) : [];

        if ($perks === [] || ! $this->slug) {
            return $perks;
        }

        $english = Lang::get('plans.'.$this->slug.'.perks', [], 'en');
        $localized = Lang::get('plans.'.$this->slug.'.perks');

        if (! is_array($english) || ! is_array($localized)) {
            return $perks;
        }

        return array_map(function ($perk) use ($english, $localized) {
            $index = array_search($perk, $english, true);

            return ($index !== false && isset($localized[$index])) ? (string) $localized[$index] : $perk;
        }, $perks);
    }
}
