<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

/**
 * Model para controle de uniformes e EPIs entregues aos funcionários
 * 
 * Registra todas as entregas e devoluções de uniformes e EPIs,
 * mantendo histórico completo e rastreabilidade.
 * 
 * @property int $id
 * @property int $funcionario_id
 * @property string $tipo_item
 * @property int|null $uniforme_id
 * @property int|null $epi_id
 * @property string|null $tamanho
 * @property string|null $cor
 * @property int $quantidade
 * @property \Carbon\Carbon $data_entrega
 * @property \Carbon\Carbon|null $data_devolucao
 * @property \Carbon\Carbon|null $data_vencimento
 * @property string $status
 * @property string|null $observacoes
 * @property string $entregue_por
 * @property string|null $recebido_por
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class FuncionarioUniformeEpi extends Model
{
    use HasFactory;

    /**
     * Nome da tabela
     */
    protected $table = 'funcionario_uniformes_epis';

    /**
     * Campos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'funcionario_id',
        'tipo_item',
        'uniforme_id',
        'epi_id',
        'tamanho',
        'cor',
        'quantidade',
        'data_entrega',
        'data_devolucao',
        'data_vencimento',
        'status',
        'observacoes',
        'entregue_por',
        'recebido_por'
    ];

    /**
     * Conversão de tipos para os atributos
     */
    protected $casts = [
        'data_entrega' => 'date',
        'data_devolucao' => 'date',
        'data_vencimento' => 'date',
        'quantidade' => 'integer'
    ];

    /**
     * Valores padrão para os atributos
     */
    protected $attributes = [
        'quantidade' => 1,
        'status' => 'entregue'
    ];

    /**
     * Relacionamento: Pertence a um funcionário
     */
    public function funcionario(): BelongsTo
    {
        return $this->belongsTo(Funcionario::class);
    }

    /**
     * Relacionamento: Pertence a um uniforme (quando aplicável)
     */
    public function uniforme(): BelongsTo
    {
        return $this->belongsTo(Uniforme::class);
    }

    /**
     * Relacionamento: Pertence a um EPI (quando aplicável)
     */
    public function epi(): BelongsTo
    {
        return $this->belongsTo(Epi::class);
    }

    /**
     * Scope para itens entregues
     */
    public function scopeEntregues($query)
    {
        return $query->where('status', 'entregue');
    }

    /**
     * Scope para itens devolvidos
     */
    public function scopeDevolvidos($query)
    {
        return $query->where('status', 'devolvido');
    }

    /**
     * Scope para uniformes
     */
    public function scopeUniformes($query)
    {
        return $query->where('tipo_item', 'uniforme');
    }

    /**
     * Scope para EPIs
     */
    public function scopeEpis($query)
    {
        return $query->where('tipo_item', 'epi');
    }

    /**
     * Scope para itens em uso (entregues e não devolvidos)
     */
    public function scopeEmUso($query)
    {
        return $query->where('status', 'entregue')
                    ->whereNull('data_devolucao');
    }

    /**
     * Scope para itens vencidos ou próximos do vencimento
     */
    public function scopeVencendo($query, $dias = 30)
    {
        return $query->whereNotNull('data_vencimento')
                    ->where('data_vencimento', '<=', now()->addDays($dias))
                    ->where('status', 'entregue');
    }

    /**
     * Verifica se o item está em uso
     */
    public function estaEmUso(): bool
    {
        return $this->status === 'entregue' && $this->data_devolucao === null;
    }

    /**
     * Verifica se o item foi devolvido
     */
    public function foiDevolvido(): bool
    {
        return $this->status === 'devolvido' && $this->data_devolucao !== null;
    }

    /**
     * Verifica se o item está vencido
     */
    public function estaVencido(): bool
    {
        if (!$this->data_vencimento) {
            return false;
        }
        
        return $this->data_vencimento->isPast();
    }

    /**
     * Verifica se o item está próximo do vencimento
     */
    public function estaVencendo($dias = 30): bool
    {
        if (!$this->data_vencimento) {
            return false;
        }
        
        return $this->data_vencimento->diffInDays(now()) <= $dias && !$this->estaVencido();
    }

    /**
     * Retorna o nome do item (uniforme ou EPI)
     */
    public function getNomeItemAttribute(): string
    {
        if ($this->tipo_item === 'uniforme' && $this->uniforme) {
            return $this->uniforme->nome;
        }
        
        if ($this->tipo_item === 'epi' && $this->epi) {
            return $this->epi->nome;
        }
        
        return 'Item não identificado';
    }

    /**
     * Retorna a descrição completa do item
     */
    public function getDescricaoCompletaAttribute(): string
    {
        $descricao = $this->nome_item;
        
        if ($this->tamanho) {
            $descricao .= ' - Tamanho: ' . $this->tamanho;
        }
        
        if ($this->cor) {
            $descricao .= ' - Cor: ' . $this->cor;
        }
        
        if ($this->quantidade > 1) {
            $descricao .= ' - Qtd: ' . $this->quantidade;
        }
        
        return $descricao;
    }

    /**
     * Retorna o status formatado para exibição
     */
    public function getStatusFormatadoAttribute(): string
    {
        switch ($this->status) {
            case 'entregue':
                if ($this->estaVencido()) {
                    return 'Vencido';
                }
                if ($this->estaVencendo()) {
                    return 'Vencendo';
                }
                return 'Em uso';
            case 'devolvido':
                return 'Devolvido';
            case 'perdido':
                return 'Perdido';
            case 'danificado':
                return 'Danificado';
            default:
                return ucfirst($this->status);
        }
    }

    /**
     * Retorna a cor do status para UI
     */
    public function getCorStatusAttribute(): string
    {
        if ($this->estaVencido()) {
            return 'red';
        }
        
        if ($this->estaVencendo()) {
            return 'yellow';
        }
        
        switch ($this->status) {
            case 'entregue':
                return 'green';
            case 'devolvido':
                return 'blue';
            case 'perdido':
            case 'danificado':
                return 'red';
            default:
                return 'gray';
        }
    }

    /**
     * Registra a devolução do item
     */
    public function registrarDevolucao($recebidoPor, $observacoes = null)
    {
        $this->update([
            'status' => 'devolvido',
            'data_devolucao' => now(),
            'recebido_por' => $recebidoPor,
            'observacoes' => $observacoes ? $this->observacoes . "\n" . $observacoes : $this->observacoes
        ]);
    }

    /**
     * Boot method para validações
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            // Validar que apenas um tipo de item seja preenchido
            if (($model->uniforme_id && $model->epi_id) || (!$model->uniforme_id && !$model->epi_id)) {
                throw new \InvalidArgumentException('Deve ser especificado apenas um tipo de item: uniforme OU EPI.');
            }
        });
    }
}
