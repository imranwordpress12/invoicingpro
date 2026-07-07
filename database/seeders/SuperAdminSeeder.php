<?php

namespace Database\Seeders;

use App\Models\SuperAdmin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        SuperAdmin::updateOrCreate(
            ['email' => 'superadmin@system.com'],
            [
                'name'     => 'Super Administrator',
                'email'    => 'superadmin@system.com',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $this->command->info('Super Admin seeded: superadmin@system.com / password');
    }
}
