<?php

namespace App\Models;

use App\Enums\DeliverySlotPeriod;
use App\Traits\BelongsToStore;
use App\Traits\HasActiveScope;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'store_id',
    'delivery_zone_id',
    'slot_date',
    'period',
    'label',
    'starts_at',
    'ends_at',
    'capacity',
    'reserved_count',
    'fee_override',
    'is_active',
])]
class DeliverySlot extends Model
{
    use BelongsToStore, HasActiveScope;

    protected function casts(): array
    {
        return [
            'slot_date' => 'date',
            'period' => DeliverySlotPeriod::class,
            'capacity' => 'integer',
            'reserved_count' => 'integer',
            'fee_override' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function deliveryZone(): BelongsTo
    {
        return $this->belongsTo(DeliveryZone::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereDate('slot_date', '>=', today())
            ->whereColumn('reserved_count', '<', 'capacity');
    }

    public function hasCapacity(): bool
    {
        return $this->is_active && $this->reserved_count < $this->capacity;
    }

    protected function remainingSpots(): Attribute
    {
        return Attribute::get(fn () => max(0, $this->capacity - $this->reserved_count));
    }

    protected function timeWindow(): Attribute
    {
        return Attribute::get(fn () => substr((string) $this->starts_at, 0, 5).' – '.substr((string) $this->ends_at, 0, 5));
    }

    public function displayLabel(): string
    {
        $label = (string) $this->label;
        $isSeededLabel = collect(config('quickman.delivery.dawn_slot_windows', []))
            ->pluck('label')
            ->contains($label);

        if ($this->period && ($label === '' || $isSeededLabel)) {
            return $this->period->label();
        }

        return $label;
    }
}
