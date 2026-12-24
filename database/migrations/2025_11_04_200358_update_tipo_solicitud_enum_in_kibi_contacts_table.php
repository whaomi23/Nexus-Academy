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
        // Primero actualizar los valores existentes de 'contacto' a 'demo'
        DB::table('kibi_contacts')
            ->where('tipo_solicitud', 'contacto')
            ->update(['tipo_solicitud' => 'demo']);

        // En MySQL, sustituir los valores del ENUM. Otros motores usan columnas
        // compatibles y ya permiten ambos valores como texto.
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE kibi_contacts MODIFY COLUMN tipo_solicitud ENUM('experiencia_vr', 'demo') NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Actualizar los valores existentes de 'demo' a 'contacto'
        DB::table('kibi_contacts')
            ->where('tipo_solicitud', 'demo')
            ->update(['tipo_solicitud' => 'contacto']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE kibi_contacts MODIFY COLUMN tipo_solicitud ENUM('experiencia_vr', 'contacto') NULL");
        }
    }
};
