<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Role;
use App\Models\SalesInvoice;
use App\Models\SalesInvoiceItem;
use App\Models\SubscriptionPlan;
use App\Services\BillingService;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $starterPlan = SubscriptionPlan::where('slug', 'starter')->first();
        $professionalPlan = SubscriptionPlan::where('slug', 'professional')->first();
        $ownerRole = Role::where('slug', 'owner')->first();

        if (!$starterPlan || !$professionalPlan) {
            $this->command->warn('CompanySeeder skipped: run SubscriptionPlanSeeder first.');
            return;
        }

        $billingService = app(BillingService::class);

        $companies = [
            [
                'name'                  => 'Acme Corporation',
                'slug'                  => 'acme-corporation',
                'email'                 => 'company@demo.com',
                'phone'                 => '+1-555-0200',
                'password'              => 'password',
                'business_name'         => 'M/S MARKO TRADERS',
                'business_type'         => 'Retail',
                'owner_name'            => 'John Doe',
                'owner_email'           => 'john@acme.demo',
                'owner_phone'           => '+1-555-0201',
                'address'               => '123 Business Ave',
                'city'                  => 'New York',
                'state'                 => 'NY',
                'country'               => 'US',
                'postal_code'           => '10001',
                'subscription_plan_id'  => $starterPlan->id,
                'billing_cycle'         => 'monthly',
                'plan'                  => $starterPlan,
            ],
            [
                'name'                  => 'Globex Industries',
                'slug'                  => 'globex-industries',
                'email'                 => 'globex@demo.com',
                'phone'                 => '+1-555-0300',
                'password'              => 'password',
                'business_name'         => 'Globex Industries Inc.',
                'business_type'         => 'Manufacturing',
                'owner_name'            => 'Jane Smith',
                'owner_email'           => 'jane@globex.demo',
                'owner_phone'           => '+1-555-0301',
                'address'               => '456 Industrial Blvd',
                'city'                  => 'Chicago',
                'state'                 => 'IL',
                'country'               => 'US',
                'postal_code'           => '60601',
                'subscription_plan_id'  => $professionalPlan->id,
                'billing_cycle'         => 'yearly',
                'plan'                  => $professionalPlan,
            ],
        ];

        foreach ($companies as $data) {
            $plan = $data['plan'];
            unset($data['plan']);

            $company = Company::updateOrCreate(
                ['email' => $data['email']],
                $data
            );

            $billingService->createSubscription($company, $plan, $data['billing_cycle']);

            if ($ownerRole) {
                $company->roles()->syncWithoutDetaching([$ownerRole->id]);
            }

            if ($company->email === 'company@demo.com') {
                $this->seedDemoData($company);
            }
        }

        $this->command->info('Companies seeded: company@demo.com / password, globex@demo.com / password');
    }

    protected function seedDemoData(Company $company): void
    {
        $customer = Customer::updateOrCreate(
            ['company_id' => $company->id, 'business_name' => 'Demo Buyer Ltd'],
            [
                'contact_person' => 'Ahmed Khan',
                'email' => 'buyer@demo.pk',
                'ntn_cnic' => '1234567-8',
                'strn' => 'STRN-001',
                'registration_type' => 'Registered',
                'province' => 'Punjab',
                'address' => 'Lahore, Pakistan',
                'status' => 'active',
            ]
        );

        Item::updateOrCreate(
            ['company_id' => $company->id, 'name' => 'General Merchandise'],
            [
                'item_code' => 'ITM-001',
                'item_type' => 'Goods',
                'hs_code' => '1234.5678',
                'uom' => 'PCS',
                'rate' => 18,
                'purchase_price' => 500,
                'sale_price' => 1000,
                'status' => 'active',
            ]
        );

        $invoice = SalesInvoice::updateOrCreate(
            ['company_id' => $company->id, 'invoice_reference_no' => 'DEMO-INV-001'],
            [
                'customer_id' => $customer->id,
                'invoice_type' => 'sale',
                'invoice_date' => now()->subDays(2),
                'status' => 'successful',
                'fbr_invoice_number' => 'FBR-' . now()->format('Ymd') . '-000001',
                'buyer_ntn_cnic' => $customer->ntn_cnic,
                'buyer_business_name' => $customer->business_name,
                'buyer_address' => $customer->address,
                'buyer_registration_type' => $customer->registration_type,
                'buyer_province' => $customer->province,
                'buyer_strn' => $customer->strn,
                'total_excl_st' => 10000,
                'total_sales_tax' => 1800,
                'total_amount' => 11800,
                'currency' => 'PKR',
                'submitted_at' => now()->subDays(2),
            ]
        );

        if (!$invoice->lineItems()->exists()) {
            SalesInvoiceItem::create([
                'sales_invoice_id' => $invoice->id,
                'product_description' => 'General Merchandise',
                'hs_code' => '1234.5678',
                'rate' => 18,
                'uom' => 'PCS',
                'price_per_unit' => 1000,
                'quantity' => 10,
                'value_sales_excl_st' => 10000,
                'sales_tax' => 1800,
                'total_sales_value' => 11800,
            ]);
        }
    }
}
