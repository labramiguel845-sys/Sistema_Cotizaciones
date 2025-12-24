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
        Schema::create('configuracions', function (Blueprint $table) {
            $table->id();
            $table->decimal('margen_global', 5, 2)->default(20.00);
            $table->boolean('mostrar_minimos_en_web')->default(true);
            $table->decimal('impuesto_igv', 5, 2)->default(18.00)->comment('Porcentaje de impuesto');
            $table->string('moneda')->default('PEN');
            $table->decimal('monto_minimo_envio_gratis', 10, 2)->nullable();
            $table->string('nombre_empresa')->default('XMAYOR SAC');
            $table->string('ruc_empresa')->nullable();
            $table->text('direccion_fiscal')->nullable();
            $table->string('telefono_soporte')->nullable();
            $table->string('email_contacto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuracions');
    }
};
