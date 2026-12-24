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
        // 1. Table for individual rooms in a house
        Schema::create('property_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->string('room_name'); // e.g. Master Bedroom, Bedroom 2, Bedroom 3
            $table->integer('capacity')->default(2); // Max occupants (e.g. 2 pax)
            $table->boolean('is_private')->default(false); // True if 1 student occupies the whole room alone
            $table->timestamps();
        });

        // 2. Table for students assigned to a specific room
        Schema::create('room_tenants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_room_id')->constrained('property_rooms')->cascadeOnDelete();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->integer('share_count')->default(1); // 1 share normally, 2 shares if conquered private
            $table->timestamp('joined_at')->useCurrent();
            $table->timestamps();

            // Prevent duplicate active tenancy for the same student in the same house
            $table->unique(['property_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_tenants');
        Schema::dropIfExists('property_rooms');
    }
};
