<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->unsignedInteger('stock_quantity')->default(0)->after('sale_price');
            $table->unsignedInteger('reorder_level')->default(0)->after('stock_quantity');
            $table->text('description')->nullable()->after('reorder_level');
        });
            
        Schema::create('sale_types', function (Blueprint $table) {
            $table->id();
            $table->integer('transaction_type_id')->unique(); // Map from 'transactioN_TYPE_ID'
            $table->string('description'); // Map from 'transactioN_DESC'
            $table->timestamps();
        });
        
        Schema::create('hs_codes', function (Blueprint $table) {
            $table->id();
            $table->string('hs_code')->unique();
            $table->text('description');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['stock_quantity', 'reorder_level', 'description']);
        });
    }
};
