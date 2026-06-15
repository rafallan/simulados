<?php

use App\Models\Pergunta;
use App\Models\Resposta;
use App\Models\RespostaTentativaSimulado;
use App\Models\Simulado;
use App\Models\TentativaSimulado;
use App\Models\User;

test('guests are redirected from simulado answer page', function () {
    $simulado = simuladoPublicadoParaResposta();

    $this->get(route('simulados.responder', $simulado))
        ->assertRedirect(route('login'));
});

test('authenticated users can open a published simulado answer page', function () {
    $this->actingAs(User::factory()->create());

    $simulado = simuladoPublicadoParaResposta();

    $this->get(route('simulados.responder', $simulado))
        ->assertOk();
});

test('authenticated users can list published simulados', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    simuladoPublicadoParaResposta([
        'nome' => 'Simulado publicado',
        'limite_tentativas_por_usuario' => 2,
    ]);
    simuladoPublicadoParaResposta([
        'status' => 'rascunho',
    ]);

    $this->get(route('simulados.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('simulados/Index')
            ->where('simulados.data.0.nome', 'Simulado publicado')
            ->where('simulados.data.0.limite_tentativas_por_usuario', 2)
        );
});

test('draft simulados cannot be answered', function () {
    $this->actingAs(User::factory()->create());

    $simulado = simuladoPublicadoParaResposta(['status' => 'rascunho']);

    $this->get(route('simulados.responder', $simulado))
        ->assertNotFound();
});

test('users cannot answer more than the configured attempt limit', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $simulado = simuladoPublicadoParaResposta([
        'limite_tentativas_por_usuario' => 1,
    ]);
    $simulado->load('perguntas.respostas');

    TentativaSimulado::factory()->create([
        'simulado_id' => $simulado->id,
        'user_id' => $user->id,
    ]);

    $respostas = [];

    foreach ($simulado->perguntas as $pergunta) {
        $respostas[$pergunta->id] = $pergunta->respostas->first()->id;
    }

    $this->get(route('simulados.responder', $simulado))
        ->assertRedirect(route('simulados.index'));

    $this->post(route('simulados.responder.store', $simulado), [
        'data_inicio' => now()->subMinutes(5)->toISOString(),
        'respostas' => $respostas,
    ])->assertSessionHasErrors('respostas');

    expect(TentativaSimulado::query()->where('user_id', $user->id)->count())->toBe(1);
});

test('authenticated users can answer a simulado and store an attempt', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $simulado = simuladoPublicadoParaResposta();
    $simulado->load('perguntas.respostas');

    $respostas = [];

    foreach ($simulado->perguntas as $perguntaIndex => $pergunta) {
        $respostas[$pergunta->id] = $pergunta->respostas
            ->firstWhere('correta', $perguntaIndex === 0)
            ->id;
    }

    $response = $this->post(route('simulados.responder.store', $simulado), [
        'data_inicio' => now()->subMinutes(5)->toISOString(),
        'respostas' => $respostas,
    ]);

    $tentativa = TentativaSimulado::query()->first();

    expect($tentativa)->not->toBeNull()
        ->and($tentativa->user_id)->toBe($user->id)
        ->and($tentativa->simulado_id)->toBe($simulado->id)
        ->and($tentativa->acertos)->toBe(1)
        ->and($tentativa->erros)->toBe(1)
        ->and($tentativa->nota)->toBe('5.00')
        ->and(RespostaTentativaSimulado::query()->count())->toBe(2);

    $response->assertRedirect(route('simulados.responder', [
        'simulado' => $simulado,
        'tentativa' => $tentativa->id,
    ]));
});

test('authenticated users can review selected and correct answers on the answer route', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $simulado = simuladoPublicadoParaResposta();
    $simulado->load('perguntas.respostas');

    $tentativa = TentativaSimulado::factory()->create([
        'simulado_id' => $simulado->id,
        'user_id' => $user->id,
        'acertos' => 1,
        'erros' => 1,
        'nota' => 5,
    ]);

    foreach ($simulado->perguntas as $perguntaIndex => $pergunta) {
        $resposta = $pergunta->respostas->firstWhere('correta', $perguntaIndex === 0);

        RespostaTentativaSimulado::factory()->create([
            'tentativa_simulado_id' => $tentativa->id,
            'pergunta_id' => $pergunta->id,
            'resposta_id' => $resposta->id,
            'correta' => $resposta->correta,
        ]);
    }

    $this->get(route('simulados.responder', [
        'simulado' => $simulado,
        'tentativa' => $tentativa->id,
    ]))->assertOk();
});

test('all questions must be answered', function () {
    $this->actingAs(User::factory()->create());

    $simulado = simuladoPublicadoParaResposta();
    $simulado->load('perguntas.respostas');
    $pergunta = $simulado->perguntas->first();

    $this->post(route('simulados.responder.store', $simulado), [
        'data_inicio' => now()->subMinutes(5)->toISOString(),
        'respostas' => [
            $pergunta->id => $pergunta->respostas->first()->id,
        ],
    ])->assertSessionHasErrors('respostas');

    expect(TentativaSimulado::query()->count())->toBe(0);
});

test('answers must belong to their question', function () {
    $this->actingAs(User::factory()->create());

    $simulado = simuladoPublicadoParaResposta();
    $outroSimulado = simuladoPublicadoParaResposta();
    $simulado->load('perguntas.respostas');
    $outroSimulado->load('perguntas.respostas');

    $respostas = [];

    foreach ($simulado->perguntas as $pergunta) {
        $respostas[$pergunta->id] = $pergunta->respostas->first()->id;
    }

    $primeiraPergunta = $simulado->perguntas->first();
    $respostas[$primeiraPergunta->id] = $outroSimulado->perguntas->first()->respostas->first()->id;

    $this->post(route('simulados.responder.store', $simulado), [
        'data_inicio' => now()->subMinutes(5)->toISOString(),
        'respostas' => $respostas,
    ])->assertSessionHasErrors('respostas.'.$primeiraPergunta->id);

    expect(TentativaSimulado::query()->count())->toBe(0);
});

test('users cannot view another user attempt result', function () {
    $tentativa = TentativaSimulado::factory()->create([
        'user_id' => User::factory()->create()->id,
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('tentativas-simulado.show', $tentativa))
        ->assertForbidden();
});

/**
 * @param array<string, mixed> $overrides
 */
function simuladoPublicadoParaResposta(array $overrides = []): Simulado
{
    $simulado = Simulado::factory()->create([
        'quantidade_perguntas' => 2,
        'quantidade_respostas_por_pergunta' => 4,
        'status' => 'publicado',
        ...$overrides,
    ]);

    foreach (range(1, 2) as $perguntaOrdem) {
        $pergunta = Pergunta::factory()->create([
            'simulado_id' => $simulado->id,
            'ordem' => $perguntaOrdem,
        ]);

        foreach (range(1, 4) as $respostaOrdem) {
            Resposta::factory()->create([
                'pergunta_id' => $pergunta->id,
                'ordem' => $respostaOrdem,
                'correta' => $respostaOrdem === 1,
            ]);
        }
    }

    return $simulado;
}
