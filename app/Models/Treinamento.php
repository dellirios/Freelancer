<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Model para gerenciamento de treinamentos
 * 
 * Representa os treinamentos disponíveis na empresa,
 * incluindo informações sobre carga horária, validade,
 * obrigatoriedade e materiais necessários.
 * 
 * @property int $id
 * @property string $nome
 * @property string $descricao
 * @property string $categoria
 * @property int $carga_horaria
 * @property int|null $validade_dias
 * @property bool $obrigatorio
 * @property string $instrutor
 * @property array $material_necessario
 * @property bool $certificado_emitido
 * @property bool $ativo
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Treinamento extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nome',
        'descricao',
        'categoria',
        'carga_horaria',
        'validade_dias',
        'obrigatorio',
        'instrutor',
        'material_necessario',
        'certificado_emitido',
        'ativo'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'material_necessario' => 'array',
        'obrigatorio' => 'boolean',
        'certificado_emitido' => 'boolean',
        'ativo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    /**
     * Relacionamento many-to-many com funcionários
     * 
     * Um treinamento pode ser realizado por vários funcionários
     * e um funcionário pode realizar vários treinamentos.
     * 
     * @return BelongsToMany
     */
    public function funcionarios(): BelongsToMany
    {
        return $this->belongsToMany(Funcionario::class, 'funcionario_treinamentos')
                    ->withPivot([
                        'data_realizacao',
                        'data_vencimento',
                        'status',
                        'nota',
                        'observacoes',
                        'certificado_path'
                    ])
                    ->withTimestamps();
    }

    /**
     * Scope para treinamentos ativos
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    /**
     * Scope para treinamentos obrigatórios
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeObrigatorios($query)
    {
        return $query->where('obrigatorio', true);
    }

    /**
     * Scope para filtrar por categoria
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
     * Verifica se o treinamento tem validade
     * 
     * @return bool
     */
    public function temValidade(): bool
    {
        return !is_null($this->validade_dias);
    }

    /**
     * Retorna a duração formatada do treinamento
     * 
     * @return string
     */
    public function getDuracaoFormatada(): string
    {
        if ($this->carga_horaria < 8) {
            return $this->carga_horaria . 'h';
        }
        
        $dias = intval($this->carga_horaria / 8);
        $horas = $this->carga_horaria % 8;
        
        $resultado = $dias . ' dia' . ($dias > 1 ? 's' : '');
        
        if ($horas > 0) {
            $resultado .= ' e ' . $horas . 'h';
        }
        
        return $resultado;
    }

    /**
     * Retorna as categorias disponíveis
     * 
     * @return array
     */
    public static function getCategorias(): array
    {
        return [
            'seguranca' => 'Segurança',
            'saude' => 'Saúde',
            'qualidade' => 'Qualidade',
            'meio_ambiente' => 'Meio Ambiente',
            'integracao' => 'Integração',
            'atendimento' => 'Atendimento',
            'tecnico' => 'Técnico',
            'outros' => 'Outros'
        ];
    }

    /**
     * Retorna o nome da categoria formatado
     * 
     * @return string
     */
    public function getCategoriaFormatada(): string
    {
        $categorias = self::getCategorias();
        return $categorias[$this->categoria] ?? $this->categoria;
    }
}