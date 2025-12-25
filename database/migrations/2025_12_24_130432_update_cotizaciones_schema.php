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
        Schema::table('cotizacion_detalles', function (Blueprint $table) {
            $table->decimal('cantidad', 10, 2)->change();
            if (!Schema::hasColumn('cotizacion_detalles', 'nombre_producto')) {
                $table->string('nombre_producto')->nullable()->after('producto_id');
            }
            
            if (!Schema::hasColumn('cotizacion_detalles', 'unidad_nombre')) {
                $table->string('unidad_nombre')->default('Unidad')->after('cantidad');
            }

            if (!Schema::hasColumn('cotizacion_detalles', 'precio_unitario')) {
                $table->decimal('precio_unitario', 10, 2)->default(0)->after('unidad_nombre');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cotizaciones', function (Blueprint $table) {
            //
        });
    }
};
