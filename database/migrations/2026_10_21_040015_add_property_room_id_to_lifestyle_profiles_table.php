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
            if (!Schema::hasColumn('lifestyle_profiles', 'property_room_id')) {
                $table->foreignId('property_room_id')->nullable()->constrained('property_rooms')->nullOnDelete()->after('property_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lifestyle_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('lifestyle_profiles', 'property_room_id')) {
                $table->dropConstrainedForeignId('property_room_id');
            }
        });
    }
};
