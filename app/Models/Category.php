<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Category
 * 
 * Representa as categorias que agrupam itens semelhantes.
 * 
 * @property int $id
 * @property string $nome
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Category extends Model
{
    /**
     * Nome da tabela associada ao model.
     */
    protected $table = 'categorias';

    /**
     * Atributos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'nome',
        'descricao',
    ];

    /**
     * Relacionamento: Uma categoria tem muitos itens.
     * 
     * @return HasMany
     */
    public function itens(): HasMany
    {
        return $this->hasMany(Item::class, 'categoria_id');
    }
}
