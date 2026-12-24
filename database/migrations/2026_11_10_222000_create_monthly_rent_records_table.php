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
        Schema::create('monthly_rent_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_tenant_id')->constrained('room_tenants')->cascadeOnDelete();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('billing_month', 7); // Format: 'YYYY-MM' e.g. '2026-11'
            $table->decimal('amount', 10, 2);
            $table->string('status')->default('unpaid'); // 'unpaid', 'pending', 'paid'
            $table->string('payment_method')->nullable(); // 'Online Banking', 'DuitNow QR', 'Cash'
            $table->string('receipt_slip')->nullable(); // Path to payment slip proof
            $table->text('student_notes')->nullable();
            $table->text('landlord_notes')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->unique(['room_tenant_id', 'billing_month']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_rent_records');
    }
};
