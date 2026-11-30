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
        if (!Schema::hasTable('landlord_reports')) {
            Schema::create('landlord_reports', function (Blueprint $table) {
                $table->id();
                $table->uuid('reference')->unique();
                $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('landlord_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('property_id')->nullable()->constrained('properties')->nullOnDelete();
                $table->string('category', 50);
                $table->text('incident_description');
                $table->string('status', 30)->default('submitted');
                $table->foreignId('assigned_admin_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('resolution_action', 50)->nullable();
                $table->text('resolution_reason')->nullable();
                $table->timestamp('submitted_at')->useCurrent();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamp('resolved_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('landlord_report_evidence')) {
            Schema::create('landlord_report_evidence', function (Blueprint $table) {
                $table->id();
                $table->foreignId('report_id')->constrained('landlord_reports')->cascadeOnDelete();
                $table->string('original_name', 255);
                $table->string('storage_path', 500);
                $table->string('mime_type', 100);
                $table->unsignedBigInteger('size_bytes');
                $table->char('sha256', 64)->nullable();
                $table->timestamp('created_at')->nullable()->useCurrent();
            });
        }

        if (Schema::hasTable('landlord_audit_logs')) {
            Schema::table('landlord_audit_logs', function (Blueprint $table) {
                if (!Schema::hasColumn('landlord_audit_logs', 'report_id')) {
                    $table->foreignId('report_id')->nullable()->after('landlord_id')->constrained('landlord_reports')->nullOnDelete();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('landlord_audit_logs')) {
            Schema::table('landlord_audit_logs', function (Blueprint $table) {
                if (Schema::hasColumn('landlord_audit_logs', 'report_id')) {
                    $table->dropForeign(['report_id']);
                    $table->dropColumn('report_id');
                }
            });
        }

        Schema::dropIfExists('landlord_report_evidence');
        Schema::dropIfExists('landlord_reports');
    }
};
