<?php

namespace App\Http\Controllers;

use App\Models\Simulado;
use App\Models\TentativaSimulado;
use App\Models\User;
use App\SimuladoStatus;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        /** @var User $user */
        $user = $request->user();
        $isAdmin = $user->hasRole('Admin');

        return Inertia::render('Dashboard', [
            'isAdmin' => $isAdmin,
            'admin' => $isAdmin ? $this->adminPayload() : null,
            'usuario' => $this->usuarioPayload($user),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function adminPayload(): array
    {
        $tentativasFinalizadas = TentativaSimulado::query()
            ->whereNotNull('data_fim');

        return [
            'metricas' => [
                'total_simulados' => Simulado::query()->count(),
                'simulados_publicados' => Simulado::query()
                    ->where('status', SimuladoStatus::Publicado)
                    ->count(),
                'tentativas_finalizadas' => (clone $tentativasFinalizadas)->count(),
                'media_geral' => $this->formatarNota((float) (clone $tentativasFinalizadas)->avg('nota')),
                'usuarios' => User::query()->count(),
            ],
            'simulados_recentes' => Simulado::query()
                ->withCount('perguntas')
                ->latest()
                ->limit(5)
                ->get()
                ->map(fn (Simulado $simulado): array => [
                    'id' => $simulado->id,
                    'nome' => $simulado->nome,
                    'assunto' => $simulado->assunto,
                    'status' => $simulado->status->value,
                    'status_label' => $simulado->status->label(),
                    'perguntas_count' => $simulado->perguntas_count,
                    'limite_tentativas_por_usuario' => $simulado->limite_tentativas_por_usuario,
                    'created_at' => $simulado->created_at?->format('d/m/Y H:i'),
                ])
                ->all(),
            'tentativas_recentes' => TentativaSimulado::query()
                ->whereNotNull('data_fim')
                ->with(['simulado:id,nome,assunto,quantidade_perguntas', 'user:id,name,email'])
                ->latest('data_fim')
                ->limit(5)
                ->get()
                ->map(fn (TentativaSimulado $tentativa): array => [
                    'id' => $tentativa->id,
                    'simulado' => [
                        'id' => $tentativa->simulado->id,
                        'nome' => $tentativa->simulado->nome,
                        'assunto' => $tentativa->simulado->assunto,
                        'quantidade_perguntas' => $tentativa->simulado->quantidade_perguntas,
                    ],
                    'usuario' => [
                        'id' => $tentativa->user->id,
                        'name' => $tentativa->user->name,
                        'email' => $tentativa->user->email,
                    ],
                    'acertos' => $tentativa->acertos,
                    'erros' => $tentativa->erros,
                    'nota' => $tentativa->nota,
                    'respondido_em' => $tentativa->data_fim?->format('d/m/Y H:i'),
                ])
                ->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function usuarioPayload(User $user): array
    {
        $tentativasFinalizadas = TentativaSimulado::query()
            ->whereBelongsTo($user)
            ->whereNotNull('data_fim');

        return [
            'metricas' => [
                'simulados_disponiveis' => Simulado::query()
                    ->where('status', SimuladoStatus::Publicado)
                    ->count(),
                'tentativas_finalizadas' => (clone $tentativasFinalizadas)->count(),
                'melhor_nota' => $this->formatarNota((float) (clone $tentativasFinalizadas)->max('nota')),
                'media_pessoal' => $this->formatarNota((float) (clone $tentativasFinalizadas)->avg('nota')),
            ],
            'simulados_disponiveis' => Simulado::query()
                ->where('status', SimuladoStatus::Publicado)
                ->withCount('perguntas')
                ->withCount([
                    'tentativas as tentativas_usuario_count' => fn ($query) => $query->where('user_id', $user->id),
                ])
                ->latest()
                ->limit(5)
                ->get()
                ->map(fn (Simulado $simulado): array => [
                    'id' => $simulado->id,
                    'nome' => $simulado->nome,
                    'assunto' => $simulado->assunto,
                    'descricao' => $simulado->descricao,
                    'perguntas_count' => $simulado->perguntas_count,
                    'limite_tentativas_por_usuario' => $simulado->limite_tentativas_por_usuario,
                    'tentativas_usuario_count' => $simulado->tentativas_usuario_count,
                    'tentativas_restantes' => max(0, $simulado->limite_tentativas_por_usuario - $simulado->tentativas_usuario_count),
                ])
                ->all(),
            'historico_recente' => TentativaSimulado::query()
                ->whereBelongsTo($user)
                ->whereNotNull('data_fim')
                ->with('simulado:id,nome,assunto,quantidade_perguntas')
                ->latest('data_fim')
                ->limit(5)
                ->get()
                ->map(fn (TentativaSimulado $tentativa): array => [
                    'id' => $tentativa->id,
                    'simulado' => [
                        'id' => $tentativa->simulado->id,
                        'nome' => $tentativa->simulado->nome,
                        'assunto' => $tentativa->simulado->assunto,
                        'quantidade_perguntas' => $tentativa->simulado->quantidade_perguntas,
                    ],
                    'acertos' => $tentativa->acertos,
                    'erros' => $tentativa->erros,
                    'nota' => $tentativa->nota,
                    'respondido_em' => $tentativa->data_fim?->format('d/m/Y H:i'),
                ])
                ->all(),
        ];
    }

    private function formatarNota(float $nota): string
    {
        return number_format($nota, 2, ',', '.');
    }
}
