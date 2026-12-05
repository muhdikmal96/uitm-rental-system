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
        Schema::table('rental_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('rental_applications', 'expires_at')) {
                $table->timestamp('expires_at')->nullable()->after('status');
                $table->index(['status', 'expires_at'], 'rental_applications_status_expires_idx');
            }
        });

        // Backfill active pre-handover applications so existing records receive a live deadline
        DB::table('rental_applications')
            ->where('status', 'pending')
            ->whereNull('expires_at')
            ->update(['expires_at' => now()->addHours(72)]);

        DB::table('rental_applications')
            ->whereIn('status', ['contract_offered', 'awaiting_deposit'])
            ->whereNull('expires_at')
            ->update(['expires_at' => now()->addHours(48)]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rental_applications', function (Blueprint $table) {
            if (Schema::hasColumn('rental_applications', 'expires_at')) {
                $table->dropIndex('rental_applications_status_expires_idx');
                $table->dropColumn('expires_at');
            }
        });
    }
};
