<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            if (!Schema::hasColumn('properties', 'allowed_tenancy_durations')) {
                $table->json('allowed_tenancy_durations')->nullable()->after('deposit_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            if (Schema::hasColumn('properties', 'allowed_tenancy_durations')) {
                $table->dropColumn('allowed_tenancy_durations');
            }
        });
    }
};
