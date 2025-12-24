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
        Schema::create('perfiles_negocio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->string('razon_social'); 
            $table->string('ruc', 11)->unique(); 
            $table->string('direccion_fiscal'); 
            $table->string('rubro')->nullable(); 
            $table->string('pagina_web')->nullable();
            $table->string('banco_nombre')->nullable(); 
            $table->string('numero_cuenta')->nullable(); 
            $table->string('cci')->nullable();
            $table->string('titular_cuenta')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfiles_negocio');
    }
};
