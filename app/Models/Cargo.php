<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model para gerenciamento de cargos/funções dos funcionários
 * 
 * Representa as diferentes categorias de trabalho como Barman, Garçom, etc.
 * com suas respectivas configurações de uniformes, EPIs e salários.
 * 
 * @property int $id
 * @property string $nome
 * @property string|null $descricao
 * @property string|null $uniforme_padrao
 * @property int $quantidade_uniformes
 * @property array|null $epis_necessarios
 * @property float $salario_base
 * @property string $nivel_acesso
 * @property bool $ativo
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property-read string $salario_formatado
 * @property-read string $epis_necessarios_texto
 */
class Cargo extends Model
{
    use HasFactory;

    /**
     * Campos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'nome',
        'descricao',
        'uniforme_padrao',
        'quantidade_uniformes',
        'epis_necessarios',
        'salario_base',
        'nivel_acesso',
        'ativo'
    ];

    /**
     * Conversão de tipos para os atributos
     */
    protected $casts = [
        'epis_necessarios' => 'array',
        'salario_base' => 'float',
        'ativo' => 'boolean',
        'quantidade_uniformes' => 'integer'
    ];

    /**
     * Valores padrão para os atributos
     */
    protected $attributes = [
        'ativo' => true,
        'quantidade_uniformes' => 2,
        'nivel_acesso' => 'funcionario'
    ];

    /**
     * Relacionamento: Um cargo tem muitos funcionários
     */
    public function funcionarios(): HasMany
    {
        return $this->hasMany(Funcionario::class);
    }

    /**
     * Relacionamento: Funcionários ativos do cargo
     */
    public function funcionariosAtivos(): HasMany
    {
        return $this->hasMany(Funcionario::class)->where('status', 'ativo');
    }

    /**
     * Scope para cargos ativos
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
     * Accessor para formatar o salário base
     */
    public function getSalarioFormatadoAttribute()
    {
        return 'R$ ' . number_format((float) $this->salario_base, 2, ',', '.');
    }

    /**
     * Verifica se o cargo requer EPIs
     */
    public function requerEpis(): bool
    {
        return !empty($this->epis_necessarios);
    }

    /**
     * Retorna a lista de EPIs necessários como string
     */
    public function getEpisNecessariosTextoAttribute(): string
    {
        if (empty($this->epis_necessarios)) {
            return 'Nenhum EPI necessário';
        }
        
        return implode(', ', $this->epis_necessarios);
    }
}
