<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model para gerenciamento de avaliações de desempenho dos funcionários
 * 
 * Representa as avaliações periódicas de performance, competências
 * e desenvolvimento profissional dos funcionários.
 * 
 * @property int $id
 * @property int $funcionario_id
 * @property string $periodo
 * @property \Carbon\Carbon $data_avaliacao
 * @property float $nota_geral
 * @property float|null $pontualidade
 * @property float|null $qualidade_trabalho
 * @property float|null $relacionamento_equipe
 * @property float|null $iniciativa
 * @property float|null $conhecimento_tecnico
 * @property string|null $pontos_fortes
 * @property string|null $pontos_melhoria
 * @property string|null $metas_proximas
 * @property string|null $observacoes
 * @property int|null $avaliador_id
 * @property string $status
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Avaliacao extends Model
{
    use HasFactory;

    /**
     * Campos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'funcionario_id',
        'periodo',
        'data_avaliacao',
        'nota_geral',
        'pontualidade',
        'qualidade_trabalho',
        'relacionamento_equipe',
        'iniciativa',
        'conhecimento_tecnico',
        'pontos_fortes',
        'pontos_melhoria',
        'metas_proximas',
        'observacoes',
        'avaliador_id',
        'status'
    ];

    /**
     * Conversão de tipos para os atributos
     */
    protected $casts = [
        'data_avaliacao' => 'date',
        'nota_geral' => 'float',
        'pontualidade' => 'float',
        'qualidade_trabalho' => 'float',
        'relacionamento_equipe' => 'float',
        'iniciativa' => 'float',
        'conhecimento_tecnico' => 'float',
        'funcionario_id' => 'integer',
        'avaliador_id' => 'integer'
    ];

    /**
     * Valores padrão para os atributos
     */
    protected $attributes = [
        'status' => 'pendente'
    ];

    /**
     * Relacionamento: Uma avaliação pertence a um funcionário
     */
    public function funcionario(): BelongsTo
    {
        return $this->belongsTo(Funcionario::class);
    }

    /**
     * Relacionamento: Uma avaliação pode ter um avaliador (usuário)
     */
    public function avaliador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'avaliador_id');
    }

    /**
     * Verifica se a avaliação foi finalizada
     */
    public function estaFinalizada(): bool
    {
        return $this->status === 'finalizada';
    }

    /**
     * Calcula a média das notas específicas
     */
    public function getMediaNotasAttribute(): float
    {
        $notas = [
            $this->pontualidade,
            $this->qualidade_trabalho,
            $this->relacionamento_equipe,
            $this->iniciativa,
            $this->conhecimento_tecnico
        ];
        
        $notasValidas = array_filter($notas, fn($nota) => $nota !== null);
        
        return count($notasValidas) > 0 ? array_sum($notasValidas) / count($notasValidas) : 0;
    }

    /**
     * Verifica se o desempenho está acima da média
     */
    public function desempenhoAcimaMedia(): bool
    {
        return $this->nota_geral >= 7.0;
    }
}