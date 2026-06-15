<?php

namespace Database\Factories;

use App\Models\Simulado;
use App\Models\TentativaSimulado;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TentativaSimulado>
 */
class TentativaSimuladoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'simulado_id' => Simulado::factory(),
            'user_id' => User::factory(),
            'data_inicio' => now()->subMinutes(10),
            'data_fim' => now(),
            'acertos' => 0,
            'erros' => 0,
            'nota' => 0,
        ];
    }
}
