<?php

namespace App\Models;

use App\Traits\BelongsToStore;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'store_id',
    'user_id',
    'delivery_zone_id',
    'label',
    'street',
    'building',
    'floor',
    'apartment',
    'landmark',
    'phone',
    'is_default',
])]
class Address extends Model
{
    use BelongsToStore, SoftDeletes;

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deliveryZone(): BelongsTo
    {
        return $this->belongsTo(DeliveryZone::class);
    }

    protected function formattedAddress(): Attribute
    {
        return Attribute::get(function (): string {
            $parts = [
                $this->street,
                __('models.address.building', ['value' => $this->building]),
                $this->floor ? __('models.address.floor', ['value' => $this->floor]) : null,
                $this->apartment ? __('models.address.apartment', ['value' => $this->apartment]) : null,
                $this->deliveryZone?->displayName(),
            ];

            return implode(', ', array_filter($parts));
        });
    }

    public function displayLabel(): ?string
    {
        $label = $this->label;

        if ($label === null || $label === '') {
            return $label;
        }

        return translate_exact_map([
            'Home' => __('models.address.label.home'),
            'Work' => __('models.address.label.work'),
        ], (string) $label);
    }

    public function displayLandmark(): ?string
    {
        $landmark = $this->landmark;

        if (! is_string($landmark) || $landmark === '' || app()->getLocale() === 'en') {
            return $landmark;
        }

        if (! str_starts_with($landmark, 'Near ')) {
            return $landmark;
        }

        $place = substr($landmark, strlen('Near '));
        $translatedPlace = translate_location_name('hubs', $place);

        if ($translatedPlace === $place) {
            return $landmark;
        }

        return __('models.address.near_landmark', ['place' => $translatedPlace]);
    }

    public function toSnapshot(): array
    {
        return [
            'label' => $this->label,
            'zone_name' => $this->deliveryZone?->name,
            'city' => $this->deliveryZone?->city,
            'hub_name' => $this->deliveryZone?->hub_name,
            'street' => $this->street,
            'building' => $this->building,
            'floor' => $this->floor,
            'apartment' => $this->apartment,
            'landmark' => $this->landmark,
            'phone' => $this->phone,
            'formatted' => $this->formatted_address,
        ];
    }
}
