<?php

namespace Database\Factories;

use App\Models\Clientes;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Creditos>
 */
class CreditosFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $monto = $this->faker->randomFloat(2, 500, 50000);
        $statusOptions = ['pendiente', 'aprobado', 'rechazado', 'pagado'];

        return [
            'cliente_id' => Clientes::factory(),
            'monto_solicitado' => $monto,
            'monto_ofrecido' => $this->faker->randomFloat(2, 100, $monto) ?: 0,
            'monto_pagado' => $this->faker->randomFloat(2, 0, $monto),
            'fecha_solicitud' => $this->faker->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
        ];
    }
}
