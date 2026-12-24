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
        Schema::table('lifestyle_profiles', function (Blueprint $table) {
            $table->string('study_environment')->default('silent')->after('guest_policy');
            $table->string('transport_mode')->default('own_transport')->after('study_environment');
            $table->string('cooking_habit')->default('light_dining_out')->after('transport_mode');
            $table->string('ac_usage')->default('fan_minimal')->after('cooking_habit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lifestyle_profiles', function (Blueprint $table) {
            $table->dropColumn(['study_environment', 'transport_mode', 'cooking_habit', 'ac_usage']);
        });
    }
};
