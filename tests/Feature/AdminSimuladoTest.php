<?php

use App\Models\Simulado;
use App\Models\User;

test('guests are redirected from simulados admin', function () {
    $this->get(route('admin.simulados.index'))
        ->assertRedirect(route('login'));
});

test('non admin users cannot list simulados admin', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('admin.simulados.index'))
        ->assertForbidden();
});

test('admin users can list simulados', function () {
    $this->actingAs(adminUser());

    $this->get(route('admin.simulados.index'))
        ->assertOk();
});

test('admin users can create a simulado with questions and answers', function () {
    $this->actingAs(adminUser());

    $response = $this->post(route('admin.simulados.store'), simuladoPayload());

    $simulado = Simulado::query()->with('perguntas.respostas')->first();

    expect($simulado)->not->toBeNull()
        ->and($simulado->perguntas)->toHaveCount(2)
        ->and($simulado->perguntas->first()->respostas)->toHaveCount(4)
        ->and($simulado->limite_tentativas_por_usuario)->toBe(2)
        ->and($simulado->perguntas->first()->respostas->where('correta', true))->toHaveCount(1);

    $response->assertRedirect(route('admin.simulados.show', $simulado));
    $this->assertModelExists($simulado);
});

test('simulado requires the configured amount of questions', function () {
    $this->actingAs(adminUser());

    $payload = simuladoPayload([
        'quantidade_perguntas' => 3,
    ]);

    $this->post(route('admin.simulados.store'), $payload)
        ->assertSessionHasErrors('perguntas');

    expect(Simulado::query()->count())->toBe(0);
});

test('each question requires the configured amount of answers', function () {
    $this->actingAs(adminUser());

    $payload = simuladoPayload([
        'quantidade_respostas_por_pergunta' => 5,
    ]);

    $this->post(route('admin.simulados.store'), $payload)
        ->assertSessionHasErrors('perguntas.0.respostas');

    expect(Simulado::query()->count())->toBe(0);
});

test('each question requires exactly one correct answer', function () {
    $this->actingAs(adminUser());

    $payload = simuladoPayload();
    unset($payload['perguntas'][0]['resposta_correta']);

    $this->post(route('admin.simulados.store'), $payload)
        ->assertSessionHasErrors('perguntas.0.resposta_correta');

    expect(Simulado::query()->count())->toBe(0);
});

test('admin users can update a simulado and replace its questions', function () {
    $this->actingAs(adminUser());

    $simulado = Simulado::factory()->create();
    $primeiraPergunta = $simulado->perguntas()->create([
        'enunciado' => 'Pergunta antiga 1',
        'explicacao' => null,
        'ordem' => 1,
    ]);
    $segundaPergunta = $simulado->perguntas()->create([
        'enunciado' => 'Pergunta antiga 2',
        'explicacao' => null,
        'ordem' => 2,
    ]);

    foreach ([$primeiraPergunta, $segundaPergunta] as $pergunta) {
        foreach (range(1, 4) as $ordem) {
            $pergunta->respostas()->create([
                'texto' => "Resposta antiga {$ordem}",
                'correta' => $ordem === 1,
                'ordem' => $ordem,
            ]);
        }
    }

    $payload = simuladoPayload([
        'nome' => 'Simulado atualizado',
        'quantidade_perguntas' => 1,
        'quantidade_respostas_por_pergunta' => 3,
        'perguntas' => [
            [
                'enunciado' => 'Nova pergunta',
                'explicacao' => 'Nova explicação',
                'resposta_correta' => 2,
                'respostas' => [
                    ['texto' => 'Alternativa A'],
                    ['texto' => 'Alternativa B'],
                    ['texto' => 'Alternativa C'],
                ],
            ],
        ],
    ]);

    $this->patch(route('admin.simulados.update', $simulado), $payload)
        ->assertRedirect(route('admin.simulados.show', $simulado));

    $simulado->refresh()->load('perguntas.respostas');

    expect($simulado->nome)->toBe('Simulado atualizado')
        ->and($simulado->limite_tentativas_por_usuario)->toBe(2)
        ->and($simulado->perguntas)->toHaveCount(1)
        ->and($simulado->perguntas->first()->respostas)->toHaveCount(3)
        ->and($simulado->perguntas->first()->respostas->firstWhere('ordem', 3)->correta)->toBeTrue();
});

/**
 * @param array<string, mixed> $overrides
 *
 * @return array<string, mixed>
 */
function simuladoPayload(array $overrides = []): array
{
    $payload = [
        'nome' => 'Simulado Laravel Básico',
        'assunto' => 'Laravel',
        'descricao' => 'Conceitos básicos do framework.',
        'quantidade_perguntas' => 2,
        'quantidade_respostas_por_pergunta' => 4,
        'limite_tentativas_por_usuario' => 2,
        'status' => 'rascunho',
        'perguntas' => [
            [
                'enunciado' => 'Qual comando cria uma migration no Laravel?',
                'explicacao' => 'O comando make:migration cria uma nova migration.',
                'resposta_correta' => 1,
                'respostas' => [
                    ['texto' => 'php artisan make:model'],
                    ['texto' => 'php artisan make:migration'],
                    ['texto' => 'php artisan serve'],
                    ['texto' => 'php artisan route:list'],
                ],
            ],
            [
                'enunciado' => 'Qual arquivo define as rotas web?',
                'explicacao' => 'As rotas web ficam em routes/web.php.',
                'resposta_correta' => 0,
                'respostas' => [
                    ['texto' => 'routes/web.php'],
                    ['texto' => 'app.php'],
                    ['texto' => 'composer.json'],
                    ['texto' => 'vite.config.ts'],
                ],
            ],
        ],
    ];

    return [...$payload, ...$overrides];
}
