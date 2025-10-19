<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model MovimentacaoEstoque - Representa o histórico de movimentações de estoque
 * 
 * @property int $id
 * @property int $item_id
 * @property string $tipo
 * @property float $quantidade
 * @property int|null $referencia_evento_id
 * @property \Carbon\Carbon $data_movimentacao
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property Item $item
 * @property Evento|null $evento
 */
class MovimentacaoEstoque extends Model
{
    /**
     * Nome da tabela no banco de dados
     */
    protected $table = 'movimentacao_estoques';

    /**
     * Atributos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'item_id',
        'tipo',
        'quantidade',
        'referencia_evento_id',
        'data_movimentacao',
        'observacoes',
        'motivo',
        'fornecedor'
    ];

    /**
     * Casting de atributos para tipos específicos
     */
    protected $casts = [
        'quantidade' => 'decimal:2',
        'data_movimentacao' => 'datetime'
    ];

    /**
     * Relacionamento: MovimentacaoEstoque pertence a um item
     * 
     * @return BelongsTo
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Relacionamento: MovimentacaoEstoque pode pertencer a um evento
     * 
     * @return BelongsTo
     */
    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class, 'referencia_evento_id');
    }

    /**
     * Verifica se é uma movimentação de entrada
     * 
     * @return bool
     */
    public function isEntrada(): bool
    {
        return $this->tipo === 'entrada';
    }

    /**
     * Verifica se é uma movimentação de saída
     * 
     * @return bool
     */
    public function isSaida(): bool
    {
        return $this->tipo === 'saida';
    }

    /**
     * Scope para buscar movimentações de entrada
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeEntradas($query)
    {
        return $query->where('tipo', 'entrada');
    }

    /**
     * Scope para buscar movimentações de saída
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSaidas($query)
    {
        return $query->where('tipo', 'saida');
    }

    /**
     * Scope para buscar movimentações por período
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param \Carbon\Carbon|string $dataInicio
     * @param \Carbon\Carbon|string $dataFim
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorPeriodo($query, $dataInicio, $dataFim)
    {
        // Converter strings para objetos Carbon se necessário
        if (is_string($dataInicio)) {
            $dataInicio = \Carbon\Carbon::parse($dataInicio);
        }
        if (is_string($dataFim)) {
            $dataFim = \Carbon\Carbon::parse($dataFim);
        }
        
        return $query->whereBetween('data_movimentacao', [$dataInicio, $dataFim]);
    }

    /**
     * Scope para buscar movimentações relacionadas a eventos
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int|null $eventoId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeComEvento($query, $eventoId = null)
    {
        if ($eventoId) {
            return $query->where('referencia_evento_id', $eventoId);
        }
        return $query->whereNotNull('referencia_evento_id');
    }
}
