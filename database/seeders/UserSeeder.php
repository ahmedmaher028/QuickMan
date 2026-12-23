<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Role;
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
            ['name' => 'Karim Youssef', 'email' => 'rider1@quickman.eg', 'role' => UserRole::Rider, 'phone' => '01112220101', 'wallet' => 85.00, 'quickpass' => false],
            ['name' => 'Mostafa Adel', 'email' => 'rider2@quickman.eg', 'role' => UserRole::Rider, 'phone' => '01112220102', 'wallet' => 60.00, 'quickpass' => false],
            ['name' => 'Omar Farouk', 'email' => 'rider3@quickman.eg', 'role' => UserRole::Rider, 'phone' => '01112220103', 'wallet' => 110.00, 'quickpass' => false],
            ['name' => 'Tarek Nabil', 'email' => 'rider4@quickman.eg', 'role' => UserRole::Rider, 'phone' => '01112220104', 'wallet' => 45.00, 'quickpass' => false],
        ];

        foreach ($staff as $item) {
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
                    'last_login_at' => now()->subHours(rand(1, 24)),
                ]
            );

            $roleModel = Role::query()->where('slug', $item['role']->value)->first();
            if ($roleModel) {
                $user->roles()->syncWithoutDetaching([$roleModel->id]);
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
