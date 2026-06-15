<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TentativaSimulado;
use Inertia\Inertia;
use Inertia\Response;

class RelatorioSimuladoRespondidoController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(): Response
    {
        $tentativasQuery = TentativaSimulado::query()
            ->whereNotNull('data_fim');

        return Inertia::render('admin/relatorios/SimuladosRespondidos', [
            'metricas' => [
                'total_tentativas' => (clone $tentativasQuery)->count(),
                'usuarios' => (clone $tentativasQuery)->distinct('user_id')->count('user_id'),
                'media_nota' => number_format((float) (clone $tentativasQuery)->avg('nota'), 2, ',', '.'),
            ],
            'tentativas' => $tentativasQuery
                ->with(['simulado', 'user'])
                ->latest('data_fim')
                ->paginate(15)
                ->withQueryString()
                ->through(fn (TentativaSimulado $tentativa): array => [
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
                ]),
        ]);
    }
}
