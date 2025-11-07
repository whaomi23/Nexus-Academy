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
        // Verificar si la columna ya existe antes de agregarla
        if (!Schema::hasColumn('articulos', 'status')) {
            Schema::table('articulos', function (Blueprint $table) {
                // Para PostgreSQL, usar string en lugar de enum
                $table->string('status', 50)->default('borrador')->after('slug');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('articulos', 'status')) {
            Schema::table('articulos', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
