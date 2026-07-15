<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SuperAdminSeeder::class,
            SubscriptionPlanSeeder::class,
            RolePermissionSeeder::class,
            CompanySeeder::class,
            SettingsSeeder::class,
            SaleTypeSeeder::class,
            HsCodeSeeder::class,
        ]);
    }
}
