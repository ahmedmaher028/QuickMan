<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\Store;
use App\Models\User;
use App\Services\StoreContext;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $storeId = app(StoreContext::class)->id();

        $staff = [
            ['name' => 'Ahmed Maher', 'email' => 'admin@quickman.eg', 'role' => UserRole::SuperAdmin, 'phone' => '01005550101', 'wallet' => 1250.00, 'quickpass' => true],
            ['name' => 'Salma El-Masry', 'email' => 'ops@quickman.eg', 'role' => UserRole::OperationsManager, 'phone' => '01005550102', 'wallet' => 420.00, 'quickpass' => true],
            ['name' => 'Nadia Hassan', 'email' => 'support@quickman.eg', 'role' => UserRole::SupportAgent, 'phone' => '01005550103', 'wallet' => 150.00, 'quickpass' => false],
            ['name' => 'Karim Youssef', 'email' => 'rider1@quickman.eg', 'role' => UserRole::Rider, 'phone' => '01112220101', 'wallet' => 85.00, 'quickpass' => false, 'vehicle_type' => 'motorcycle', 'vehicle_plate' => 'CAI-4821'],
            ['name' => 'Mostafa Adel', 'email' => 'rider2@quickman.eg', 'role' => UserRole::Rider, 'phone' => '01112220102', 'wallet' => 60.00, 'quickpass' => false, 'vehicle_type' => 'scooter', 'vehicle_plate' => 'CAI-7390'],
            ['name' => 'Omar Farouk', 'email' => 'rider3@quickman.eg', 'role' => UserRole::Rider, 'phone' => '01112220103', 'wallet' => 110.00, 'quickpass' => false, 'vehicle_type' => 'motorcycle', 'vehicle_plate' => 'CAI-1156'],
            ['name' => 'Tarek Nabil', 'email' => 'rider4@quickman.eg', 'role' => UserRole::Rider, 'phone' => '01112220104', 'wallet' => 45.00, 'quickpass' => false, 'vehicle_type' => 'bicycle', 'vehicle_plate' => 'CAI-2048'],
        ];

        foreach ($staff as $item) {
            $isRider = $item['role'] === UserRole::Rider;
            $user = User::query()->firstOrCreate(
                ['email' => $item['email']],
                [
                    'store_id' => $storeId,
                    'name' => $item['name'],
                    'password' => Hash::make('password'),
                    'role' => $item['role'],
                    'phone' => $item['phone'],
                    'wallet_balance' => $item['wallet'],
                    'loyalty_points' => $item['quickpass'] ? 2450 : 320,
                    'is_quickpass_member' => $item['quickpass'],
                    'quickpass_expires_at' => $item['quickpass'] ? now()->addMonths(6) : null,
                    'email_verified_at' => now(),
                    'is_active' => true,
                    'rider_status' => $isRider ? 'approved' : null,
                    'vehicle_type' => $item['vehicle_type'] ?? null,
                    'vehicle_plate' => $item['vehicle_plate'] ?? null,
                    'rider_approved_at' => $isRider ? now() : null,
                    'last_login_at' => now()->subHours(rand(1, 24)),
                ]
            );

            if ($isRider && $user->rider_status !== 'approved') {
                $user->update([
                    'rider_status' => 'approved',
                    'rider_approved_at' => $user->rider_approved_at ?? now(),
                    'vehicle_type' => $user->vehicle_type ?? ($item['vehicle_type'] ?? null),
                    'vehicle_plate' => $user->vehicle_plate ?? ($item['vehicle_plate'] ?? null),
                ]);
            }

            $roleModel = Role::query()->where('slug', $item['role']->value)->first();
            if ($roleModel) {
                $user->roles()->syncWithoutDetaching([$roleModel->id]);
            }
        }

        // A pending rider application so the admin review queue has demo content.
        $pendingRider = User::query()->firstOrCreate(
            ['email' => 'rider.pending@quickman.eg'],
            [
                'store_id' => $storeId,
                'name' => 'Hossam Ramadan',
                'password' => Hash::make('password'),
                'role' => UserRole::Rider,
                'phone' => '01112220999',
                'wallet_balance' => 0,
                'loyalty_points' => 0,
                'is_quickpass_member' => false,
                'email_verified_at' => now(),
                'is_active' => true,
                'rider_status' => 'pending',
                'vehicle_type' => 'motorcycle',
                'vehicle_plate' => 'CAI-9001',
                'rider_notes' => 'Preferred area: Maadi · Ready to start this week.',
            ]
        );
        if ($riderRole = Role::query()->where('slug', UserRole::Rider->value)->first()) {
            $pendingRider->roles()->syncWithoutDetaching([$riderRole->id]);
        }

        // Store owners for the two marketplace storefronts.
        $owners = [
            'quickman' => ['name' => 'Mona Abdelrahman', 'email' => 'store@quickman.eg', 'phone' => '01005550111'],
            'quickman-alexandria' => ['name' => 'Sherif El-Gohary', 'email' => 'alex.owner@quickman.eg', 'phone' => '01005550211'],
        ];

        $ownerRole = Role::query()->where('slug', UserRole::StoreOwner->value)->first();

        foreach ($owners as $storeSlug => $ownerData) {
            $store = Store::query()->where('slug', $storeSlug)->first();
            if (! $store) {
                continue;
            }

            $owner = User::query()->firstOrCreate(
                ['email' => $ownerData['email']],
                [
                    'store_id' => $store->id,
                    'name' => $ownerData['name'],
                    'password' => Hash::make('password'),
                    'role' => UserRole::StoreOwner,
                    'phone' => $ownerData['phone'],
                    'wallet_balance' => 0,
                    'loyalty_points' => 0,
                    'is_quickpass_member' => false,
                    'email_verified_at' => now(),
                    'is_active' => true,
                    'last_login_at' => now()->subHours(rand(1, 12)),
                ]
            );

            $store->update(['owner_id' => $owner->id]);

            if ($ownerRole) {
                $owner->roles()->syncWithoutDetaching([$ownerRole->id]);
            }
        }

        $customers = [
            ['name' => 'Mariam Sherif', 'email' => 'customer@quickman.eg', 'phone' => '01204440101', 'wallet' => 380.00, 'quickpass' => true, 'points' => 1480],
            ['name' => 'Youssef Kamal', 'email' => 'youssef@quickman.eg', 'phone' => '01204440102', 'wallet' => 145.50, 'quickpass' => true, 'points' => 920],
            ['name' => 'Farida Tamer', 'email' => 'farida@quickman.eg', 'phone' => '01204440103', 'wallet' => 50.00, 'quickpass' => false, 'points' => 310],
            ['name' => 'Hassan El-Sayed', 'email' => 'hassan@quickman.eg', 'phone' => '01204440104', 'wallet' => 620.00, 'quickpass' => true, 'points' => 3200],
            ['name' => 'Laila Mansour', 'email' => 'laila@quickman.eg', 'phone' => '01204440105', 'wallet' => 95.00, 'quickpass' => false, 'points' => 450],
            ['name' => 'Seif El-Din', 'email' => 'seif@quickman.eg', 'phone' => '01204440106', 'wallet' => 210.00, 'quickpass' => false, 'points' => 680],
            ['name' => 'Hana Ibrahim', 'email' => 'hana@quickman.eg', 'phone' => '01204440107', 'wallet' => 540.00, 'quickpass' => true, 'points' => 2190],
            ['name' => 'Ziad Fawzy', 'email' => 'ziad@quickman.eg', 'phone' => '01204440108', 'wallet' => 75.00, 'quickpass' => false, 'points' => 270],
            ['name' => 'Nourhan Ali', 'email' => 'nourhan@quickman.eg', 'phone' => '01204440109', 'wallet' => 180.00, 'quickpass' => false, 'points' => 590],
            ['name' => 'Ramy Gaber', 'email' => 'ramy@quickman.eg', 'phone' => '01204440110', 'wallet' => 0.00, 'quickpass' => false, 'points' => 120],
        ];

        foreach ($customers as $item) {
            User::query()->firstOrCreate(
                ['email' => $item['email']],
                [
                    'store_id' => $storeId,
                    'name' => $item['name'],
                    'password' => Hash::make('password'),
                    'role' => UserRole::Customer,
                    'phone' => $item['phone'],
                    'wallet_balance' => $item['wallet'],
                    'loyalty_points' => $item['points'],
                    'is_quickpass_member' => $item['quickpass'],
                    'quickpass_expires_at' => $item['quickpass'] ? now()->addMonths(rand(2, 10)) : null,
                    'email_verified_at' => now(),
                    'is_active' => true,
                    'last_login_at' => now()->subDays(rand(0, 7)),
                ]
            );
        }
    }
}
