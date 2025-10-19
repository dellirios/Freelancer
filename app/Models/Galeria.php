<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model para gerenciamento de galerias de imagens
 * 
 * Responsável por armazenar e gerenciar as imagens das galerias
 * organizadas por categorias (Cardápio, Consultoria, etc.)
 */
class Galeria extends Model
{
    /**
     * Campos que podem ser preenchidos em massa
     * 
     * @var array
     */
    protected $fillable = [
        'titulo',
        'descricao',
        'categoria',
        'imagem_path',
        'ordem',
        'ativo'
    ];

    /**
     * Campos que devem ser convertidos para tipos específicos
     * 
     * @var array
     */
    protected $casts = [
        'ativo' => 'boolean',
        'ordem' => 'integer'
    ];

    /**
     * Scope para buscar apenas galerias ativas
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAtivas($query)
    {
        return $query->where('ativo', true);
    }

    /**
     * Scope para buscar galerias por categoria
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $categoria
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    /**
     * Scope para ordenar por ordem definida
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOrdenadas($query)
    {
        return $query->orderBy('ordem', 'asc');
    }

    /**
     * Retorna a URL completa da imagem
     * 
     * @return string
     */
    public function getImagemUrlAttribute()
    {
        return asset($this->imagem_path);
    }
}
