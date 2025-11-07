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
        Schema::create('kibi_contacts', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('email');
            $table->string('telefono', 20)->nullable();
            $table->string('asunto');
            $table->text('mensaje');
            $table->enum('status', ['nuevo', 'pendiente', 'contactado', 'interesado', 'no_interesado', 'convertido', 'resuelto', 'rechazado'])->default('nuevo');
            $table->timestamp('contacted_at')->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kibi_contacts');
    }
};
