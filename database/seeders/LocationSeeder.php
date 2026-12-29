<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Governorate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $governorates = [
            'Cairo' => ['code' => 'CAI', 'cities' => ['Maadi', 'Zamalek', 'New Cairo', 'Heliopolis', 'Nasr City', 'Shubra', 'Ain Shams', 'Al Marg', 'El Mokattam', 'Downtown Cairo']],
            'Alexandria' => ['code' => 'ALX', 'cities' => ['Smouha', 'Sidi Gaber', 'Sporting', 'Stanley', 'Corniche', 'El Montaza', 'Borg El Arab']],
            'Giza' => ['code' => 'GIZ', 'cities' => ['Dokki & Mohandessin', 'Sheikh Zayed', '6th of October', 'Haram', 'Faisal', 'Agouza']],
            'Menofia' => ['code' => 'MNF', 'cities' => ['Shibin El Kom', 'Menouf', 'Ashmoun', 'Quesna', 'Tala', 'Bagour', 'Sadat City']],
        ];

        foreach ($governorates as $name => $data) {
            $governorate = Governorate::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'code' => $data['code'],
                    'is_active' => true,
                ]
            );

            foreach ($data['cities'] as $cityName) {
                City::query()->updateOrCreate(
                    [
                        'governorate_id' => $governorate->id,
                        'slug' => Str::slug($cityName),
                    ],
                    [
                        'name' => $cityName,
                        'is_active' => true,
                    ]
                );
            }
        }

        // Remove governorates outside our initial four-governorate coverage.
        $keepSlugs = collect(array_keys($governorates))->map(fn (string $name) => Str::slug($name))->all();
        Governorate::query()->whereNotIn('slug', $keepSlugs)->delete();
    }
}
