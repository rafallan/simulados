<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSimuladoRequest;
use App\Http\Requests\Admin\UpdateSimuladoRequest;
use App\Models\Simulado;
use App\SimuladoStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class SimuladoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        return Inertia::render('admin/simulados/Index', [
            'simulados' => Simulado::query()
                ->withCount('perguntas')
                ->latest()
                ->paginate(10)
                ->withQueryString()
                ->through(fn (Simulado $simulado): array => [
                    'id' => $simulado->id,
                    'nome' => $simulado->nome,
                    'assunto' => $simulado->assunto,
                    'quantidade_perguntas' => $simulado->quantidade_perguntas,
                    'quantidade_respostas_por_pergunta' => $simulado->quantidade_respostas_por_pergunta,
                    'limite_tentativas_por_usuario' => $simulado->limite_tentativas_por_usuario,
                    'status' => $simulado->status->value,
                    'status_label' => $simulado->status->label(),
                    'perguntas_count' => $simulado->perguntas_count,
                    'created_at' => $simulado->created_at?->format('d/m/Y H:i'),
                ]),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('admin/simulados/Create', [
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSimuladoRequest $request): RedirectResponse
    {
        $simulado = DB::transaction(function () use ($request): Simulado {
            $simulado = Simulado::create($request->simuladoAttributes());

            $this->syncPerguntas($simulado, $request->perguntasAttributes());

            return $simulado;
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Simulado criado.')]);

        return to_route('admin.simulados.show', $simulado);
    }

    /**
     * Display the specified resource.
     */
    public function show(Simulado $simulado): Response
    {
        return Inertia::render('admin/simulados/Show', [
            'simulado' => $this->simuladoPayload($simulado->load('perguntas.respostas')),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Simulado $simulado): Response
    {
        return Inertia::render('admin/simulados/Edit', [
            'simulado' => $this->simuladoPayload($simulado->load('perguntas.respostas')),
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSimuladoRequest $request, Simulado $simulado): RedirectResponse
    {
        DB::transaction(function () use ($request, $simulado): void {
            $simulado->update($request->simuladoAttributes());

            $this->syncPerguntas($simulado, $request->perguntasAttributes());
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Simulado atualizado.')]);

        return to_route('admin.simulados.show', $simulado);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Simulado $simulado): RedirectResponse
    {
        $simulado->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Simulado excluído.')]);

        return to_route('admin.simulados.index');
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    private function statusOptions(): array
    {
        return collect(SimuladoStatus::cases())
            ->map(fn (SimuladoStatus $status): array => [
                'value' => $status->value,
                'label' => $status->label(),
            ])
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function simuladoPayload(Simulado $simulado): array
    {
        $perguntas = [];

        foreach ($simulado->perguntas as $pergunta) {
            $respostas = [];
            $respostaCorreta = 0;

            foreach ($pergunta->respostas as $respostaIndex => $resposta) {
                if ($resposta->correta) {
                    $respostaCorreta = $respostaIndex;
                }

                $respostas[] = [
                    'id' => $resposta->id,
                    'texto' => $resposta->texto,
                    'correta' => $resposta->correta,
                    'ordem' => $resposta->ordem,
                ];
            }

            $perguntas[] = [
                'id' => $pergunta->id,
                'enunciado' => $pergunta->enunciado,
                'explicacao' => $pergunta->explicacao,
                'ordem' => $pergunta->ordem,
                'resposta_correta' => $respostaCorreta,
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
            'status' => $simulado->status->value,
            'status_label' => $simulado->status->label(),
            'created_at' => $simulado->created_at?->format('d/m/Y H:i'),
            'updated_at' => $simulado->updated_at?->format('d/m/Y H:i'),
            'perguntas' => $perguntas,
        ];
    }

    /**
     * @param array<int, array{
     *     enunciado: string,
     *     explicacao: string|null,
     *     ordem: int,
     *     respostas: array<int, array{texto: string, correta: bool, ordem: int}>
     * }> $perguntas
     */
    private function syncPerguntas(Simulado $simulado, array $perguntas): void
    {
        $simulado->perguntas()->delete();

        foreach ($perguntas as $perguntaAttributes) {
            $respostas = $perguntaAttributes['respostas'];
            unset($perguntaAttributes['respostas']);

            $pergunta = $simulado->perguntas()->create($perguntaAttributes);
            $pergunta->respostas()->createMany($respostas);
        }
    }
}
