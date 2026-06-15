<?php

namespace Database\Factories;

use App\Models\Pergunta;
use App\Models\Resposta;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Resposta>
 */
class RespostaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pergunta_id' => Pergunta::factory(),
            'texto' => $this->faker->sentence(),
            'correta' => false,
            'ordem' => 1,
        ];
    }

    public function correta(): static
    {
        return $this->state(fn (): array => [
            'correta' => true,
        ]);
    }
}
