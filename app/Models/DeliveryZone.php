<?php

namespace App\Models;

use App\Traits\BelongsToStore;
use App\Traits\HasActiveScope;
use App\Traits\HasSlug;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'store_id',
    'governorate_id',
    'city_id',
    'name',
    'slug',
    'city',
    'hub_name',
    'hub_code',
    'delivery_fee',
    'min_order_amount',
    'free_delivery_threshold',
    'eta_minutes',
    'latitude',
    'longitude',
    'coverage_notes',
    'is_active',
])]
class DeliveryZone extends Model
{
    use BelongsToStore, HasActiveScope, HasFactory, HasSlug, LogsActivity;

    protected function casts(): array
    {
        return [
            'delivery_fee' => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'free_delivery_threshold' => 'decimal:2',
            'eta_minutes' => 'integer',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'is_active' => 'boolean',
        ];
    }

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function cityModel(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function riders(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'delivery_zone_rider', 'delivery_zone_id', 'user_id')->withTimestamps();
    }

    public function deliverySlots(): HasMany
    {
        return $this->hasMany(DeliverySlot::class);
    }

    public function availableSlots(): HasMany
    {
        return $this->deliverySlots()
            ->where('is_active', true)
            ->whereDate('slot_date', '>=', today())
            ->whereColumn('reserved_count', '<', 'capacity')
            ->orderBy('slot_date')
            ->orderBy('starts_at');
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    protected function etaLabel(): Attribute
    {
        return Attribute::get(fn () => delivery_eta_label((int) $this->eta_minutes));
    }

    public function displayName(): string
    {
        return (string) translate_seeded_value('locations.zones.'.$this->slug, $this->name);
    }

    public function displayCity(): string
    {
        $city = (string) $this->city;

        if ($city === '') {
            return '';
        }

        return (string) translate_seeded_value('locations.cities.'.Str::slug($city), $city);
    }

    public function displayHubName(): string
    {
        return (string) translate_seeded_value('locations.hubs.'.$this->hub_code, $this->hub_name);
    }
}
