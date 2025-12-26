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
        Schema::table('cotizaciones', function (Blueprint $table) {
            if (!Schema::hasColumn('cotizaciones', 'total_items')) {
                $table->integer('total_items')->default(0)->after('user_id');
            }
            if (!Schema::hasColumn('cotizaciones', 'total_unidades')) {
                $table->decimal('total_unidades', 10, 2)->default(0)->after('total_items');
            }

            if (!Schema::hasColumn('cotizaciones', 'nombre_cliente')) {
                $table->string('nombre_cliente')->nullable()->after('user_id');
                $table->string('celular_cliente')->nullable()->after('nombre_cliente');
            }
            if (!Schema::hasColumn('cotizaciones', 'nota_adicional')) {
                $table->text('nota_adicional')->nullable();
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
