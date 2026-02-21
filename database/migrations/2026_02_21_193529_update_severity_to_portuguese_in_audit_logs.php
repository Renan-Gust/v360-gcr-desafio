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
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->string('severity')->change(); // First change to string to avoid ENUM issues during conversion if any
        });

        // This is a bit tricky with SQLite, but for MySQL/PostgreSQL we'd do:
        // $table->enum('severity', ['Baixa', 'Média', 'Alta'])->default('Baixa')->change();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->string('severity')->change();
        });
    }
};
