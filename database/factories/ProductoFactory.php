<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre'      => $this->faker->words(3, true),
            'descripcion' => $this->faker->sentence(),
            'stock'       => $this->faker->numberBetween(0, 200),
            'precio'      => $this->faker->randomFloat(2, 1, 999),
        ];
    }
}
