<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Categoria>
 */
class CategoriaFactory extends Factory
{
    protected $model = Categoria::class;
    public function definition(): array
    {
        $nombre = $this->faker->randomElement([
            'Electrónica', 'Computación', 'Celulares', 'Hogar', 
            'Juguetes', 'Deportes', 'Automotriz', 'Ferretería', 
            'Moda', 'Belleza', 'Oficina', 'Mascotas'
        ]);
        return [
            'nombre' => $nombre,
            'slug' => Str::slug($nombre . '-' . $this->faker->unique()->numberBetween(1, 9999)),
            'activo' => true,
        ];
    }
}
