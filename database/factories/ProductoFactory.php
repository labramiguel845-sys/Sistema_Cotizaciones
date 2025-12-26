<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\User;
use App\Models\UnidadMedida;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Producto>
 */
class ProductoFactory extends Factory
{
    public function definition(): array
    {
        $productoBase = $this->faker->randomElement([
            'Laptop HP', 'Monitor Samsung', 'Teclado Mecánico', 'Mouse Ergonómico',
            'Silla Gamer', 'Escritorio de Vidrio', 'Disco SSD 1TB', 'Memoria RAM 16GB',
            'Impresora Epson', 'Proyector 4K', 'Tablet Lenovo', 'Cámara Web HD'
        ]);

        $nombre = "$productoBase " . $this->faker->unique()->numberBetween(1, 999);

        return [
            'nombre' => $nombre,
            'slug' => Str::slug($nombre),
            'descripcion' => $this->faker->text(50),
            'precio_referencial' => $this->faker->randomFloat(2, 50, 5000),
            'sku' => 'SKU-' . $this->faker->unique()->numberBetween(10000, 99999),
            'es_visible' => true,
            'imagenes' => [], 
        
            'unidad_medida_id' => null, 
            'venta_minima' => $this->faker->randomElement([1, 6, 12, 50]),
            'multiplo_venta' => 1,
            'categoria_id' => Categoria::inRandomOrder()->first()->id ?? Categoria::factory(),
            'user_id' => User::first()->id ?? User::factory(),
        ];
    }
}
