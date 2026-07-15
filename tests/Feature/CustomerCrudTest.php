<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\SubscriptionPlan;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerCrudTest extends TestCase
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

    public function test_company_can_create_update_and_delete_customers_with_form_fields(): void
    {
        $company = $this->createCompany();

        $this->actingAs($company, 'company')
            ->post(route('company.customers.store'), [
                'business_name' => 'ABC Traders',
                'contact_person' => 'Ali Khan',
                'email' => 'ali@example.com',
                'phone' => '03001234567',
                'ntn_cnic' => '35202-1234567-1',
                'strn' => '123456789',
                'registration_type' => 'Registered',
                'province' => 'PUNJAB',
                'address' => '123 Main Street, Lahore',
                'status' => 'active',
            ])
            ->assertRedirect(route('company.customers.index'));

        $this->assertDatabaseHas('customers', [
            'company_id' => $company->id,
            'business_name' => 'ABC Traders',
            'ntn_cnic' => '35202-1234567-1',
            'registration_type' => 'Registered',
            'province' => 'PUNJAB',
            'status' => 'active',
        ]);

        $customer = $company->customers()->latest()->first();

        $this->actingAs($company, 'company')
            ->put(route('company.customers.update', $customer), [
                'business_name' => 'ABC Traders Updated',
                'contact_person' => 'Ahmed Khan',
                'email' => 'ahmed@example.com',
                'phone' => '03009876543',
                'ntn_cnic' => '35202-7654321-8',
                'strn' => '987654321',
                'registration_type' => 'Unregistered',
                'province' => 'SINDH',
                'address' => '456 Gulberg, Karachi',
                'status' => 'inactive',
            ])
            ->assertRedirect(route('company.customers.index'));

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'business_name' => 'ABC Traders Updated',
            'registration_type' => 'Unregistered',
            'province' => 'SINDH',
            'status' => 'inactive',
        ]);

        $this->actingAs($company, 'company')
            ->delete(route('company.customers.destroy', $customer))
            ->assertRedirect(route('company.customers.index'));

        $this->assertSoftDeleted('customers', ['id' => $customer->id]);
    }
}
