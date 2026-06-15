<?php

namespace Database\Factories;

use App\Models\Simulado;
use App\Models\Pergunta;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pergunta>
 */
class PerguntaFactory extends Factory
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
            'enunciado' => $this->faker->sentence().'? ',
            'explicacao' => $this->faker->optional()->paragraph(),
            'ordem' => 1,
        ];
    }
}
