<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rental_applications', function (Blueprint $table) {
            $table->unsignedInteger('offer_version')->default(0);
            $table->decimal('agreed_rent', 12, 2)->nullable();
            $table->unsignedInteger('offered_shares')->nullable();
            $table->text('additional_clauses')->nullable();
            $table->json('prior_offers')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('rental_applications', function (Blueprint $table) {
            $table->dropColumn(['offer_version', 'agreed_rent', 'offered_shares', 'additional_clauses', 'prior_offers']);
        });
    }
};
