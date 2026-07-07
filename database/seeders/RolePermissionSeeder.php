<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Define modules and their permissions
        $modules = [
            'dashboard'     => ['view'],
            'invoices'      => ['view', 'create', 'edit', 'delete', 'download'],
            'payments'      => ['view', 'create', 'edit', 'delete', 'export'],
            'customers'     => ['view', 'create', 'edit', 'delete'],
            'products'      => ['view', 'create', 'edit', 'delete'],
            'purchases'     => ['view', 'create', 'edit', 'delete'],
            'sales'         => ['view', 'create', 'edit', 'delete'],
            'reports'       => ['view', 'export'],
            'settings'      => ['view', 'edit'],
            'users'         => ['view', 'create', 'edit', 'delete'],
            'roles'         => ['view', 'create', 'edit', 'delete'],
            'api'           => ['access'],
            'subscription'  => ['view', 'upgrade'],
            'billing'       => ['view'],
            'notifications' => ['view', 'manage'],
        ];

        // Create permissions
        $permissionIds = [];
        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $slug = "{$module}.{$action}";
                $permission = Permission::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name'   => ucfirst($action) . ' ' . ucfirst($module),
                        'slug'   => $slug,
                        'module' => $module,
                        'guard'  => 'company',
                    ]
                );
                $permissionIds[$slug] = $permission->id;
            }
        }

        // Define roles
        $roles = [
            [
                'name'      => 'Owner',
                'slug'      => 'owner',
                'guard'     => 'company',
                'is_system' => true,
                'perms'     => array_keys($permissionIds), // All permissions
            ],
            [
                'name'      => 'Manager',
                'slug'      => 'manager',
                'guard'     => 'company',
                'is_system' => false,
                'perms'     => [
                    'dashboard.view', 'invoices.view', 'invoices.create', 'invoices.edit',
                    'invoices.download', 'payments.view', 'payments.create', 'customers.view',
                    'customers.create', 'customers.edit', 'products.view', 'products.create',
                    'products.edit', 'sales.view', 'sales.create', 'reports.view', 'reports.export',
                    'notifications.view',
                ],
            ],
            [
                'name'      => 'Accountant',
                'slug'      => 'accountant',
                'guard'     => 'company',
                'is_system' => false,
                'perms'     => [
                    'dashboard.view', 'invoices.view', 'invoices.download', 'payments.view',
                    'payments.export', 'reports.view', 'reports.export', 'billing.view',
                    'subscription.view', 'notifications.view',
                ],
            ],
            [
                'name'      => 'Staff',
                'slug'      => 'staff',
                'guard'     => 'company',
                'is_system' => false,
                'perms'     => [
                    'dashboard.view', 'invoices.view', 'customers.view', 'products.view',
                    'sales.view', 'notifications.view',
                ],
            ],
        ];

        foreach ($roles as $roleData) {
            $perms = $roleData['perms'];
            unset($roleData['perms']);

            $role = Role::updateOrCreate(['slug' => $roleData['slug']], $roleData);

            // Sync permissions
            $ids = collect($perms)->map(fn ($slug) => $permissionIds[$slug] ?? null)->filter()->values()->toArray();
            $role->permissions()->sync($ids);
        }

        $this->command->info('Roles and permissions seeded: Owner, Manager, Accountant, Staff');
    }
}
