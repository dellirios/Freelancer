<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

/**
 * Modelo para representar a lista de compras automática
 * Gerada quando não há estoque suficiente para um evento
 */
class ListaCompra extends Model
{
    /**
     * Nome da tabela no banco de dados
     */
    protected $table = 'lista_compras';

    /**
     * Atributos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'evento_id',
        'item_id',
        'quantidade_necessaria',
        'quantidade_estoque',
        'quantidade_comprar',
        'custo_unitario',
        'custo_total_compra',
        'status',
        'observacoes'
    ];

    /**
     * Casting de atributos
     */
    protected $casts = [
        'quantidade_necessaria' => 'decimal:3',
        'quantidade_estoque' => 'decimal:3',
        'quantidade_comprar' => 'decimal:3',
        'custo_unitario' => 'decimal:2',
        'custo_total_compra' => 'decimal:2'
    ];

    /**
     * Relacionamento: ListaCompra pertence a um Evento
     * 
     * @return BelongsTo
     */
    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class, 'evento_id');
    }

    /**
     * Relacionamento: ListaCompra pertence a um Item
     * 
     * @return BelongsTo
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    /**
     * Scope para buscar itens pendentes de compra
     * 
     * @param Builder $query
     * @return Builder
     */
    public function scopePendentes(Builder $query): Builder
    {
        return $query->where('status', 'pendente');
    }

    /**
     * Scope para buscar itens já comprados
     * 
     * @param Builder $query
     * @return Builder
     */
    public function scopeComprados(Builder $query): Builder
    {
        return $query->where('status', 'comprado');
    }

    /**
     * Calcula automaticamente o custo total da compra
     * 
     * @return void
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($listaCompra) {
            $listaCompra->custo_total_compra = $listaCompra->quantidade_comprar * $listaCompra->custo_unitario;
        });
    }

    /**
     * Marca o item como comprado
     * 
     * @return bool
     */
    public function marcarComoComprado(): bool
    {
        $this->status = 'comprado';
        return $this->save();
    }

    /**
     * Cancela a compra do item
     * 
     * @return bool
     */
    public function cancelarCompra(): bool
    {
        $this->status = 'cancelado';
        return $this->save();
    }
}
