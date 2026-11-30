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
        Schema::table('rental_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('rental_applications', 'term_months')) {
                $table->unsignedTinyInteger('term_months')->default(6)->after('check_out_date');
            }
        });

        Schema::table('room_tenants', function (Blueprint $table) {
            if (!Schema::hasColumn('room_tenants', 'term_months')) {
                $table->unsignedTinyInteger('term_months')->default(6)->after('share_count');
            }
            if (!Schema::hasColumn('room_tenants', 'start_date')) {
                $table->date('start_date')->nullable()->after('term_months');
            }
            if (!Schema::hasColumn('room_tenants', 'end_date')) {
                $table->date('end_date')->nullable()->after('start_date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rental_applications', function (Blueprint $table) {
            if (Schema::hasColumn('rental_applications', 'term_months')) {
                $table->dropColumn('term_months');
            }
        });

        Schema::table('room_tenants', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('room_tenants', 'term_months')) $cols[] = 'term_months';
            if (Schema::hasColumn('room_tenants', 'start_date')) $cols[] = 'start_date';
            if (Schema::hasColumn('room_tenants', 'end_date')) $cols[] = 'end_date';
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
