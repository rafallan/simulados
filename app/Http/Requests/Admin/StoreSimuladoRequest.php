<?php

namespace App\Http\Requests\Admin;

use App\SimuladoStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSimuladoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $quantidadePerguntas = max(1, (int) $this->input('quantidade_perguntas', 1));
        $quantidadeRespostas = min(5, max(3, (int) $this->input('quantidade_respostas_por_pergunta', 3)));

        return [
            'nome' => ['required', 'string', 'max:255'],
            'assunto' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'quantidade_perguntas' => ['required', 'integer', 'min:1'],
            'quantidade_respostas_por_pergunta' => ['required', 'integer', 'min:3', 'max:5'],
            'limite_tentativas_por_usuario' => ['required', 'integer', 'min:1', 'max:100'],
            'status' => ['required', Rule::enum(SimuladoStatus::class)],
            'perguntas' => ['required', 'array', 'size:'.$quantidadePerguntas],
            'perguntas.*.enunciado' => ['required', 'string'],
            'perguntas.*.explicacao' => ['nullable', 'string'],
            'perguntas.*.resposta_correta' => ['required', 'integer', 'min:0', 'max:'.($quantidadeRespostas - 1)],
            'perguntas.*.respostas' => ['required', 'array', 'size:'.$quantidadeRespostas],
            'perguntas.*.respostas.*.texto' => ['required', 'string'],
        ];
    }

    /**
     * @return array{
     *     nome: string,
     *     assunto: string,
     *     descricao?: string|null,
     *     quantidade_perguntas: int,
     *     quantidade_respostas_por_pergunta: int,
     *     limite_tentativas_por_usuario: int,
     *     status: string
     * }
     */
    public function simuladoAttributes(): array
    {
        $validated = $this->validated();

        return [
            'nome' => $validated['nome'],
            'assunto' => $validated['assunto'],
            'descricao' => $validated['descricao'] ?? null,
            'quantidade_perguntas' => (int) $validated['quantidade_perguntas'],
            'quantidade_respostas_por_pergunta' => (int) $validated['quantidade_respostas_por_pergunta'],
            'limite_tentativas_por_usuario' => (int) $validated['limite_tentativas_por_usuario'],
            'status' => $validated['status'],
        ];
    }

    /**
     * @return array<int, array{
     *     enunciado: string,
     *     explicacao: string|null,
     *     ordem: int,
     *     respostas: array<int, array{texto: string, correta: bool, ordem: int}>
     * }>
     */
    public function perguntasAttributes(): array
    {
        $validated = $this->validated();
        $perguntas = [];

        foreach (array_values($validated['perguntas']) as $perguntaIndex => $pergunta) {
            $respostaCorreta = (int) $pergunta['resposta_correta'];
            $respostas = [];

            foreach (array_values($pergunta['respostas']) as $respostaIndex => $resposta) {
                $respostas[] = [
                    'texto' => $resposta['texto'],
                    'correta' => $respostaIndex === $respostaCorreta,
                    'ordem' => $respostaIndex + 1,
                ];
            }

            $perguntas[] = [
                'enunciado' => $pergunta['enunciado'],
                'explicacao' => $pergunta['explicacao'] ?? null,
                'ordem' => $perguntaIndex + 1,
                'respostas' => $respostas,
            ];
        }

        return $perguntas;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'perguntas.size' => 'A quantidade de perguntas deve ser exatamente igual ao total definido no simulado.',
            'perguntas.*.respostas.size' => 'Cada pergunta deve ter exatamente a quantidade de respostas definida no simulado.',
            'perguntas.*.resposta_correta.required' => 'Selecione exatamente uma resposta correta para cada pergunta.',
        ];
    }
}
