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
        if (!Schema::hasColumn('kibi_contacts', 'tipo_solicitud')) {
            Schema::table('kibi_contacts', function (Blueprint $table) {
                $table->string('tipo_solicitud', 50)->nullable()->after('mensaje');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('kibi_contacts', 'tipo_solicitud')) {
            Schema::table('kibi_contacts', function (Blueprint $table) {
                $table->dropColumn('tipo_solicitud');
            });
        }
    }
};
