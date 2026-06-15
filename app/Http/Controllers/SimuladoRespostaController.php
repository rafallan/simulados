<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResponderSimuladoRequest;
use App\Models\Resposta;
use App\Models\RespostaTentativaSimulado;
use App\Models\Simulado;
use App\Models\TentativaSimulado;
use App\SimuladoStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class SimuladoRespostaController extends Controller
{
    public function create(Request $request, Simulado $simulado): Response|RedirectResponse
    {
        abort_unless($simulado->status === SimuladoStatus::Publicado, 404);

        $tentativa = $this->tentativaParaCorrecao($request, $simulado);

        if ($tentativa === null && $this->limiteAtingido($request, $simulado)) {
            Inertia::flash('toast', ['type' => 'warning', 'message' => __('Você atingiu o limite de respostas para este simulado.')]);

            return to_route('simulados.index');
        }

        return Inertia::render('simulados/Responder', [
            'simulado' => $this->simuladoPayload($simulado->load('perguntas.respostas'), $tentativa),
            'dataInicio' => now()->toISOString(),
            'resultado' => $tentativa === null ? null : $this->resultadoPayload($tentativa),
        ]);
    }

    public function store(ResponderSimuladoRequest $request, Simulado $simulado): RedirectResponse
    {
        $simulado->load('perguntas.respostas');

        $tentativa = DB::transaction(function () use ($request, $simulado): TentativaSimulado {
            $tentativasRealizadas = TentativaSimulado::query()
                ->whereBelongsTo($simulado)
                ->where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->count();

            if ($tentativasRealizadas >= $simulado->limite_tentativas_por_usuario) {
                throw ValidationException::withMessages([
                    'respostas' => __('Você atingiu o limite de respostas para este simulado.'),
                ]);
            }

            $respostasSelecionadas = $request->respostasSelecionadas();
            $respostas = Resposta::query()
                ->whereIn('id', array_values($respostasSelecionadas))
                ->get()
                ->keyBy('id');

            $acertos = $respostas->where('correta', true)->count();

            $totalPerguntas = $simulado->perguntas->count();
            $erros = $totalPerguntas - $acertos;
            $nota = $totalPerguntas > 0 ? round(($acertos / $totalPerguntas) * 10, 2) : 0;

            $tentativa = TentativaSimulado::create([
                'simulado_id' => $simulado->id,
                'user_id' => $request->user()->id,
                'data_inicio' => $request->dataInicio(),
                'data_fim' => now(),
                'acertos' => $acertos,
                'erros' => $erros,
                'nota' => $nota,
            ]);

            foreach ($respostasSelecionadas as $perguntaId => $respostaId) {
                $tentativa->respostas()->create([
                    'pergunta_id' => $perguntaId,
                    'resposta_id' => $respostaId,
                    'correta' => (bool) $respostas->get($respostaId)?->correta,
                ]);
            }

            return $tentativa;
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Simulado respondido.')]);

        return to_route('simulados.responder', [
            'simulado' => $simulado,
            'tentativa' => $tentativa->id,
        ]);
    }

    public function show(TentativaSimulado $tentativaSimulado): Response
    {
        abort_unless($tentativaSimulado->user_id === request()->user()?->id, 403);

        $tentativaSimulado->load('simulado');

        return Inertia::render('simulados/Resultado', [
            'tentativa' => [
                'id' => $tentativaSimulado->id,
                'simulado' => [
                    'id' => $tentativaSimulado->simulado->id,
                    'nome' => $tentativaSimulado->simulado->nome,
                    'assunto' => $tentativaSimulado->simulado->assunto,
                ],
                'data_inicio' => $tentativaSimulado->data_inicio->format('d/m/Y H:i'),
                'data_fim' => $tentativaSimulado->data_fim?->format('d/m/Y H:i'),
                'acertos' => $tentativaSimulado->acertos,
                'erros' => $tentativaSimulado->erros,
                'nota' => $tentativaSimulado->nota,
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function simuladoPayload(Simulado $simulado, ?TentativaSimulado $tentativa = null): array
    {
        $perguntas = [];
        $tentativasRealizadas = $simulado->tentativas()
            ->where('user_id', request()->user()?->id)
            ->count();
        $respostasDaTentativa = $tentativa
            ? $tentativa->respostas->keyBy('pergunta_id')
            : collect();

        foreach ($simulado->perguntas as $pergunta) {
            $respostas = [];
            $respostaDaTentativa = $respostasDaTentativa->get($pergunta->id);

            foreach ($pergunta->respostas as $resposta) {
                $respostas[] = [
                    'id' => $resposta->id,
                    'texto' => $resposta->texto,
                    'ordem' => $resposta->ordem,
                    'correta' => $tentativa === null ? null : $resposta->correta,
                    'selecionada' => $tentativa === null ? false : $respostaDaTentativa?->resposta_id === $resposta->id,
                ];
            }

            $perguntas[] = [
                'id' => $pergunta->id,
                'enunciado' => $pergunta->enunciado,
                'explicacao' => $tentativa === null ? null : $pergunta->explicacao,
                'ordem' => $pergunta->ordem,
                'acertou' => $tentativa === null ? null : (bool) $respostaDaTentativa?->correta,
                'resposta_selecionada_id' => $respostaDaTentativa?->resposta_id,
                'respostas' => $respostas,
            ];
        }

        return [
            'id' => $simulado->id,
            'nome' => $simulado->nome,
            'assunto' => $simulado->assunto,
            'descricao' => $simulado->descricao,
            'quantidade_perguntas' => $simulado->quantidade_perguntas,
            'quantidade_respostas_por_pergunta' => $simulado->quantidade_respostas_por_pergunta,
            'limite_tentativas_por_usuario' => $simulado->limite_tentativas_por_usuario,
            'tentativas_usuario_count' => $tentativasRealizadas,
            'tentativas_restantes' => max(0, $simulado->limite_tentativas_por_usuario - $tentativasRealizadas),
            'perguntas' => $perguntas,
        ];
    }

    private function tentativaParaCorrecao(Request $request, Simulado $simulado): ?TentativaSimulado
    {
        $tentativaId = $request->integer('tentativa');

        if ($tentativaId < 1) {
            return null;
        }

        $tentativa = TentativaSimulado::query()
            ->whereKey($tentativaId)
            ->whereBelongsTo($simulado)
            ->where('user_id', $request->user()?->id)
            ->with('respostas')
            ->firstOrFail();

        return $tentativa;
    }

    private function limiteAtingido(Request $request, Simulado $simulado): bool
    {
        return $simulado->tentativas()
            ->where('user_id', $request->user()?->id)
            ->count() >= $simulado->limite_tentativas_por_usuario;
    }

    /**
     * @return array<string, mixed>
     */
    private function resultadoPayload(TentativaSimulado $tentativa): array
    {
        return [
            'id' => $tentativa->id,
            'acertos' => $tentativa->acertos,
            'erros' => $tentativa->erros,
            'nota' => $tentativa->nota,
            'data_inicio' => $tentativa->data_inicio->format('d/m/Y H:i'),
            'data_fim' => $tentativa->data_fim?->format('d/m/Y H:i'),
        ];
    }
}
