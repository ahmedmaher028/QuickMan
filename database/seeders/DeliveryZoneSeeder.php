<?php

namespace Database\Seeders;

use App\Enums\DeliverySlotPeriod;
use App\Enums\UserRole;
use App\Models\City;
use App\Models\DeliverySlot;
use App\Models\DeliveryZone;
use App\Models\Governorate;
use App\Models\User;
use App\Services\StoreContext;
use Illuminate\Database\Seeder;

class DeliveryZoneSeeder extends Seeder
{
    public function run(): void
    {
        $zones = [
            ['name' => 'Maadi', 'slug' => 'maadi', 'city' => 'Maadi', 'governorate' => 'Cairo', 'hub_name' => 'QuickHub Degla', 'hub_code' => 'QH-CAI-01', 'delivery_fee' => 20, 'min_order_amount' => 100, 'free_delivery_threshold' => 400, 'eta_minutes' => 20, 'latitude' => 29.9602, 'longitude' => 31.2569, 'coverage_notes' => 'Degla, Sarayat, Old Maadi, and Zahraa El-Maadi'],
            ['name' => 'Zamalek', 'slug' => 'zamalek', 'city' => 'Zamalek', 'governorate' => 'Cairo', 'hub_name' => 'QuickHub Gezira', 'hub_code' => 'QH-CAI-02', 'delivery_fee' => 22, 'min_order_amount' => 100, 'free_delivery_threshold' => 450, 'eta_minutes' => 22, 'latitude' => 30.0609, 'longitude' => 31.2197, 'coverage_notes' => 'Full island coverage 24/7'],
            ['name' => 'New Cairo', 'slug' => 'new-cairo', 'city' => 'New Cairo', 'governorate' => 'Cairo', 'hub_name' => 'QuickHub 5th Settlement', 'hub_code' => 'QH-CAI-03', 'delivery_fee' => 25, 'min_order_amount' => 120, 'free_delivery_threshold' => 450, 'eta_minutes' => 25, 'latitude' => 30.0074, 'longitude' => 31.4913, 'coverage_notes' => '90th St, Katameya, Rehab, and Madinaty'],
            ['name' => 'Heliopolis', 'slug' => 'heliopolis', 'city' => 'Heliopolis', 'governorate' => 'Cairo', 'hub_name' => 'QuickHub Korba', 'hub_code' => 'QH-CAI-04', 'delivery_fee' => 22, 'min_order_amount' => 100, 'free_delivery_threshold' => 450, 'eta_minutes' => 24, 'latitude' => 30.0910, 'longitude' => 31.3292, 'coverage_notes' => 'Korba, Merghany, Ard El-Golf, and Nasr City'],
            ['name' => 'Dokki & Mohandessin', 'slug' => 'dokki-mohandessin', 'city' => 'Dokki & Mohandessin', 'governorate' => 'Giza', 'hub_name' => 'QuickHub Nile West', 'hub_code' => 'QH-GIZ-01', 'delivery_fee' => 22, 'min_order_amount' => 100, 'free_delivery_threshold' => 450, 'eta_minutes' => 23, 'latitude' => 30.0394, 'longitude' => 31.2010, 'coverage_notes' => 'Dokki, Agouza, Mohandessin, and Gameat El-Dewal'],
            ['name' => 'Sheikh Zayed', 'slug' => 'sheikh-zayed', 'city' => 'Sheikh Zayed', 'governorate' => 'Giza', 'hub_name' => 'QuickHub Zayed Park', 'hub_code' => 'QH-GIZ-02', 'delivery_fee' => 28, 'min_order_amount' => 150, 'free_delivery_threshold' => 500, 'eta_minutes' => 30, 'latitude' => 30.0444, 'longitude' => 30.9830, 'coverage_notes' => 'Zayed Central, Beverly Hills, and Allegria'],
            ['name' => 'Smouha', 'slug' => 'smouha', 'city' => 'Smouha', 'governorate' => 'Alexandria', 'hub_name' => 'QuickHub Smouha', 'hub_code' => 'QH-ALX-01', 'delivery_fee' => 20, 'min_order_amount' => 100, 'free_delivery_threshold' => 400, 'eta_minutes' => 25, 'latitude' => 31.2156, 'longitude' => 29.9553, 'coverage_notes' => 'Smouha, Sidi Gaber, Sporting, and Stanley'],
            ['name' => 'Shibin El Kom', 'slug' => 'shibin-el-kom', 'city' => 'Shibin El Kom', 'governorate' => 'Menofia', 'hub_name' => 'QuickHub Menofia', 'hub_code' => 'QH-MNF-01', 'delivery_fee' => 18, 'min_order_amount' => 90, 'free_delivery_threshold' => 350, 'eta_minutes' => 22, 'latitude' => 30.5965, 'longitude' => 31.0109, 'coverage_notes' => 'Shibin El Kom, Menouf Road, and university district'],
        ];

        $windows = config('quickman.delivery.dawn_slot_windows');
        $createdZones = collect();

        foreach ($zones as $data) {
            $governorate = Governorate::query()->where('name', $data['governorate'])->first();
            $city = $governorate
                ? City::query()->where('governorate_id', $governorate->id)->where('name', $data['city'])->first()
                : null;

            $payload = collect($data)->except(['governorate'])->all();
            $payload['governorate_id'] = $governorate?->id;
            $payload['city_id'] = $city?->id;

            $zone = DeliveryZone::query()->updateOrCreate(
                ['hub_code' => $data['hub_code']],
                $payload
            );

            $createdZones->push($zone);

            for ($day = 1; $day <= 4; $day++) {
                $date = today()->addDays($day)->toDateString();

                foreach ($windows as $window) {
                    DeliverySlot::query()->firstOrCreate(
                        [
                            'delivery_zone_id' => $zone->id,
                            'slot_date' => $date,
                            'starts_at' => $window['starts_at'].':00',
                            'ends_at' => $window['ends_at'].':00',
                        ],
                        [
                            'period' => DeliverySlotPeriod::from($window['period']),
                            'label' => $window['label'],
                            'capacity' => 40,
                            'reserved_count' => rand(2, 22),
                            'is_active' => true,
                        ]
                    );
                }
            }
        }

        $storeId = app(StoreContext::class)->id();
        $riders = User::query()
            ->where('store_id', $storeId)
            ->where('role', UserRole::Rider->value)
            ->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('rider_status')->orWhere('rider_status', 'approved'))
            ->orderBy('id')
            ->get();

        if ($riders->isEmpty() || $createdZones->isEmpty()) {
            return;
        }

        foreach ($riders as $index => $rider) {
            $zoneIds = $createdZones
                ->filter(fn (DeliveryZone $zone, int $zoneIndex) => $zoneIndex % $riders->count() === $index)
                ->pluck('id')
                ->all();

            if (! empty($zoneIds)) {
                $rider->riderZones()->syncWithoutDetaching($zoneIds);
            }
        }
    }
}
