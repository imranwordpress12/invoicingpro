<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('business_name');
            $table->string('contact_person')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('ntn_cnic')->nullable();
            $table->string('strn')->nullable();
            $table->string('registration_type')->nullable();
            $table->string('province')->nullable();
            $table->text('address')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'status']);
        });

        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('item_code')->nullable();
            $table->string('name');
            $table->string('item_type')->nullable();
            $table->string('hs_code')->nullable();
            $table->string('sale_type')->nullable();
            $table->string('uom')->nullable();
            $table->decimal('rate', 5, 2)->default(0);
            $table->decimal('purchase_price', 12, 2)->default(0);
            $table->decimal('sale_price', 12, 2)->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'status']);
        });

        Schema::create('sales_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();

            $table->string('invoice_reference_no')->nullable();
            $table->string('fbr_invoice_number')->nullable();
            $table->enum('invoice_type', ['sale', 'debit', 'credit'])->default('sale');
            $table->date('invoice_date');
            $table->enum('status', ['draft', 'submitted', 'successful', 'failed'])->default('draft');
            $table->text('fbr_response')->nullable();

            $table->string('buyer_ntn_cnic')->nullable();
            $table->string('buyer_business_name')->nullable();
            $table->text('buyer_address')->nullable();
            $table->string('buyer_registration_type')->nullable();
            $table->string('buyer_province')->nullable();
            $table->string('buyer_strn')->nullable();

            $table->decimal('total_excl_st', 14, 2)->default(0);
            $table->decimal('total_sales_tax', 14, 2)->default(0);
            $table->decimal('total_further_tax', 14, 2)->default(0);
            $table->decimal('total_discount', 14, 2)->default(0);
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->string('currency', 3)->default('PKR');

            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'status']);
            $table->index(['company_id', 'invoice_date']);
        });

        Schema::create('sales_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_invoice_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->nullable()->constrained()->nullOnDelete();

            $table->string('sale_type')->nullable();
            $table->string('hs_code')->nullable();
            $table->text('product_description')->nullable();
            $table->decimal('rate', 5, 2)->default(0);
            $table->string('uom')->nullable();
            $table->decimal('price_per_unit', 14, 2)->default(0);
            $table->decimal('quantity', 14, 4)->default(1);
            $table->decimal('value_sales_excl_st', 14, 2)->default(0);
            $table->decimal('sales_tax', 14, 2)->default(0);
            $table->decimal('further_tax', 14, 2)->default(0);
            $table->decimal('fixed_retail_price', 14, 2)->default(0);
            $table->decimal('st_withheld_at_source', 14, 2)->default(0);
            $table->decimal('extra_tax', 14, 2)->default(0);
            $table->decimal('fed_payable', 14, 2)->default(0);
            $table->decimal('discount', 14, 2)->default(0);
            $table->decimal('total_sales_value', 14, 2)->default(0);
            $table->string('sro_schedule_no')->nullable();
            $table->string('sro_item_sr_no')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_invoice_items');
        Schema::dropIfExists('sales_invoices');
        Schema::dropIfExists('items');
        Schema::dropIfExists('customers');
    }
};
