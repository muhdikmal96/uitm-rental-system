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
        if (DB::getDriverName() === 'sqlite') {
            // Use direct ALTER TABLE ADD COLUMN on SQLite to avoid table rebuilds that drop partial indexes or cascade child rows.
            if (!Schema::hasColumn('room_tenants', 'conclusion_type')) {
                DB::statement('ALTER TABLE "room_tenants" ADD COLUMN "conclusion_type" varchar(20) NULL');
            }
            if (!Schema::hasColumn('room_tenants', 'conclusion_reason')) {
                DB::statement('ALTER TABLE "room_tenants" ADD COLUMN "conclusion_reason" text NULL');
            }
            if (!Schema::hasColumn('room_tenants', 'concluded_by')) {
                DB::statement('ALTER TABLE "room_tenants" ADD COLUMN "concluded_by" integer NULL REFERENCES "users" ("id") ON DELETE SET NULL');
            }
            DB::statement('CREATE INDEX IF NOT EXISTS "room_tenants_status_end_date_index" ON "room_tenants" ("status", "end_date")');
            return;
        }

        Schema::table('room_tenants', function (Blueprint $table) {
            if (!Schema::hasColumn('room_tenants', 'conclusion_type')) {
                $table->string('conclusion_type', 20)->nullable()->after('concluded_at');
            }
            if (!Schema::hasColumn('room_tenants', 'conclusion_reason')) {
                $table->text('conclusion_reason')->nullable()->after('conclusion_type');
            }
            if (!Schema::hasColumn('room_tenants', 'concluded_by')) {
                $table->foreignId('concluded_by')
                    ->nullable()
                    ->after('conclusion_reason')
                    ->constrained('users')
                    ->nullOnDelete();
            }

            $table->index(['status', 'end_date'], 'room_tenants_status_end_date_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('DROP INDEX IF EXISTS "room_tenants_status_end_date_index"');
            if (Schema::hasColumn('room_tenants', 'concluded_by')) {
                DB::statement('ALTER TABLE "room_tenants" DROP COLUMN "concluded_by"');
            }
            if (Schema::hasColumn('room_tenants', 'conclusion_reason')) {
                DB::statement('ALTER TABLE "room_tenants" DROP COLUMN "conclusion_reason"');
            }
            if (Schema::hasColumn('room_tenants', 'conclusion_type')) {
                DB::statement('ALTER TABLE "room_tenants" DROP COLUMN "conclusion_type"');
            }
            return;
        }

        Schema::table('room_tenants', function (Blueprint $table) {
            $table->dropIndex('room_tenants_status_end_date_index');

            if (Schema::hasColumn('room_tenants', 'concluded_by')) {
                $table->dropForeign(['concluded_by']);
                $table->dropColumn('concluded_by');
            }
            if (Schema::hasColumn('room_tenants', 'conclusion_reason')) {
                $table->dropColumn('conclusion_reason');
            }
            if (Schema::hasColumn('room_tenants', 'conclusion_type')) {
                $table->dropColumn('conclusion_type');
            }
        });
    }
};
