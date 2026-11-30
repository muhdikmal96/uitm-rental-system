<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('lifestyle_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('lifestyle_profiles', 'property_id')) {
                $table->dropConstrainedForeignId('property_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lifestyle_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('lifestyle_profiles', 'property_id')) {
                $table->foreignId('property_id')->nullable()->after('user_id')->constrained('properties')->nullOnDelete();
            }
        });
    }
};
