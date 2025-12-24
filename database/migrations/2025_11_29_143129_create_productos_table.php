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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); 
            $table->foreignId('categoria_id')->constrained('categorias'); 
            $table->string('nombre');
            $table->string('slug')->unique();
            $table->string('sku')->nullable();
            $table->string('unidad_medida')->default('unidad');
            $table->longText('descripcion')->nullable();
            $table->json('imagenes')->nullable();
            $table->decimal('precio_referencial', 10, 2)->nullable();
            $table->boolean('es_visible')->default(true); 
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
