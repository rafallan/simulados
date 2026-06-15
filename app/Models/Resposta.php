<?php

namespace App\Models;

use Database\Factories\RespostaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $pergunta_id
 * @property string $texto
 * @property bool $correta
 * @property int $ordem
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['pergunta_id', 'texto', 'correta', 'ordem'])]
class Resposta extends Model
{
    /** @use HasFactory<RespostaFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Pergunta, $this>
     */
    public function pergunta(): BelongsTo
    {
        return $this->belongsTo(Pergunta::class);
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
            'ordem' => 'integer',
        ];
    }
}
