<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\SubscriptionPlan;
use App\Services\BillingService;
use App\Services\InvoiceService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BillingEngineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_invoice_number_is_generated_correctly(): void
    {
        $service = app(InvoiceService::class);

        $this->assertEquals('INV-' . now()->year . '-000001', $service->generateInvoiceNumber());
    }

    public function test_invoice_generation_for_company(): void
    {
        $company = Company::create([
            'subscription_plan_id' => SubscriptionPlan::first()->id,
            'name' => 'Billing Co',
            'slug' => 'billing-co',
            'email' => 'billing@test.com',
            'password' => 'password',
            'status' => 'active',
            'billing_cycle' => 'monthly',
        ]);

        $invoice = app(InvoiceService::class)->generate($company);

        $this->assertEquals('issued', $invoice->status);
        $this->assertEquals($company->id, $invoice->company_id);
        $this->assertGreaterThan(0, $invoice->total);
    }

    public function test_payment_reactivates_suspended_company(): void
    {
        $company = Company::create([
            'subscription_plan_id' => SubscriptionPlan::first()->id,
            'name' => 'Pay Co',
            'slug' => 'pay-co',
            'email' => 'pay@test.com',
            'password' => 'password',
            'status' => 'suspended',
            'billing_cycle' => 'monthly',
        ]);

        $invoice = app(InvoiceService::class)->generate($company);
        app(BillingService::class)->processPayment($invoice, ['gateway' => 'manual']);

        $company->refresh();
        $this->assertEquals('active', $company->status);
        $this->assertEquals('paid', $invoice->fresh()->status);
    }
}
