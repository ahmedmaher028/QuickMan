<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            StoreSeeder::class,
            RolePermissionSeeder::class,
            LocationSeeder::class,
            SubscriptionPlanSeeder::class,
            UserSeeder::class,
            DeliveryZoneSeeder::class,
            CatalogSeeder::class,
            MarketingSeeder::class,
            CommerceSeeder::class,
            BulkDemoSeeder::class,
        ]);
    }
}
