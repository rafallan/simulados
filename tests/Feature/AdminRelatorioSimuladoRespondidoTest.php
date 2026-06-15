<?php

use App\Models\Simulado;
use App\Models\TentativaSimulado;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected from answered simulations report', function () {
    $this->get(route('admin.relatorios.simulados-respondidos'))
        ->assertRedirect(route('login'));
});

test('admin users can view answered simulations report', function () {
    $user = User::factory()->create();
    $simulado = Simulado::factory()->create([
        'nome' => 'Simulado Laravel',
        'quantidade_perguntas' => 5,
    ]);

    TentativaSimulado::factory()->create([
        'simulado_id' => $simulado->id,
        'user_id' => $user->id,
        'acertos' => 4,
        'erros' => 1,
        'nota' => 8,
        'data_fim' => now(),
    ]);

    TentativaSimulado::factory()->create([
        'simulado_id' => $simulado->id,
        'user_id' => $user->id,
        'data_fim' => null,
    ]);

    $this->actingAs(adminUser())
        ->get(route('admin.relatorios.simulados-respondidos'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/relatorios/SimuladosRespondidos')
            ->where('metricas.total_tentativas', 1)
            ->where('metricas.usuarios', 1)
            ->where('tentativas.data.0.simulado.nome', 'Simulado Laravel')
            ->where('tentativas.data.0.usuario.email', $user->email)
            ->where('tentativas.data.0.acertos', 4)
            ->where('tentativas.data.0.erros', 1)
        );
});
