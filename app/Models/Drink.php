<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model para gerenciamento de drinks
 * 
 * Responsável por armazenar e gerenciar os drinks da landing page
 * incluindo nome, descrição, preço e imagem
 */
class Drink extends Model
{
    /**
     * Campos que podem ser preenchidos em massa
     * 
     * @var array
     */
    protected $fillable = [
        'nome',
        'descricao',
        'preco',
        'imagem_path',
        'destaque',
        'ativo',
        'ordem'
    ];

    /**
     * Campos que devem ser convertidos para tipos específicos
     * 
     * @var array
     */
    protected $casts = [
        'preco' => 'decimal:2',
        'destaque' => 'boolean',
        'ativo' => 'boolean',
        'ordem' => 'integer'
    ];

    /**
     * Scope para buscar apenas drinks ativos
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    /**
     * Scope para buscar drinks em destaque
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDestaque($query)
    {
        return $query->where('destaque', true);
    }

    /**
     * Scope para ordenar por ordem definida
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOrdenados($query)
    {
        return $query->orderBy('ordem', 'asc');
    }

    /**
     * Retorna a URL completa da imagem
     * 
     * @return string|null
     */
    public function getImagemUrlAttribute()
    {
        return $this->imagem_path ? asset($this->imagem_path) : null;
    }

    /**
     * Retorna o preço formatado em reais
     * 
     * @return string
     */
    public function getPrecoFormatadoAttribute(): string
    {
        return 'R$ ' . number_format((float) $this->preco, 2, ',', '.');
    }
}