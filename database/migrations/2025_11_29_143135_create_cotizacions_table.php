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
        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->string('codigo_cotizacion')->unique(); 
            $table->enum('estado', [
                'pendiente',      
                'buscando_prov',  
                'cotizado',       
                'aceptado',      
                'pagado',        
                'enviado',       
                'finalizado',  
                'cancelado'
            ])->default('pendiente');
            $table->decimal('subtotal_proveedor', 10, 2)->nullable(); 
            $table->decimal('margen_ganancia', 10, 2)->nullable();   
            $table->decimal('total_cliente', 10, 2)->nullable();   
            
            $table->string('metodo_pago')->nullable(); 
            $table->string('comprobante_pago_ruta')->nullable(); 
            $table->timestamp('fecha_pago')->nullable();

            $table->string('direccion_envio')->nullable();
            $table->string('ciudad')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotizacions');
    }
};
