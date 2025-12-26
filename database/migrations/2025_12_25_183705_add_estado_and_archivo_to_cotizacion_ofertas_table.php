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
        Schema::table('cotizacion_ofertas', function (Blueprint $table) {
            $table->string('archivo_adjunto')->nullable()->after('comentarios_proveedor');
            $table->string('estado')->default('pendiente')->after('archivo_adjunto');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cotizacion_ofertas', function (Blueprint $table) {
            $table->dropColumn(['archivo_adjunto', 'estado']);
        });
    }
};
