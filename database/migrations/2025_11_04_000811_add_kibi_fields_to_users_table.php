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
            $table->string('apellido_paterno')->nullable()->after('name');
            $table->string('apellido_materno')->nullable()->after('apellido_paterno');
            $table->enum('rol', ['usuario', 'marketing', 'administrador'])->default('usuario')->after('email_verified_at');
            $table->enum('status', ['activo', 'inactivo'])->default('activo')->after('rol');
            $table->enum('solicitud_marketing', ['pendiente', 'aprobada', 'rechazada'])->nullable()->after('status');
            $table->text('motivo_solicitud_marketing')->nullable()->after('solicitud_marketing');
            $table->text('experiencia_solicitud_marketing')->nullable()->after('motivo_solicitud_marketing');
            $table->text('comentario_solicitud_marketing')->nullable()->after('experiencia_solicitud_marketing');
            $table->text('motivo_rechazo_marketing')->nullable()->after('comentario_solicitud_marketing');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'apellido_paterno',
                'apellido_materno',
                'rol',
                'status',
                'solicitud_marketing',
                'motivo_solicitud_marketing',
                'experiencia_solicitud_marketing',
                'comentario_solicitud_marketing',
                'motivo_rechazo_marketing',
            ]);
        });
    }
};
