<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model para gerenciamento de uniformes
 * 
 * Representa os diferentes tipos de uniformes disponíveis para os funcionários,
 * incluindo informações sobre tamanhos, cores, materiais e estoque.
 * 
 * @property int $id
 * @property string $nome
 * @property string|null $descricao
 * @property string $categoria
 * @property array $tamanhos_disponiveis
 * @property array $cores_disponiveis
 * @property string|null $material
 * @property string|null $instrucoes_lavagem
 * @property decimal $preco_unitario
 * @property string|null $fornecedor
 * @property int $estoque_minimo
 * @property bool $ativo
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Uniforme extends Model
{
    use HasFactory;

    /**
     * Campos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'nome',
        'descricao',
        'categoria',
        'tamanhos_disponiveis',
        'cores_disponiveis',
        'material',
        'instrucoes_lavagem',
        'preco_unitario',
        'fornecedor',
        'estoque_minimo',
        'ativo'
    ];

    /**
     * Conversão de tipos para os atributos
     */
    protected $casts = [
        'tamanhos_disponiveis' => 'array',
        'cores_disponiveis' => 'array',
        'preco_unitario' => 'float',
        'ativo' => 'boolean',
        'estoque_minimo' => 'integer'
    ];

    /**
     * Valores padrão para os atributos
     */
    protected $attributes = [
        'ativo' => true,
        'estoque_minimo' => 5
    ];

    /**
     * Relacionamento: Uniforme tem muitos registros de entrega
     */
    public function funcionarioUniformes(): HasMany
    {
        return $this->hasMany(FuncionarioUniformeEpi::class, 'uniforme_id');
    }

    /**
     * Scope para uniformes ativos
     */
    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    /**
     * Scope para busca por nome
     */
    public function scopeBuscarPorNome($query, $nome)
    {
        return $query->where('nome', 'like', "%{$nome}%");
    }

    /**
     * Scope para filtrar por categoria
     */
    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    /**
     * Accessor para formatar o preço unitário
     */
    public function getPrecoFormatadoAttribute()
    {
        return 'R$ ' . number_format($this->preco_unitario, 2, ',', '.');
    }

    /**
     * Retorna os tamanhos disponíveis como string
     */
    public function getTamanhosTextoAttribute(): string
    {
        if (empty($this->tamanhos_disponiveis)) {
            return 'Tamanho único';
        }
        
        return implode(', ', $this->tamanhos_disponiveis);
    }

    /**
     * Retorna as cores disponíveis como string
     */
    public function getCoresTextoAttribute(): string
    {
        if (empty($this->cores_disponiveis)) {
            return 'Cor única';
        }
        
        return implode(', ', $this->cores_disponiveis);
    }

    /**
     * Verifica se um tamanho está disponível
     */
    public function temTamanho($tamanho): bool
    {
        return in_array($tamanho, $this->tamanhos_disponiveis ?? []);
    }

    /**
     * Verifica se uma cor está disponível
     */
    public function temCor($cor): bool
    {
        return in_array($cor, $this->cores_disponiveis ?? []);
    }

    /**
     * Retorna uniformes entregues e não devolvidos
     */
    public function uniformesEmUso()
    {
        return $this->funcionarioUniformes()
            ->where('tipo_item', 'uniforme')
            ->where('status', 'entregue')
            ->whereNull('data_devolucao');
    }

    /**
     * Conta quantos uniformes estão em uso
     */
    public function getQuantidadeEmUsoAttribute(): int
    {
        return $this->uniformesEmUso()->count();
    }
}
