<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Evento - Representa os eventos do sistema
 * 
 * @property int $id
 * @property string $nome
 * @property \Carbon\Carbon $data_evento
 * @property int $duracao_horas
 * @property int $numero_participantes
 * @property int $numero_pessoas
 * @property int $numero_convidados
 * @property string|null $local
 * @property string $status
 * @property string|null $observacoes
 * @property float|null $orcamento_total
 * @property float|null $orcamento_estimado
 * @property float|null $custo_total_real
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * 
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Coquetel[] $coqueteis
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\MovimentacaoEstoque[] $movimentacoesEstoque
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Item[] $itensExtras
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\EventoItem[] $eventoItens
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Item[] $itens
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Funcionario[] $funcionarios
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\ListaCompra[] $listaCompras
 * 
 * @method static \Illuminate\Database\Eloquent\Builder futuros()
 * @method static \Illuminate\Database\Eloquent\Builder comStatus(string $status)
 */
class Evento extends Model
{
    /**
     * Nome da tabela no banco de dados
     */
    protected $table = 'eventos';

    /**
     * Atributos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'nome',
        'data_evento',
        'duracao_horas',
        'numero_participantes',
        'local',
        'status',
        'observacoes',
        'orcamento_estimado',
        'custo_total_real',
        'orcamento_total'
    ];

    /**
     * Casting de atributos para tipos específicos
     */
    protected $casts = [
        'data_evento' => 'datetime',
        'duracao_horas' => 'integer',
        'numero_participantes' => 'integer',
        'orcamento_total' => 'decimal:2',
        'orcamento_estimado' => 'decimal:2',
        'custo_total_real' => 'decimal:2'
    ];

    /**
     * Relacionamento: Evento pode ter muitos coquetéis através da tabela pivô
     * 
     * @return BelongsToMany
     */
    public function coqueteis(): BelongsToMany
    {
        return $this->belongsToMany(
            Coquetel::class,
            'coquetel_evento',
            'evento_id',
            'coquetel_id'
        )->withPivot('quantidade_coquetel');
    }

    /**
     * Relacionamento: Evento pode ter muitas movimentações de estoque
     * 
     * @return HasMany
     */
    public function movimentacoesEstoque(): HasMany
    {
        return $this->hasMany(MovimentacaoEstoque::class, 'referencia_evento_id');
    }

    /**
     * Relacionamento: Evento pode ter muitos itens extras através da tabela pivô
     * 
     * @return BelongsToMany
     */
    public function itensExtras(): BelongsToMany
    {
        return $this->belongsToMany(
            Item::class,
            'evento_itens',
            'evento_id',
            'item_id'
        )->withPivot('quantidade', 'custo_unitario', 'custo_total');
    }

    /**
     * Relacionamento: Evento pode ter muitos funcionários através da tabela pivô
     * 
     * @return BelongsToMany
     */
    public function funcionarios(): BelongsToMany
    {
        return $this->belongsToMany(
            Funcionario::class,
            'funcionario_eventos',
            'evento_id',
            'funcionario_id'
        )->withPivot(
            'funcao_no_evento',
            'horario_entrada',
            'horario_saida',
            'horas_trabalhadas',
            'valor_pago',
            'forma_pagamento_evento',
            'status_participacao',
            'observacoes'
        );
    }

    /**
     * Relacionamento: Evento pode ter muitos itens na lista de compras
     * 
     * @return HasMany
     */
    public function listaCompras(): HasMany
    {
        return $this->hasMany(ListaCompra::class, 'evento_id');
    }

    /**
     * Relacionamento: Evento pode ter muitos EventoItens (tabela pivô)
     * 
     * @return HasMany
     */
    public function eventoItens(): HasMany
    {
        return $this->hasMany(EventoItem::class, 'evento_id');
    }

    /**
     * Accessor para itens - alias para o relacionamento itensExtras
     * Usado em relatórios para manter compatibilidade
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getItensAttribute()
    {
        return $this->itensExtras;
    }

    /**
     * Calcula o custo total do evento baseado nos coquetéis
     * 
     * @return float
     */
    public function calcularCustoTotal(): float
    {
        return $this->coqueteis->sum(function ($coquetel) {
            return $coquetel->calcularCustoTotal() * $coquetel->pivot->quantidade_coquetel;
        });
    }
    
    /**
     * Calcula o custo total real do evento incluindo funcionários e itens extras
     * 
     * @return float
     */
    public function calcularCustoTotalReal(): float
    {
        $custoCoqueteis = $this->calcularCustoTotal();
        
        // Custo dos funcionários
        $custoFuncionarios = $this->funcionarios->sum('pivot.valor_pago') ?? 0;
        
        // Custo dos itens extras
        $custoItensExtras = $this->itensExtras->sum('pivot.custo_total') ?? 0;
        
        return $custoCoqueteis + $custoFuncionarios + $custoItensExtras;
    }
    
    /**
     * Calcula apenas o custo dos funcionários do evento
     * 
     * @return float
     */
    public function calcularCustoFuncionarios(): float
    {
        return $this->funcionarios->sum('pivot.valor_pago') ?? 0;
    }
    
    /**
     * Calcula apenas o custo dos itens extras do evento
     * 
     * @return float
     */
    public function calcularCustoItensExtras(): float
    {
        return $this->itensExtras->sum('pivot.custo_total') ?? 0;
    }

    /**
     * Accessor para numero_pessoas - retorna o numero_participantes
     * 
     * @return int|null
     */
    public function getNumeroPessoasAttribute(): ?int
    {
        return $this->numero_participantes;
    }

    /**
     * Accessor para numero_convidados - retorna o numero_participantes
     * Mantém compatibilidade com código legado que usa numero_convidados
     * 
     * @return int|null
     */
    public function getNumeroConvidadosAttribute(): ?int
    {
        return $this->numero_participantes;
    }

    /**
     * Verifica se o evento já passou
     * 
     * @return bool
     */
    public function jaPassou(): bool
    {
        return $this->data_evento->isPast();
    }

    /**
     * Scope para buscar eventos futuros
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFuturos($query)
    {
        return $query->where('data_evento', '>', now());
    }

    /**
     * Scope para buscar eventos por status
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $status
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeComStatus($query, string $status)
    {
        return $query->where('status', $status);
    }
}
