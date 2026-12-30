<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
}
