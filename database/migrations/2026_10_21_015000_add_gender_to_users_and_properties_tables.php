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
        if (!Schema::hasColumn('users', 'gender')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('gender')->nullable(); // 'Male', 'Female', or null
            });
        }

        if (!Schema::hasColumn('properties', 'gender_preference')) {
            Schema::table('properties', function (Blueprint $table) {
                $table->string('gender_preference')->default('Any / Mixed'); // 'Any / Mixed', 'Male Only', 'Female Only'
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'gender')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('gender');
            });
        }

        if (Schema::hasColumn('properties', 'gender_preference')) {
            Schema::table('properties', function (Blueprint $table) {
                $table->dropColumn('gender_preference');
            });
        }
    }
};
