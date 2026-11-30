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
        Schema::table('room_tenants', function (Blueprint $table) {
            if (!Schema::hasColumn('room_tenants', 'status')) {
                $table->string('status', 20)->default('active')->after('share_count'); // 'active', 'concluded'
            }
            if (!Schema::hasColumn('room_tenants', 'concluded_at')) {
                $table->timestamp('concluded_at')->nullable()->after('end_date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('room_tenants', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('room_tenants', 'status')) $cols[] = 'status';
            if (Schema::hasColumn('room_tenants', 'concluded_at')) $cols[] = 'concluded_at';
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
