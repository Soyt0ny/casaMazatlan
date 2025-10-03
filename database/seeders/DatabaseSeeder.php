<?php

namespace Database\Seeders;

use App\Models\Clientes;
use App\Models\Creditos;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        // Crear clientes y para cada cliente crear 1-3 creditos relacionados
        Clientes::factory(200)->create()->each(function ($cliente) {
            $cantidad = rand(1, 3);
            Creditos::factory($cantidad)->create([
                'cliente_id' => $cliente->id,
            ]);
        });
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
