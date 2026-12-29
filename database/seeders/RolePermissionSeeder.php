<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Catalog
            ['name' => 'View Catalog', 'slug' => 'catalog.view', 'group' => 'catalog'],
            ['name' => 'Manage Products', 'slug' => 'products.manage', 'group' => 'catalog'],
            ['name' => 'Adjust Inventory', 'slug' => 'inventory.adjust', 'group' => 'catalog'],
            ['name' => 'Manage Categories & Brands', 'slug' => 'categories.manage', 'group' => 'catalog'],
            ['name' => 'Manage Bundles', 'slug' => 'bundles.manage', 'group' => 'catalog'],
            // Operations
            ['name' => 'View Orders', 'slug' => 'orders.view', 'group' => 'operations'],
            ['name' => 'Manage Orders', 'slug' => 'orders.manage', 'group' => 'operations'],
            ['name' => 'Assign Riders', 'slug' => 'riders.assign', 'group' => 'operations'],
            ['name' => 'Manage Zones & Slots', 'slug' => 'zones.manage', 'group' => 'operations'],
            // Growth
            ['name' => 'Manage Coupons', 'slug' => 'coupons.manage', 'group' => 'marketing'],
            ['name' => 'Manage Banners', 'slug' => 'banners.manage', 'group' => 'marketing'],
            ['name' => 'Moderate Reviews', 'slug' => 'reviews.moderate', 'group' => 'marketing'],
            // Customers & Support
            ['name' => 'Manage Customers', 'slug' => 'customers.manage', 'group' => 'customers'],
            ['name' => 'Adjust Customer Wallet', 'slug' => 'wallet.adjust', 'group' => 'customers'],
            ['name' => 'Handle Support Tickets', 'slug' => 'tickets.manage', 'group' => 'customers'],
            // System
            ['name' => 'View Analytics', 'slug' => 'analytics.view', 'group' => 'system'],
            ['name' => 'View Audit Logs', 'slug' => 'audit.view', 'group' => 'system'],
            ['name' => 'Manage Settings', 'slug' => 'settings.manage', 'group' => 'system'],
            ['name' => 'Manage Staff & RBAC', 'slug' => 'staff.manage', 'group' => 'system'],
        ];

        $permissionModels = collect($permissions)->mapWithKeys(function (array $item) {
            $model = Permission::query()->firstOrCreate(['slug' => $item['slug']], $item);

            return [$item['slug'] => $model->id];
        });

        $roleMatrix = [
            'super_admin' => ['name' => 'Super Admin', 'desc' => 'Full unrestricted QuickMan control.', 'perms' => $permissionModels->keys()->all()],
            'admin' => ['name' => 'Admin', 'desc' => 'Storefront, catalog, orders, and marketing administration.', 'perms' => $permissionModels->keys()->reject(fn ($k) => $k === 'staff.manage')->all()],
            'operations_manager' => ['name' => 'Operations Manager', 'desc' => 'Dark-store hubs, slots, inventory, orders, and rider dispatch.', 'perms' => ['catalog.view', 'inventory.adjust', 'orders.view', 'orders.manage', 'riders.assign', 'zones.manage', 'analytics.view']],
            'support_agent' => ['name' => 'Support Agent', 'desc' => 'Customer care, tickets, review moderation, and order lookups.', 'perms' => ['orders.view', 'customers.manage', 'tickets.manage', 'reviews.moderate']],
            'rider' => ['name' => 'QuickMan Rider', 'desc' => 'Assigned deliveries and dispatch updates.', 'perms' => ['orders.view']],
            'store_owner' => ['name' => 'Store Owner', 'desc' => 'Marketplace partner managing their own store catalog, orders, and profile.', 'perms' => ['catalog.view', 'products.manage', 'categories.manage', 'orders.view', 'orders.manage']],
        ];

        foreach ($roleMatrix as $slug => $meta) {
            $role = Role::query()->firstOrCreate(
                ['slug' => $slug],
                ['name' => $meta['name'], 'description' => $meta['desc'], 'is_system' => true]
            );

            $ids = collect($meta['perms'])->map(fn ($p) => $permissionModels[$p])->all();
            $role->permissions()->sync($ids);
        }
    }
}
