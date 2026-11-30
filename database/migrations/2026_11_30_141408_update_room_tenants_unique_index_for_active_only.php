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
        Schema::table('room_tenants', function (Blueprint $table) {
            $table->dropUnique('room_tenants_property_room_id_user_id_unique');
        });

        DB::statement("CREATE UNIQUE INDEX room_tenants_active_room_user_unique ON room_tenants (property_room_id, user_id) WHERE status = 'active'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP INDEX IF EXISTS room_tenants_active_room_user_unique");

        Schema::table('room_tenants', function (Blueprint $table) {
            $table->unique(['property_room_id', 'user_id']);
        });
    }
};
