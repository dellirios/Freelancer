<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo para representar a tabela pivô evento_itens
 * Relaciona eventos com itens extras necessários
 */
class EventoItem extends Model
{
    /**
     * Nome da tabela no banco de dados
     */
    protected $table = 'evento_itens';

    /**
     * Atributos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'evento_id',
        'item_id',
        'quantidade',
        'custo_unitario',
        'custo_total'
    ];

    /**
     * Casting de atributos
     */
    protected $casts = [
        'quantidade' => 'decimal:3',
        'custo_unitario' => 'decimal:2',
        'custo_total' => 'decimal:2'
    ];

    /**
     * Relacionamento: EventoItem pertence a um Evento
     * 
     * @return BelongsTo
     */
    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class, 'evento_id');
    }

    /**
     * Relacionamento: EventoItem pertence a um Item
     * 
     * @return BelongsTo
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    /**
     * Calcula automaticamente o custo total baseado na quantidade e custo unitário
     * 
     * @return void
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($eventoItem) {
            $eventoItem->custo_total = $eventoItem->quantidade * $eventoItem->custo_unitario;
        });
    }
}
