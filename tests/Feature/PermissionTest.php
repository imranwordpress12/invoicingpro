<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Role;
use App\Models\SubscriptionPlan;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_company_with_owner_role_has_all_permissions(): void
    {
        $company = Company::create([
            'subscription_plan_id' => SubscriptionPlan::first()->id,
            'name' => 'RBAC Co',
            'slug' => 'rbac-co',
            'email' => 'rbac@test.com',
            'password' => 'password',
            'status' => 'active',
            'billing_cycle' => 'monthly',
        ]);

        $ownerRole = Role::where('slug', 'owner')->first();
        $company->roles()->attach($ownerRole);

        $this->assertTrue($company->hasPermission('invoices.view'));
        $this->assertTrue($company->hasRole('owner'));
    }
}
