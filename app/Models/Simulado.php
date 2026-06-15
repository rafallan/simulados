<?php

namespace App\Models;

use App\SimuladoStatus;
use Database\Factories\SimuladoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $nome
 * @property string $assunto
 * @property string|null $descricao
 * @property int $quantidade_perguntas
 * @property int $quantidade_respostas_por_pergunta
 * @property int $limite_tentativas_por_usuario
 * @property SimuladoStatus $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['nome', 'assunto', 'descricao', 'quantidade_perguntas', 'quantidade_respostas_por_pergunta', 'limite_tentativas_por_usuario', 'status'])]
class Simulado extends Model
{
    /** @use HasFactory<SimuladoFactory> */
    use HasFactory;

    protected $attributes = [
        'limite_tentativas_por_usuario' => 1,
        'status' => SimuladoStatus::Rascunho->value,
    ];

    /**
     * @return HasMany<Pergunta, $this>
     */
    public function perguntas(): HasMany
    {
        return $this->hasMany(Pergunta::class)->orderBy('ordem');
    }

    /**
     * @return HasMany<TentativaSimulado, $this>
     */
    public function tentativas(): HasMany
    {
        return $this->hasMany(TentativaSimulado::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantidade_perguntas' => 'integer',
            'quantidade_respostas_por_pergunta' => 'integer',
            'limite_tentativas_por_usuario' => 'integer',
            'status' => SimuladoStatus::class,
        ];
    }
}
