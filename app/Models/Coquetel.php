<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Coquetel - Representa as receitas de coquetéis
 * 
 * @property int $id
 * @property string $nome
 * @property string|null $descricao
 * @property string|null $instrucoes_preparo
 * @property int|null $modo_preparo_id
 * @property string|null $modo_preparo
 * @property string|null $tempo_preparo
 * @property int|null $rendimento
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * 
 * // Propriedades de relacionamento pivot
 * @property \Illuminate\Database\Eloquent\Relations\Pivot|null $pivot
 * 
 * // Propriedades calculadas (accessors)
 * @property-read float $custo_total Custo total calculado baseado nos ingredientes
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Item[] $ingredientes Alias para o relacionamento itens
 * 
 * // Relacionamentos
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Item[] $itens
 * @property-read \App\Models\ModoPreparo|null $modoPreparo
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Evento[] $eventos
 */
class Coquetel extends Model
{
    /**
     * Nome da tabela no banco de dados
     */
    protected $table = 'coqueteis';

    /**
     * Atributos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'nome',
        'descricao',
        'instrucoes_preparo',
        'modo_preparo_id'
    ];

    /**
     * Atributos que devem ser anexados à representação do modelo
     */
    protected $appends = [
        'custo_total'
    ];

    /**
     * Define o nome do parâmetro da rota para model binding
     * 
     * @return string
     */
    public function getRouteKeyName(): string
    {
        return 'id';
    }

    /**
     * Relacionamento: Coquetel pode ter muitos itens através da tabela pivô
     * 
     * @return BelongsToMany
     */
    public function itens(): BelongsToMany
    {
        return $this->belongsToMany(
            Item::class,
            'coquetel_item',
            'coquetel_id',
            'item_id'
        )->withPivot('quantidade');
    }

    /**
     * Relacionamento: Coquetel pertence a um modo de preparo
     * 
     * @return BelongsTo
     */
    public function modoPreparo(): BelongsTo
    {
        return $this->belongsTo(ModoPreparo::class);
    }

    /**
     * Relacionamento: Coquetel pode estar em muitos eventos através da tabela pivô
     * 
     * @return BelongsToMany
     */
    public function eventos(): BelongsToMany
    {
        return $this->belongsToMany(
            Evento::class,
            'coquetel_evento',
            'coquetel_id',
            'evento_id'
        )->withPivot('quantidade_coquetel');
    }

    /**
     * Accessor para ingredientes - alias para o relacionamento itens
     * Usado em views e relatórios para manter compatibilidade
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getIngredientesAttribute()
    {
        return $this->itens;
    }

    /**
     * Accessor para custo_total - usado pelo $appends
     * 
     * @return float
     */
    public function getCustoTotalAttribute(): float
    {
        return $this->calcularCustoTotal();
    }

    /**
     * Calcula o custo total do coquetel baseado nos ingredientes
     * 
     * @return float
     */
    public function calcularCustoTotal(): float
    {
        return $this->itens->sum(function ($item) {
            return $item->custo_por_unidade * $item->pivot->quantidade;
        });
    }
}
