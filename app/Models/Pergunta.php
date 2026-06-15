<?php

namespace App\Models;

use Database\Factories\PerguntaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $simulado_id
 * @property string $enunciado
 * @property string|null $explicacao
 * @property int $ordem
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['simulado_id', 'enunciado', 'explicacao', 'ordem'])]
class Pergunta extends Model
{
    /** @use HasFactory<PerguntaFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Simulado, $this>
     */
    public function simulado(): BelongsTo
    {
        return $this->belongsTo(Simulado::class);
    }

    /**
     * @return HasMany<Resposta, $this>
     */
    public function respostas(): HasMany
    {
        return $this->hasMany(Resposta::class)->orderBy('ordem');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ordem' => 'integer',
        ];
    }
}
