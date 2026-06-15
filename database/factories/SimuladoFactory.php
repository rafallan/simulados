<?php

namespace Database\Factories;

use App\Models\Simulado;
use App\SimuladoStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Simulado>
 */
class SimuladoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => 'Simulado '.$this->faker->sentence(3),
            'assunto' => $this->faker->word(),
            'descricao' => $this->faker->optional()->paragraph(),
            'quantidade_perguntas' => 2,
            'quantidade_respostas_por_pergunta' => 4,
            'limite_tentativas_por_usuario' => 1,
            'status' => SimuladoStatus::Rascunho->value,
        ];
    }

    public function publicado(): static
    {
        return $this->state(fn (): array => [
            'status' => SimuladoStatus::Publicado->value,
        ]);
    }
}
