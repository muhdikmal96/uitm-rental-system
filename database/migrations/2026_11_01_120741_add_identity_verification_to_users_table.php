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
            if (!Schema::hasColumn('users', 'is_identity_verified')) {
                $table->boolean('is_identity_verified')->default(false)->after('role');
            }
            if (!Schema::hasColumn('users', 'identity_verified_at')) {
                $table->timestamp('identity_verified_at')->nullable()->after('is_identity_verified');
            }
            if (!Schema::hasColumn('users', 'identity_score')) {
                $table->decimal('identity_score', 5, 2)->nullable()->after('identity_verified_at');
            }
            if (!Schema::hasColumn('users', 'mykad_name')) {
                $table->string('mykad_name')->nullable()->after('identity_score');
            }
            if (!Schema::hasColumn('users', 'mykad_number')) {
                $table->string('mykad_number')->nullable()->after('mykad_name');
            }
            if (!Schema::hasColumn('users', 'verification_method')) {
                $table->string('verification_method')->default('biometric_ekyc')->after('mykad_number');
            }
            if (!Schema::hasColumn('users', 'verification_status')) {
                $table->string('verification_status')->default('unverified')->after('verification_method');
            }
            if (!Schema::hasColumn('users', 'identity_selfie_path')) {
                $table->string('identity_selfie_path')->nullable()->after('verification_status');
            }
            if (!Schema::hasColumn('users', 'identity_mykad_path')) {
                $table->string('identity_mykad_path')->nullable()->after('identity_selfie_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [
                'is_identity_verified',
                'identity_verified_at',
                'identity_score',
                'mykad_name',
                'mykad_number',
                'verification_method',
                'verification_status',
                'identity_selfie_path',
                'identity_mykad_path',
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
