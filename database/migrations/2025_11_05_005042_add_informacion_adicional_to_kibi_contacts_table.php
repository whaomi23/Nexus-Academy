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
        Schema::table('kibi_contacts', function (Blueprint $table) {
            $table->json('informacion_adicional')->nullable()->after('mensaje');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kibi_contacts', function (Blueprint $table) {
            $table->dropColumn('informacion_adicional');
        });
    }
};
