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
        Schema::table('productos', function (Blueprint $table) {
            $table->foreignId('unidad_medida_id')
              ->nullable()
              ->constrained('unidad_medidas')
              ->nullOnDelete(); 
            $table->decimal('venta_minima', 10, 2)->default(1); 
            $table->decimal('multiplo_venta', 10, 2)->default(1); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            //
        });
    }
};
