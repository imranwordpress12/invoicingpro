<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->text('fbr_secret_key')->nullable()->after('suspension_reason');
            $table->string('fbr_token_id')->nullable()->after('fbr_secret_key');
            $table->string('fbr_ntn_number')->nullable()->after('fbr_token_id');
            $table->string('fbr_id_card')->nullable()->after('fbr_ntn_number');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['fbr_secret_key', 'fbr_token_id', 'fbr_ntn_number', 'fbr_id_card']);
        });
    }
};
