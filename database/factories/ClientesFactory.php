<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Clientes>
 */
class ClientesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $genero = ['hombre', 'mujer', 'otro'];

        return [
            'nombre' => $this->faker->name(),
            'edad' => $this->faker->numberBetween(18, 80),
            'genero' => $this->faker->randomElement($genero),
        ];
    }
}
