<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Car;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Venda>
 */
class SaleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

      $estadosCivis = [
            'Solteiro(a)',
            'Casado(a)',
            'Viúvo(a)',
            'Divorciado(a)'
        ];

        $formasPagamento = [
            'Dinheiro',
            'Cartão de Crédito',
            'Pix',
            'Financiamento',
            'Consórcio'
        ];

        return [
            'car_id' => Car::inRandomOrder()->value('id') ?? Car::factory(),
            'nome' => fake()->name(),
            'estado_civil' => fake()->randomElement($estadosCivis),
            'cpf' => fake()->unique()->numerify('###########'), 
            'rg' => fake()->unique()->numerify('##########'),
            'endereco' => fake()->address(),
            'telefone' => fake()->phoneNumber(),
            'valor_total' => fake()->randomFloat(2, 10000, 200000),
            'valor_extenso' => fake()->name(),
            'forma_de_pagamento' => fake()->randomElement($formasPagamento),
            'data_do_contrato' => fake()->date(),
        ];
    }


}
