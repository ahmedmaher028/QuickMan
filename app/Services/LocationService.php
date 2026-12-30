<?php

namespace App\Services;

use App\Models\DeliveryZone;
use App\Models\Governorate;

class LocationService
{
    /**
     * Build the governorate > city > zone tree used by storefront selects.
     *
     * @return list<array<string, mixed>>
     */
    public function tree(): array
    {
        $governorates = Governorate::query()
            ->where('is_active', true)
            ->with(['cities' => fn ($query) => $query->where('is_active', true)->orderBy('name')])
            ->orderBy('name')
            ->get();

        $zones = DeliveryZone::query()
            ->active()
            ->orderBy('city')
            ->orderBy('name')
            ->get();

        $zonesByCityId = $zones->whereNotNull('city_id')->groupBy('city_id');
        $zonesByCityName = $zones->groupBy(fn (DeliveryZone $zone) => mb_strtolower((string) $zone->city));

        return $governorates->map(function (Governorate $governorate) use ($zonesByCityId, $zonesByCityName): array {
            $cities = $governorate->cities->map(function ($city) use ($zonesByCityId, $zonesByCityName): array {
                $cityZones = $zonesByCityId->get($city->id, collect());

                if ($cityZones->isEmpty()) {
                    $cityZones = $zonesByCityName->get(mb_strtolower($city->name), collect());
                }

                return [
                    'id' => $city->id,
                    'name' => $city->displayName(),
                    'slug' => $city->slug,
                    'zones' => $cityZones->map(fn (DeliveryZone $zone): array => [
                        'id' => $zone->id,
                        'name' => $zone->displayName(),
                        'hub' => $zone->displayHubName(),
                        'fee' => (float) $zone->delivery_fee,
                        'eta' => $zone->eta_label,
                        'free_over' => (float) $zone->free_delivery_threshold,
                    ])->values()->all(),
                ];
            })->values()->all();

            return [
                'id' => $governorate->id,
                'name' => $governorate->displayName(),
                'slug' => $governorate->slug,
                'cities' => $cities,
            ];
        })->values()->all();
    }

    public function totalZones(): int
    {
        return DeliveryZone::query()->active()->count();
    }
}
