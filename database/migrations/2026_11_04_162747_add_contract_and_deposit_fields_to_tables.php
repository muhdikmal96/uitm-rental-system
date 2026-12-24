<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add fields to properties table
        Schema::table('properties', function (Blueprint $table) {
            $table->text('house_rules')->nullable()->after('furnishing');
            $table->decimal('deposit_amount', 10, 2)->nullable()->after('monthly_rent');
            $table->string('bank_name')->nullable()->after('verification_document');
            $table->string('bank_account_number')->nullable()->after('bank_name');
            $table->string('bank_account_holder')->nullable()->after('bank_account_number');
            $table->string('duitnow_qr')->nullable()->after('bank_account_holder');
        });

        // 2. Add fields to rental_applications table
        Schema::table('rental_applications', function (Blueprint $table) {
            $table->text('contract_terms')->nullable()->after('message');
            $table->text('house_rules')->nullable()->after('contract_terms');
            $table->string('deposit_receipt')->nullable()->after('deposit_status');
            $table->timestamp('deposit_paid_at')->nullable()->after('deposit_receipt');
            $table->timestamp('deposit_verified_at')->nullable()->after('deposit_paid_at');
            $table->timestamp('student_agreed_at')->nullable()->after('deposit_verified_at');
            $table->string('student_agreed_ip')->nullable()->after('student_agreed_at');
            $table->string('student_signature_name')->nullable()->after('student_agreed_ip');
        });

        // Drop PostgreSQL enum check constraints and convert to string for full lifecycle flexibility (PostgreSQL only)
        if (\Illuminate\Support\Facades\DB::getDriverName() === 'pgsql') {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE rental_applications DROP CONSTRAINT IF EXISTS rental_applications_status_check;");
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE rental_applications DROP CONSTRAINT IF EXISTS rental_applications_deposit_status_check;");
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE rental_applications ALTER COLUMN status TYPE VARCHAR(50);");
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE rental_applications ALTER COLUMN deposit_status TYPE VARCHAR(50);");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn([
                'house_rules',
                'deposit_amount',
                'bank_name',
                'bank_account_number',
                'bank_account_holder',
                'duitnow_qr',
            ]);
        });

        Schema::table('rental_applications', function (Blueprint $table) {
            $table->dropColumn([
                'contract_terms',
                'house_rules',
                'deposit_receipt',
                'deposit_paid_at',
                'deposit_verified_at',
                'student_agreed_at',
                'student_agreed_ip',
                'student_signature_name',
            ]);
        });
    }
};
