<?php

namespace App\Http\Requests;

use App\Models\Resposta;
use App\Models\Simulado;
use App\SimuladoStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ResponderSimuladoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $simulado = $this->route('simulado');

        return $this->user() !== null
            && $simulado instanceof Simulado
            && $simulado->status === SimuladoStatus::Publicado;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $simulado = $this->simulado();

        return [
            'data_inicio' => ['required', 'date'],
            'respostas' => ['required', 'array', 'size:'.$simulado->quantidade_perguntas],
            'respostas.*' => ['required', 'integer', Rule::exists((new Resposta)->getTable(), 'id')],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $simulado = $this->simulado();

                if (! $simulado instanceof Simulado) {
                    return;
                }

                $simulado->loadMissing('perguntas.respostas');

                $tentativasRealizadas = $simulado->tentativas()
                    ->where('user_id', $this->user()?->id)
                    ->count();

                if ($tentativasRealizadas >= $simulado->limite_tentativas_por_usuario) {
                    $validator->errors()->add('respostas', 'Você atingiu o limite de respostas para este simulado.');

                    return;
                }

                $respostas = $this->respostasSelecionadas();
                $perguntaIds = $simulado->perguntas->pluck('id')->map(fn (int $id): string => (string) $id)->sort()->values()->all();
                $respostaPerguntaIds = collect(array_keys($respostas))->map(fn (int|string $id): string => (string) $id)->sort()->values()->all();

                if ($perguntaIds !== $respostaPerguntaIds) {
                    $validator->errors()->add('respostas', 'Responda todas as perguntas deste simulado.');

                    return;
                }

                $respostasValidas = [];

                foreach ($simulado->perguntas as $pergunta) {
                    foreach ($pergunta->respostas as $resposta) {
                        $respostasValidas[$resposta->id] = $pergunta->id;
                    }
                }

                foreach ($respostas as $perguntaId => $respostaId) {
                    if (($respostasValidas[$respostaId] ?? null) !== (int) $perguntaId) {
                        $validator->errors()->add('respostas.'.$perguntaId, 'A resposta selecionada não pertence a esta pergunta.');
                    }
                }
            },
        ];
    }

    public function dataInicio(): Carbon
    {
        return Carbon::parse($this->validated('data_inicio'));
    }

    /**
     * @return array<int, int>
     */
    public function respostasSelecionadas(): array
    {
        $respostas = $this->input('respostas', []);
        $selecionadas = [];

        foreach ($respostas as $perguntaId => $respostaId) {
            $selecionadas[(int) $perguntaId] = (int) $respostaId;
        }

        return $selecionadas;
    }

    private function simulado(): ?Simulado
    {
        $simulado = $this->route('simulado');

        return $simulado instanceof Simulado ? $simulado : null;
    }
}
