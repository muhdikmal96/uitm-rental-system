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
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Hubung terus ke ID Landlord
            $table->string('title'); // Contoh: Taman Seri Jasin - Block A
            $table->decimal('monthly_rent', 8, 2); // Kadar sewa bulanan (RM)
            $table->text('address'); // Alamat penuh rumah
            $table->integer('room_count'); // Bilangan bilik
            $table->decimal('distance_km', 4, 1)->default(1.0); // Anggaran jarak ke kampus (KM)
            $table->string('furnishing')->default('Partially Furnished'); // Fully / Partially / Unfurnished
            $table->json('amenities')->nullable(); // Simpan pilihan: Washing Machine, Refrigerator, Wi-Fi, dsb.
            $table->string('verification_document')->nullable(); // Fail bil utiliti untuk pengesahan admin UPNR
            $table->string('property_image')->nullable(); // Gambar unit rumah
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending'); // Status pengesahan UPNR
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