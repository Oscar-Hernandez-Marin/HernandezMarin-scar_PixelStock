<?php

namespace Database\Factories;

use App\Enums\Plataforma;
use App\Models\Categoria;
use App\Models\Producte;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProducteFactory extends Factory
{
    protected $model = Producte::class;

    public function definition(): array
    {

        return [
            'sku' => fake()->unique()->text(12),
            'nom' => fake()->name(),
            'plataforma' => fake()->randomElement(Plataforma::cases()),
            'preu_venda' => fake()->randomFloat(2,0,90),
            'categoria_id' =>
                Categoria::inRandomOrder()->first()->id,
        ];
    }
}
