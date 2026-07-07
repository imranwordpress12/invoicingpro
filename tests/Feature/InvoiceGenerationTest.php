<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Invoice;
use App\Models\SubscriptionPlan;
use App\Services\InvoiceService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceGenerationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_overdue_invoices_update_company_status(): void
    {
        $plan = SubscriptionPlan::first();
        $company = Company::create([
            'subscription_plan_id' => $plan->id,
            'name' => 'Overdue Co',
            'slug' => 'overdue-co',
            'email' => 'overdue@test.com',
            'password' => 'password',
            'status' => 'active',
            'billing_cycle' => 'monthly',
        ]);

        Invoice::create([
            'invoice_number' => 'INV-TEST-000001',
            'company_id' => $company->id,
            'subscription_plan_id' => $plan->id,
            'status' => 'issued',
            'billing_period' => 'monthly',
            'subtotal' => 49,
            'tax_rate' => 10,
            'tax_amount' => 4.9,
            'discount' => 0,
            'total' => 53.9,
            'currency' => 'USD',
            'issue_date' => now()->subDays(10)->toDateString(),
            'due_date' => now()->subDay()->toDateString(),
            'is_recurring' => true,
        ]);

        app(InvoiceService::class)->markOverdueInvoices();

        $this->assertEquals('overdue', Invoice::first()->status);
        $this->assertEquals('payment_due', $company->fresh()->status);
    }
}
