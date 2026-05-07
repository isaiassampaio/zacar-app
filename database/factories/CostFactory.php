<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Car;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cost>
 */
class CostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fornecedores = [
            'Carbopeças',
            'M&E Auto peças',
        ];

        $descricoes = [
            'Retrovisores',
            'Jogo de velas',
            'Bilela de motor',
            'Suspensão',
            'Óleo para freios',
        ];
        return [
            'car_id' => Car::inRandomOrder()->value('id') ?? Car::factory(),
            'fornecedor' => $this->faker->randomElement($fornecedores),
            'descricao'  => $this->faker->randomElement($descricoes),
            'valor' => $this->faker->randomFloat(2, 0, 1000),
            'data_custo' => fake()->date()
        ];
    }
}
