<?php

namespace Database\Seeders;

use App\Models\Store;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        Store::query()->updateOrCreate(
            ['slug' => 'quickman'],
            [
                'name' => 'QuickMan',
                'type' => 'store',
                'status' => 'approved',
                'approved_at' => now(),
                'domain' => null,
                'tagline' => 'Fresh groceries and everyday essentials from your neighborhood.',
                'description' => 'Neighborhood grocery delivery with local hubs across Cairo and Alexandria.',
                'email' => 'hello@quickman.eg',
                'phone' => '+20 100 555 0199',
                'address' => 'Maadi, Cairo',
                'city' => 'Cairo',
                'currency' => 'EGP',
                'timezone' => 'Africa/Cairo',
                'primary_color' => '#1F6F50',
                'delivery_areas' => ['governorate' => 'Cairo', 'cities' => ['Maadi', 'Zamalek', 'New Cairo', 'Heliopolis', 'Nasr City']],
                'is_active' => true,
                'is_default' => true,
            ]
        );

        Store::query()->updateOrCreate(
            ['slug' => 'quickman-alexandria'],
            [
                'name' => 'QuickMan Alexandria',
                'type' => 'store',
                'status' => 'approved',
                'approved_at' => now(),
                'domain' => null,
                'tagline' => 'Fresh daily drops along the Corniche.',
                'description' => 'Alexandria storefront serving Smouha, Sidi Gaber and the Corniche.',
                'email' => 'alex@quickman.eg',
                'phone' => '+20 100 555 0177',
                'address' => 'Smouha, Alexandria',
                'city' => 'Alexandria',
                'currency' => 'EGP',
                'timezone' => 'Africa/Cairo',
                'primary_color' => '#0F766E',
                'delivery_areas' => ['governorate' => 'Alexandria', 'cities' => ['Smouha', 'Sidi Gaber', 'Sporting', 'Stanley']],
                'is_active' => true,
                'is_default' => false,
            ]
        );
    }
}
