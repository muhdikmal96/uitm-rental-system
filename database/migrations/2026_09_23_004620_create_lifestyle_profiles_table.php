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
        Schema::create('lifestyle_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('gender'); // 'male' or 'female' for strict matching segregation
            $table->string('course_code')->nullable(); // e.g. CS266, AT220
            $table->integer('part_number')->default(1);
            $table->string('target_unit')->nullable(); // Target preferred location or house
            $table->integer('roommates_needed')->default(1);

            // Lifestyle attributes for compatibility calculation
            $table->string('sleeping_routine'); // 'early_bird' or 'night_owl'
            $table->string('cleanliness_level'); // 'strict' or 'moderate'
            $table->string('smoking_vaping'); // 'strictly_no' or 'yes'
            $table->string('guest_policy'); // 'same_gender' or 'no_guests'

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lifestyle_profiles');
    }
};
