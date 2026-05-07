<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Placa no padrão Mercosul (ex: ABC1D23)
            'placa' => $this->faker->unique()->regexify('[A-Z]{3}[0-9][A-Z][0-9]{2}'),
            
            // Renavam: 11 dígitos numéricos
            'renavam' => $this->faker->unique()->numerify('###########'),
            
            // Chassi: 17 caracteres alfanuméricos (sem I, O, Q por padrão)
            'chassi' => strtoupper($this->faker->unique()->bothify('*****************')),
            
            'marca' => $this->faker->randomElement(['Toyota', 'Volkswagen', 'Ford', 'Fiat', 'Chevrolet', 'Honda']),
            'modelo' => $this->faker->word(),
            'cor' => $this->faker->randomElement(['Branco', 'Preto', 'Prata', 'Cinza', 'Vermelho', 'Azul']),
            
            'ano_fab' => $this->faker->numberBetween(2000,2025),
            'ano_mod' => $this->faker->numberBetween(2000,2025),
            
            'quilometragem' => $this->faker->numberBetween(0, 200000),
            
            'combustivel' => $this->faker->randomElement(['Gasolina', 'Álcool', 'Flex', 'Diesel', 'GNV', 'Elétrico']),
            
            // Valor entre 20 mil e 150 mil
            'valor_aquisicao' => $this->faker->randomFloat(2, 20000, 150000),
        ];
    }
}
