<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'categoria_id' => Categoria::inRandomOrder()->first()->id,
            'codigo' => $this->faker->unique()->ean8(),
            'nombre' => $this->faker->word(),
            'descripcion_corta' => $this->faker->sentence(),
            'descripcion_larga' => $this->faker->text(1000),
            'precio_compra' => $this->faker->randomFloat(2, 100, 1000),
            'precio_venta' => $this->faker->randomFloat(2, 150, 1500),
            'stock' => $this->faker->numberBetween(1, 10)
        ];
    }
}
