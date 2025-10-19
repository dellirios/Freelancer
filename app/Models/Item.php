<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Item - Representa os itens/ingredientes do sistema
 * 
 * @property int $id
 * @property string $nome
 * @property string|null $descricao
 * @property string $unidade_medida
 * @property float $custo_por_unidade
 * @property float|null $preco_unitario
 * @property int $categoria_id
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * 
 * // Propriedades de relacionamento pivot (many-to-many)
 * @property \Illuminate\Database\Eloquent\Relations\Pivot $pivot
 * @property float $pivot->quantidade - Quantidade do item no relacionamento
 * @property float $pivot->custo_unitario - Custo unitário no relacionamento
 * @property float $pivot->custo_total - Custo total no relacionamento
 * 
 * // Relacionamentos
 * @property-read \App\Models\Category $categoria
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Coquetel[] $coqueteis
 * @property-read \App\Models\Estoque|null $estoque
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\MovimentacaoEstoque[] $movimentacoesEstoque
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Evento[] $eventos
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\ListaCompra[] $listaCompras
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\ModoPreparoOpcao[] $modosPreparoOpcoes
 */
class Item extends Model
{
    /**
     * Nome da tabela no banco de dados
     */
    protected $table = 'itens';

    /**
     * Atributos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'nome',
        'descricao',
        'unidade_medida',
        'custo_por_unidade',
        'categoria_id'
    ];

    /**
     * Casting de atributos para tipos específicos
     */
    protected $casts = [
        'custo_por_unidade' => 'decimal:2'
    ];

    /**
     * Accessor para preco_unitario - alias para custo_por_unidade
     * Usado em relatórios para manter compatibilidade
     * 
     * @return float
     */
    public function getPrecoUnitarioAttribute(): float
    {
        return $this->custo_por_unidade;
    }

    /**
     * Accessor para estoque_atual - retorna a quantidade atual em estoque
     * Usado em relatórios para verificar disponibilidade
     * 
     * @return float
     */
    public function getEstoqueAtualAttribute(): float
    {
        return $this->estoque ? $this->estoque->quantidade : 0;
    }

    /**
     * Relacionamento: Item pertence a uma Categoria
     * 
     * @return BelongsTo
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'categoria_id');
    }

    /**
     * Relacionamento: Item pode ter muitos modos de preparo através da tabela pivô
     * 
     * @return BelongsToMany
     */
    public function modosPreparoOpcoes(): BelongsToMany
    {
        return $this->belongsToMany(
            ModoPreparoOpcao::class,
            'item_modo_preparo_opcoes',
            'item_id',
            'modo_preparo_opcao_id'
        );
    }

    /**
     * Relacionamento: Item pode estar em muitos coquetéis através da tabela pivô
     * 
     * @return BelongsToMany
     */
    public function coqueteis(): BelongsToMany
    {
        return $this->belongsToMany(
            Coquetel::class,
            'coquetel_item',
            'item_id',
            'coquetel_id'
        )->withPivot('quantidade');
    }

    /**
     * Relacionamento: Item tem um estoque
     * 
     * @return HasOne
     */
    public function estoque(): HasOne
    {
        return $this->hasOne(Estoque::class);
    }

    /**
     * Relacionamento: Item pode ter muitas movimentações de estoque
     * 
     * @return HasMany
     */
    public function movimentacoesEstoque(): HasMany
    {
        return $this->hasMany(MovimentacaoEstoque::class);
    }

    /**
     * Relacionamento: Item pode estar em muitos eventos através da tabela pivô evento_itens
     * 
     * @return BelongsToMany
     */
    public function eventos(): BelongsToMany
    {
        return $this->belongsToMany(
            Evento::class,
            'evento_itens',
            'item_id',
            'evento_id'
        )->withPivot('quantidade', 'custo_unitario', 'custo_total');
    }

    /**
     * Relacionamento: Item pode ter muitas entradas na lista de compras
     * 
     * @return HasMany
     */
    public function listaCompras(): HasMany
    {
        return $this->hasMany(ListaCompra::class, 'item_id');
    }
}
