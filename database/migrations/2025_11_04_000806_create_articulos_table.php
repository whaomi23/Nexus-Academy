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
        Schema::create('articulos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('slug')->unique();
            $table->string('categoria');
            $table->text('contenido');
            $table->string('imagen_portada')->nullable();
            $table->boolean('publicado')->default(false);
            $table->integer('tiempo_lectura')->default(1);
            $table->foreignId('autor_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            $table->index('slug');
            $table->index('categoria');
            $table->index('publicado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articulos');
    }
};
