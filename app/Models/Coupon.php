<?php

namespace App\Models;

use App\Enums\CouponType;
use App\Traits\BelongsToStore;
use App\Traits\HasActiveScope;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Lang;

#[Fillable([
    'store_id',
    'code',
    'title',
    'description',
    'type',
    'value',
    'min_order_amount',
    'max_discount_amount',
    'usage_limit',
    'usage_limit_per_user',
    'times_used',
    'starts_at',
    'expires_at',
    'is_active',
])]
class Coupon extends Model
{
    use BelongsToStore, HasActiveScope, LogsActivity;

    protected function casts(): array
    {
        return [
            'type' => CouponType::class,
            'value' => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'max_discount_amount' => 'decimal:2',
            'usage_limit' => 'integer',
            'usage_limit_per_user' => 'integer',
            'times_used' => 'integer',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeValid(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()))
            ->where(fn (Builder $q) => $q->whereNull('usage_limit')->orWhereColumn('times_used', '<', 'usage_limit'));
    }

    public function isCurrentlyValid(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->starts_at && $this->starts_at->isFuture()) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        if ($this->usage_limit !== null && $this->times_used >= $this->usage_limit) {
            return false;
        }

        return true;
    }

    public function calculateDiscount(float $subtotal, float $deliveryFee): float
    {
        return match ($this->type) {
            CouponType::FreeDelivery => $deliveryFee,
            CouponType::Fixed => min($subtotal, (float) $this->value),
            CouponType::Percentage => (function () use ($subtotal): float {
                $discount = round($subtotal * ((float) $this->value / 100), 2);

                if ($this->max_discount_amount !== null) {
                    $discount = min($discount, (float) $this->max_discount_amount);
                }

                return min($subtotal, $discount);
            })(),
        };
    }

    public function displayTitle(): string
    {
        return (string) $this->translateCopy('title');
    }

    public function displayDescription(): ?string
    {
        return $this->translateCopy('description');
    }

    private function translateCopy(string $field): ?string
    {
        $value = $this->getAttribute($field);

        if (! is_string($value) || $value === '' || app()->getLocale() === 'en') {
            return $value;
        }

        $code = (string) $this->getAttribute('code');

        foreach (['items', 'legacy'] as $section) {
            $english = Lang::get('coupons.'.$section, [], 'en');
            $entry = is_array($english) ? ($english[$code] ?? null) : null;

            if (! is_array($entry) || ($entry[$field] ?? null) !== $value) {
                continue;
            }

            $localized = Lang::get('coupons.'.$section);

            if (is_array($localized) && isset($localized[$code][$field])) {
                return (string) $localized[$code][$field];
            }
        }

        return $value;
    }
}
