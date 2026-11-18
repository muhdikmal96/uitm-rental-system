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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Direct link to Landlord ID
            $table->string('title'); // Example: Taman Seri Jasin - Block A
            $table->decimal('monthly_rent', 8, 2); // Monthly rental rate (RM)
            $table->text('address'); // Full residential address
            $table->integer('room_count'); // Number of rooms
            $table->decimal('distance_km', 4, 1)->default(1.0); // Estimated distance to campus (KM)
            $table->string('furnishing')->default('Partially Furnished'); // Fully / Partially / Unfurnished
            $table->json('amenities')->nullable(); // Stored amenities: Washing Machine, Refrigerator, Wi-Fi, etc.
            $table->string('verification_document')->nullable(); // Utility bill file for UPNR admin verification
            $table->string('property_image')->nullable(); // Residential property image
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending'); // UPNR verification status
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};