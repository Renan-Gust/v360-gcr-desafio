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
        Schema::table('compliance_rules', function (Blueprint $table) {
            $table->string('forbidden_days')->nullable()->after('threshold');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('compliance_rules', function (Blueprint $table) {
            $table->dropColumn('forbidden_days');
        });
    }
};
