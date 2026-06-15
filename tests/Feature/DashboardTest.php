<?php

use App\Models\Simulado;
use App\Models\TentativaSimulado;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('isAdmin', false)
            ->where('usuario.metricas.tentativas_finalizadas', 0)
        );
});

test('authenticated users see available simulations and personal attempts', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $simulado = Simulado::factory()->publicado()->create([
        'nome' => 'Simulado publicado',
        'limite_tentativas_por_usuario' => 2,
    ]);

    TentativaSimulado::factory()->create([
        'simulado_id' => $simulado->id,
        'user_id' => $user->id,
        'acertos' => 1,
        'erros' => 1,
        'nota' => 5,
    ]);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('usuario.metricas.simulados_disponiveis', 1)
            ->where('usuario.metricas.tentativas_finalizadas', 1)
            ->where('usuario.simulados_disponiveis.0.nome', 'Simulado publicado')
            ->where('usuario.simulados_disponiveis.0.tentativas_restantes', 1)
            ->where('usuario.historico_recente.0.nota', '5.00')
        );
});

test('admin users see operational dashboard metrics', function () {
    $admin = adminUser();
    $this->actingAs($admin);

    Simulado::factory()->create([
        'created_at' => now()->subDay(),
    ]);
    $simulado = Simulado::factory()->publicado()->create([
        'nome' => 'Simulado administrativo',
        'created_at' => now(),
    ]);

    TentativaSimulado::factory()->create([
        'simulado_id' => $simulado->id,
        'user_id' => User::factory()->create()->id,
        'acertos' => 2,
        'erros' => 0,
        'nota' => 10,
    ]);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('isAdmin', true)
            ->where('admin.metricas.total_simulados', 2)
            ->where('admin.metricas.simulados_publicados', 1)
            ->where('admin.metricas.tentativas_finalizadas', 1)
            ->where('admin.simulados_recentes.0.nome', 'Simulado administrativo')
            ->where('admin.tentativas_recentes.0.nota', '10.00')
        );
});
