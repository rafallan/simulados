<?php

namespace App\Models;

use Database\Factories\TentativaSimuladoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $simulado_id
 * @property int $user_id
 * @property Carbon $data_inicio
 * @property Carbon|null $data_fim
 * @property int $acertos
 * @property int $erros
 * @property string $nota
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['simulado_id', 'user_id', 'data_inicio', 'data_fim', 'acertos', 'erros', 'nota'])]
class TentativaSimulado extends Model
{
    /** @use HasFactory<TentativaSimuladoFactory> */
    use HasFactory;

    protected $table = 'tentativas_simulado';

    /**
     * @return BelongsTo<Simulado, $this>
     */
    public function simulado(): BelongsTo
    {
        return $this->belongsTo(Simulado::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<RespostaTentativaSimulado, $this>
     */
    public function respostas(): HasMany
    {
        return $this->hasMany(RespostaTentativaSimulado::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data_inicio' => 'datetime',
            'data_fim' => 'datetime',
            'acertos' => 'integer',
            'erros' => 'integer',
            'nota' => 'decimal:2',
        ];
    }
}
