<?php

namespace App\Models;

use App\Traits\BelongsToStore;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'store_id',
    'user_id',
    'subscription_plan_id',
    'status',
    'starts_at',
    'ends_at',
    'price_paid',
    'payment_method',
    'auto_renew',
    'cancelled_at',
])]
class Subscription extends Model
{
    use BelongsToStore;

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'price_paid' => 'decimal:2',
            'auto_renew' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active'
            && ($this->ends_at === null || $this->ends_at->isFuture());
    }

    /**
     * Whether the subscription still grants perks. Cancelled subscriptions keep
     * their remaining benefits until the paid period ends.
     */
    public function providesBenefits(): bool
    {
        if ($this->status === 'expired' || $this->status === 'refunded') {
            return false;
        }

        return $this->ends_at === null || $this->ends_at->isFuture();
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled' || $this->cancelled_at !== null;
    }
}
