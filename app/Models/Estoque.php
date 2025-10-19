<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Estoque - Representa o controle de estoque dos itens
 * 
 * @property int $id
 * @property int $item_id
 * @property float $quantidade
 * @property float $estoque_minimo
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property Item $item
 */
class Estoque extends Model
{
    /**
     * Nome da tabela no banco de dados
     */
    protected $table = 'estoques';

    /**
     * Atributos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'item_id',
        'quantidade',
        'estoque_minimo'
    ];

    /**
     * Casting de atributos para tipos específicos
     */
    protected $casts = [
        'quantidade' => 'decimal:2',
        'estoque_minimo' => 'decimal:2'
    ];

    /**
     * Relacionamento: Estoque pertence a um item
     * 
     * @return BelongsTo
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Verifica se o estoque está abaixo do mínimo
     * 
     * @return bool
     */
    public function isAbaixoMinimo(): bool
    {
        return $this->quantidade < $this->estoque_minimo;
    }

    /**
     * Adiciona quantidade ao estoque
     * 
     * @param float $quantidade
     * @return bool
     */
    public function adicionarQuantidade(float $quantidade): bool
    {
        $this->quantidade += $quantidade;
        return $this->save();
    }

    /**
     * Remove quantidade do estoque
     * 
     * @param float $quantidade
     * @return bool
     */
    public function removerQuantidade(float $quantidade): bool
    {
        if ($this->quantidade >= $quantidade) {
            $this->quantidade -= $quantidade;
            return $this->save();
        }
        return false;
    }

    /**
     * Scope para buscar estoques abaixo do mínimo
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAbaixoMinimo($query)
    {
        return $query->whereRaw('quantidade <= estoque_minimo');
    }
}
