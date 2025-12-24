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
        Schema::create('direcciones_envio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->string('alias'); 
            $table->string('direccion_completa'); 
            $table->string('referencia')->nullable(); 
    
            $table->string('departamento')->nullable(); 
            $table->string('provincia')->nullable();   
            $table->string('distrito')->nullable();     
            $table->string('codigo_postal')->nullable();

            $table->string('contacto_nombre')->nullable(); 
            $table->string('contacto_telefono')->nullable();
            
            $table->boolean('es_principal')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('direcciones_envio');
    }
};
