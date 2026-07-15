<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            if (!Schema::hasColumn('customers', 'contact_person')) {
                $table->string('contact_person')->nullable()->after('business_name');
            }
            if (!Schema::hasColumn('customers', 'email')) {
                $table->string('email')->nullable()->after('contact_person');
            }
            if (!Schema::hasColumn('customers', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            if (!Schema::hasColumn('customers', 'ntn_cnic')) {
                $table->string('ntn_cnic')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('customers', 'strn')) {
                $table->string('strn')->nullable()->after('ntn_cnic');
            }
            if (!Schema::hasColumn('customers', 'registration_type')) {
                $table->string('registration_type')->nullable()->after('strn');
            }
            if (!Schema::hasColumn('customers', 'province')) {
                $table->string('province')->nullable()->after('registration_type');
            }
            if (!Schema::hasColumn('customers', 'address')) {
                $table->text('address')->nullable()->after('province');
            }
            if (!Schema::hasColumn('customers', 'status')) {
                $table->enum('status', ['active', 'inactive'])->default('active')->after('address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['contact_person', 'email', 'phone', 'ntn_cnic', 'strn', 'registration_type', 'province', 'address', 'status']);
        });
    }
};
