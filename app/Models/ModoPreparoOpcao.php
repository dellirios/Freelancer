<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model para gerenciar opções dos modos de preparo dos itens.
 * Representa as opções específicas que um modo de preparo pode ter.
 */
class ModoPreparoOpcao extends Model
{
    use HasFactory;

    /**
     * Atributos que podem ser preenchidos em massa.
     * 
     * @var array<int, string>
     */
    protected $fillable = [
        'modo_preparo_id',
        'opcao',
        'descricao',
        'ativo',
        'quantidade_estoque',
    ];

    /**
     * Nome da tabela no banco de dados.
     * 
     * @var string
     */
    protected $table = 'modo_preparo_opcoes';

    /**
     * Relacionamento com o modo de preparo pai.
     * Uma opção pertence a um modo de preparo.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function modoPreparo()
    {
        return $this->belongsTo(ModoPreparo::class);
    }

    /**
     * Relacionamento many-to-many com itens através da tabela pivot.
     * Uma opção de modo de preparo pode estar associada a múltiplos itens.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function itens()
    {
        return $this->belongsToMany(Item::class, 'item_modo_preparo_opcoes', 'modo_preparo_opcao_id', 'item_id');
    }
}
