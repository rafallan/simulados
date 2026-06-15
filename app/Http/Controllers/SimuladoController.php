<?php

namespace App\Http\Controllers;

use App\Models\Simulado;
use App\SimuladoStatus;
use Inertia\Inertia;
use Inertia\Response;

class SimuladoController extends Controller
{
    public function index(): Response
    {
        $user = request()->user();

        return Inertia::render('simulados/Index', [
            'simulados' => Simulado::query()
                ->where('status', SimuladoStatus::Publicado)
                ->withCount('perguntas')
                ->withCount([
                    'tentativas as tentativas_usuario_count' => fn ($query) => $query->where('user_id', $user?->id),
                ])
                ->latest()
                ->paginate(10)
                ->withQueryString()
                ->through(fn (Simulado $simulado): array => [
                    'id' => $simulado->id,
                    'nome' => $simulado->nome,
                    'assunto' => $simulado->assunto,
                    'descricao' => $simulado->descricao,
                    'quantidade_perguntas' => $simulado->quantidade_perguntas,
                    'quantidade_respostas_por_pergunta' => $simulado->quantidade_respostas_por_pergunta,
                    'limite_tentativas_por_usuario' => $simulado->limite_tentativas_por_usuario,
                    'tentativas_usuario_count' => $simulado->tentativas_usuario_count,
                    'tentativas_restantes' => max(0, $simulado->limite_tentativas_por_usuario - $simulado->tentativas_usuario_count),
                    'perguntas_count' => $simulado->perguntas_count,
                ]),
        ]);
    }
}
