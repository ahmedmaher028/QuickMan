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
