<?php

namespace Database\Factories;

use App\Models\Pergunta;
use App\Models\Resposta;
use App\Models\RespostaTentativaSimulado;
use App\Models\TentativaSimulado;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RespostaTentativaSimulado>
 */
class RespostaTentativaSimuladoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tentativa_simulado_id' => TentativaSimulado::factory(),
            'pergunta_id' => Pergunta::factory(),
            'resposta_id' => Resposta::factory(),
            'correta' => false,
        ];
    }
}
