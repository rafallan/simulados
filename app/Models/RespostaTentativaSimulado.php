<?php

namespace App\Models;

use Database\Factories\RespostaTentativaSimuladoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $tentativa_simulado_id
 * @property int $pergunta_id
 * @property int $resposta_id
 * @property bool $correta
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['tentativa_simulado_id', 'pergunta_id', 'resposta_id', 'correta'])]
class RespostaTentativaSimulado extends Model
{
    /** @use HasFactory<RespostaTentativaSimuladoFactory> */
    use HasFactory;

    protected $table = 'respostas_tentativa_simulado';

    /**
     * @return BelongsTo<TentativaSimulado, $this>
     */
    public function tentativaSimulado(): BelongsTo
    {
        return $this->belongsTo(TentativaSimulado::class);
    }

    /**
     * @return BelongsTo<Pergunta, $this>
     */
    public function pergunta(): BelongsTo
    {
        return $this->belongsTo(Pergunta::class);
    }

    /**
     * @return BelongsTo<Resposta, $this>
     */
    public function resposta(): BelongsTo
    {
        return $this->belongsTo(Resposta::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'correta' => 'boolean',
        ];
    }
}
