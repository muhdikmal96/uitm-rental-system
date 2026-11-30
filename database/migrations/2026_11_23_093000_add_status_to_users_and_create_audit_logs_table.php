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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'status')) {
                $table->string('status', 20)->default('active')->after('role');
            }
            if (!Schema::hasColumn('users', 'suspension_reason')) {
                $table->string('suspension_reason')->nullable()->after('status');
            }
            if (!Schema::hasColumn('users', 'suspended_at')) {
                $table->timestamp('suspended_at')->nullable()->after('suspension_reason');
            }
        });

        if (!Schema::hasTable('landlord_audit_logs')) {
            Schema::create('landlord_audit_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('landlord_id')->constrained('users')->cascadeOnDelete();
                $table->string('action', 30); // 'suspended', 'reinstated'
                $table->text('reason');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landlord_audit_logs');

        Schema::table('users', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('users', 'status')) $cols[] = 'status';
            if (Schema::hasColumn('users', 'suspension_reason')) $cols[] = 'suspension_reason';
            if (Schema::hasColumn('users', 'suspended_at')) $cols[] = 'suspended_at';
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
