<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\SubscriptionPlan;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    protected function createCompany(): Company
    {
        return Company::create([
            'subscription_plan_id' => SubscriptionPlan::first()->id,
            'name' => 'Test Co',
            'slug' => 'test-co',
            'email' => 'company@test.com',
            'password' => 'password',
            'status' => 'active',
            'billing_cycle' => 'monthly',
        ]);
    }

    public function test_company_can_login(): void
    {
        $this->createCompany();

        $this->post(route('company.login'), [
            'email' => 'company@test.com',
            'password' => 'password',
        ])->assertRedirect(route('company.dashboard'));

        $this->assertAuthenticated('company');
    }

    public function test_suspended_company_can_access_billing_routes(): void
    {
        $company = $this->createCompany();
        $company->update(['status' => 'suspended', 'suspended_at' => now()]);

        $this->actingAs($company, 'company')
            ->get(route('company.account.billing'))
            ->assertOk();
    }
}
