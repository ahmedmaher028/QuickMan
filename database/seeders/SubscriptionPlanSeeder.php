<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'QuickPass Monthly',
                'slug' => 'quickpass-monthly',
                'billing_cycle' => 'monthly',
                'price' => 149.00,
                'duration_days' => 30,
                'discount_percent' => 5.00,
                'free_delivery' => true,
                'perks' => [
                    'Free delivery on every order',
                    '5% off all orders',
                    'Priority rider dispatch',
                ],
                'is_active' => true,
                'is_popular' => false,
                'sort_order' => 1,
            ],
            [
                'name' => 'QuickPass Plus Monthly',
                'slug' => 'quickpass-plus-monthly',
                'billing_cycle' => 'monthly',
                'price' => 249.00,
                'duration_days' => 30,
                'discount_percent' => 10.00,
                'free_delivery' => true,
                'perks' => [
                    'Free delivery on every order',
                    '10% off all orders',
                    'Priority rider dispatch',
                    'Exclusive member-only offers',
                ],
                'is_active' => true,
                'is_popular' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'QuickPass Yearly',
                'slug' => 'quickpass-yearly',
                'billing_cycle' => 'yearly',
                'price' => 1490.00,
                'duration_days' => 365,
                'discount_percent' => 10.00,
                'free_delivery' => true,
                'perks' => [
                    'Free delivery for a full year',
                    '10% off all orders',
                    'Two months free vs monthly billing',
                    'Priority rider dispatch',
                ],
                'is_active' => true,
                'is_popular' => false,
                'sort_order' => 3,
            ],
            [
                'name' => 'QuickPass Plus Yearly',
                'slug' => 'quickpass-plus-yearly',
                'billing_cycle' => 'yearly',
                'price' => 2490.00,
                'duration_days' => 365,
                'discount_percent' => 15.00,
                'free_delivery' => true,
                'perks' => [
                    'Free delivery for a full year',
                    '15% off all orders',
                    'Priority rider dispatch',
                    'Exclusive member-only offers',
                    'Best value for weekly shoppers',
                ],
                'is_active' => true,
                'is_popular' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::query()->updateOrCreate(
                ['slug' => $plan['slug']],
                $plan
            );
        }
    }
}
