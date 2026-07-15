<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\SubscriptionPlan;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemCrudTest extends TestCase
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

    public function test_company_can_create_update_and_delete_items_with_full_details(): void
    {
        $company = $this->createCompany();

        $this->actingAs($company, 'company')
            ->post(route('company.items.store'), [
                'item_code' => 'ITM-001',
                'name' => 'Test Item',
                'item_type' => 'Goods',
                'sale_type' => 'Goods at standard rate (default)',
                'hs_code' => '8432.1010',
                'product_description' => 'Premium test item',
                'rate' => '18',
                'uom' => 'PCS',
                'price_per_unit' => '120.50',
                'quantity' => '10',
                'value_sales_excl_st' => '1205.00',
                'sales_tax' => '216.90',
                'further_tax' => '0',
                'fixed_retail_price' => '1400.00',
                'st_withheld_at_source' => '0',
                'extra_tax' => '0',
                'fed_payable' => '0',
                'discount' => '0',
                'total_sales_value' => '1421.90',
                'sro_schedule_no' => 'SRO-1',
                'sro_item_sr_no' => 'SR-1',
                'purchase_price' => '100.00',
                'sale_price' => '140.00',
                'stock_quantity' => '100',
                'reorder_level' => '10',
                'description' => 'Test description',
                'status' => 'active',
            ])
            ->assertRedirect(route('company.items.index'));

        $this->assertDatabaseHas('items', [
            'company_id' => $company->id,
            'item_code' => 'ITM-001',
            'name' => 'Test Item',
            'sale_type' => 'Goods at standard rate (default)',
            'hs_code' => '8432.1010',
            'product_description' => 'Premium test item',
            'price_per_unit' => '120.50',
            'quantity' => '10.0000',
            'total_sales_value' => '1421.90',
        ]);

        $item = $company->items()->latest()->first();

        $this->actingAs($company, 'company')
            ->put(route('company.items.update', $item), [
                'item_code' => 'ITM-002',
                'name' => 'Updated Item',
                'item_type' => 'Service',
                'sale_type' => 'Goods at Reduced Rate',
                'hs_code' => '0304.7400',
                'product_description' => 'Updated product description',
                'rate' => '12',
                'uom' => 'KG',
                'price_per_unit' => '150.00',
                'quantity' => '5',
                'value_sales_excl_st' => '750.00',
                'sales_tax' => '90.00',
                'further_tax' => '0',
                'fixed_retail_price' => '900.00',
                'st_withheld_at_source' => '0',
                'extra_tax' => '0',
                'fed_payable' => '0',
                'discount' => '10.00',
                'total_sales_value' => '830.00',
                'sro_schedule_no' => 'SRO-2',
                'sro_item_sr_no' => 'SR-2',
                'purchase_price' => '90.00',
                'sale_price' => '180.00',
                'stock_quantity' => '50',
                'reorder_level' => '5',
                'description' => 'Updated description',
                'status' => 'inactive',
            ])
            ->assertRedirect(route('company.items.index'));

        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'item_code' => 'ITM-002',
            'name' => 'Updated Item',
            'sale_type' => 'Goods at Reduced Rate',
            'hs_code' => '0304.7400',
            'product_description' => 'Updated product description',
            'status' => 'inactive',
        ]);

        $this->actingAs($company, 'company')
            ->delete(route('company.items.destroy', $item))
            ->assertRedirect(route('company.items.index'));

        $this->assertSoftDeleted('items', ['id' => $item->id]);
    }
}
