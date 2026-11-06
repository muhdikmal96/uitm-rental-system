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
            $table->unsignedTinyInteger('weight_sleeping')->default(2)->after('sleeping_routine');
            $table->unsignedTinyInteger('weight_cleanliness')->default(2)->after('cleanliness_level');
            $table->unsignedTinyInteger('weight_smoking')->default(2)->after('smoking_vaping');
            $table->unsignedTinyInteger('weight_guest')->default(2)->after('guest_policy');
            $table->unsignedTinyInteger('weight_study')->default(2)->after('study_environment');
            $table->unsignedTinyInteger('weight_transport')->default(2)->after('transport_mode');
            $table->unsignedTinyInteger('weight_cooking')->default(2)->after('cooking_habit');
            $table->unsignedTinyInteger('weight_ac')->default(2)->after('ac_usage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lifestyle_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'weight_sleeping',
                'weight_cleanliness',
                'weight_smoking',
                'weight_guest',
                'weight_study',
                'weight_transport',
                'weight_cooking',
                'weight_ac',
            ]);
        });
    }
};
