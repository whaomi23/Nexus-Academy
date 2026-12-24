<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Agregar campo notas si no existe
        if (!Schema::hasColumn('kibi_contacts', 'notas')) {
            Schema::table('kibi_contacts', function (Blueprint $table) {
                $table->text('notas')->nullable()->after('contacted_at');
            });
        }

        // SQLite y PostgreSQL son compatibles con el esquema existente para este
        // cambio. MySQL requiere modificar el ENUM explícitamente.
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE kibi_contacts MODIFY COLUMN status ENUM('nuevo', 'pendiente', 'contactado', 'interesado', 'no_interesado', 'convertido', 'resuelto', 'rechazado') DEFAULT 'nuevo'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE kibi_contacts MODIFY COLUMN status ENUM('pendiente', 'contactado', 'resuelto', 'rechazado') DEFAULT 'pendiente'");
        }

        // Eliminar campo notas
        if (Schema::hasColumn('kibi_contacts', 'notas')) {
            Schema::table('kibi_contacts', function (Blueprint $table) {
                $table->dropColumn('notas');
            });
        }
    }
};
