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
        Schema::create('rental_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('room_id')->constrained('property_rooms')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('landlord_id')->constrained('users')->cascadeOnDelete();

            // Booking tenancy period
            $table->date('check_in_date');
            $table->date('check_out_date');
            $table->boolean('is_private')->default(false);
            $table->text('message')->nullable();

            // Offline deposit tracking (optional)
            $table->decimal('deposit_amount', 10, 2)->default(0.00);
            $table->enum('deposit_status', ['pending', 'paid', 'refunded', 'forfeited'])->default('pending');

            // Tenancy status
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])->default('pending');
            $table->text('landlord_notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_applications');
    }
};
