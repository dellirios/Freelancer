<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model para gerenciar modos de preparo dos itens.
 * Representa os diferentes modos de preparo que podem ser atribuídos aos itens do sistema.
 */
class ModoPreparo extends Model
{
    use HasFactory;

    /**
     * Atributos que podem ser preenchidos em massa.
     * 
     * @var array<int, string>
     */
    protected $fillable = [
        'nome',
        'descricao',
        'ativo'
    ];

    /**
     * Nome da tabela no banco de dados.
     * 
     * @var string
     */
    protected $table = 'modos_preparo';

    /**
     * Relacionamento com as opções dos modos de preparo.
     * Um modo de preparo pode ter múltiplas opções.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function opcoes()
    {
        return $this->hasMany(ModoPreparoOpcao::class);
    }
}
