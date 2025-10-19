<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

/**
 * Model para gerenciamento de funcionários
 * 
 * Representa os funcionários da empresa com dados pessoais, profissionais,
 * bancários e relacionamentos com cargos, treinamentos, ocorrências, etc.
 * 
 * @property int $id
 * @property int $cargo_id
 * @property string $nome_completo
 * @property string $cpf
 * @property string $rg
 * @property string $email
 * @property string|null $telefone
 * @property string|null $celular
 * @property string|null $endereco
 * @property string|null $cidade
 * @property string|null $estado
 * @property string|null $cep
 * @property \Carbon\Carbon|null $data_nascimento
 * @property string|null $estado_civil
 * @property string|null $nome_mae
 * @property string|null $nome_pai
 * @property \Carbon\Carbon $data_admissao
 * @property \Carbon\Carbon|null $data_demissao
 * @property float $salario_atual
 * @property string $status
 * @property string|null $observacoes
 * @property string|null $banco
 * @property string|null $agencia
 * @property string|null $conta
 * @property string|null $pix
 * @property string $tempo_empresa
 * @property float $valor_base
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Funcionario extends Model
{
    use HasFactory;

    /**
     * Campos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'cargo_id',
        'nome_completo',
        'email',
        'password',
        'foto_perfil',
        'telefone_principal',
        'telefones_adicionais',
        'endereco_rua',
        'endereco_numero',
        'endereco_complemento',
        'endereco_bairro',
        'endereco_cidade',
        'endereco_estado',
        'endereco_cep',
        'cpf',
        'rg',
        'rg_orgao_emissor',
        'banco_nome',
        'banco_agencia',
        'banco_conta',
        'banco_tipo_conta',
        'pix_chave',
        'data_admissao',
        'data_nascimento',
        'status',
        'vinculo_empregaticio',
        'forma_pagamento',
        'valor_base',
        'adicionais_pagamento',
        'permissoes_sistema',
        'pode_acessar_sistema'
    ];

    /**
     * Conversão de tipos para os atributos
     */
    protected $casts = [
        'data_nascimento' => 'date',
        'data_admissao' => 'date',
        'valor_base' => 'decimal:2',
        'telefones_adicionais' => 'array',
        'adicionais_pagamento' => 'array',
        'permissoes_sistema' => 'array',
        'pode_acessar_sistema' => 'boolean',
        'email_verified_at' => 'datetime',
        'ultimo_acesso' => 'datetime'
    ];

    /**
     * Valores padrão para os atributos
     */
    protected $attributes = [
        'status' => 'ativo'
    ];

    /**
     * Relacionamento: Funcionário pertence a um cargo
     */
    public function cargo(): BelongsTo
    {
        return $this->belongsTo(Cargo::class);
    }

    /**
     * Relacionamento: Funcionário tem muitos treinamentos (many-to-many)
     */
    public function treinamentos()
    {
        return $this->belongsToMany(Treinamento::class, 'funcionario_treinamentos')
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
     * Relacionamento: Funcionário tem muitas ocorrências
     */
    public function ocorrencias(): HasMany
    {
        return $this->hasMany(Ocorrencia::class);
    }

    /**
     * Relacionamento: Funcionário tem muitas avaliações
     */
    public function avaliacoes(): HasMany
    {
        return $this->hasMany(Avaliacao::class);
    }

    /**
     * Relacionamento: Funcionário tem muitos uniformes/EPIs
     */
    public function uniformesEpis(): HasMany
    {
        return $this->hasMany(FuncionarioUniformeEpi::class);
    }

    /**
     * Relacionamento: Uniformes do funcionário através da tabela pivot
     */
    public function uniformes()
    {
        return $this->belongsToMany(Uniforme::class, 'funcionario_uniformes_epis', 'funcionario_id', 'uniforme_id')
                    ->wherePivot('tipo_item', 'uniforme')
                    ->withPivot(['data_entrega', 'data_devolucao', 'status', 'observacoes_entrega', 'observacoes_devolucao'])
                    ->withTimestamps();
    }

    /**
     * Relacionamento: EPIs do funcionário através da tabela pivot
     */
    public function epis()
    {
        return $this->belongsToMany(Epi::class, 'funcionario_uniformes_epis', 'funcionario_id', 'epi_id')
                    ->wherePivot('tipo_item', 'epi')
                    ->withPivot(['data_entrega', 'data_devolucao', 'status', 'observacoes_entrega', 'observacoes_devolucao'])
                    ->withTimestamps();
    }

    /**
     * Relacionamento: Eventos do funcionário
     */
    public function funcionarioEventos(): HasMany
    {
        return $this->hasMany(FuncionarioEvento::class);
    }

    /**
     * Scope para funcionários ativos
     */
    public function scopeAtivos($query)
    {
        return $query->where('status', 'ativo');
    }

    /**
     * Scope para busca por nome
     */
    public function scopeBuscarPorNome($query, $nome)
    {
        return $query->where('nome_completo', 'like', "%{$nome}%");
    }

    /**
     * Scope para funcionários por cargo
     */
    public function scopePorCargo($query, $cargoId)
    {
        return $query->where('cargo_id', $cargoId);
    }

    /**
     * Accessor para obter o salário atual como float
     */
    public function getSalarioAtualAttribute()
    {
        return (float) $this->valor_base;
    }

    /**
     * Accessor para formatar o salário atual
     */
    public function getSalarioFormatadoAttribute()
    {
        return 'R$ ' . number_format($this->salario_atual, 2, ',', '.');
    }

    /**
     * Accessor para calcular a idade
     */
    public function getIdadeAttribute()
    {
        if (!$this->data_nascimento) {
            return null;
        }
        
        return $this->data_nascimento->age;
    }

    /**
     * Accessor para calcular tempo de empresa
     */
    public function getTempoEmpresaAttribute()
    {
        $dataFim = $this->data_demissao ?? now();
        return $this->data_admissao->diffForHumans($dataFim, true);
    }

    /**
     * Accessor para nome resumido (primeiro e último nome)
     */
    public function getNomeResumoAttribute()
    {
        $nomes = explode(' ', $this->nome_completo);
        if (count($nomes) <= 2) {
            return $this->nome_completo;
        }
        
        return $nomes[0] . ' ' . end($nomes);
    }

    /**
     * Verifica se o funcionário está ativo
     */
    public function estaAtivo(): bool
    {
        return $this->status === 'ativo';
    }

    /**
     * Verifica se o funcionário foi desligado
     */
    public function foiDesligado(): bool
    {
        return $this->status === 'desligado' && $this->data_demissao !== null;
    }

    /**
     * Retorna os uniformes ativos do funcionário
     */
    public function uniformesAtivos()
    {
        return $this->uniformesEpis()
            ->where('tipo_item', 'uniforme')
            ->where('status', 'entregue')
            ->whereNull('data_devolucao');
    }

    /**
     * Retorna os EPIs ativos do funcionário
     */
    public function episAtivos()
    {
        return $this->uniformesEpis()
            ->where('tipo_item', 'epi')
            ->where('status', 'entregue')
            ->whereNull('data_devolucao');
    }

    /**
     * Retorna as ocorrências por tipo
     */
    public function ocorrenciasPorTipo($tipo)
    {
        return $this->ocorrencias()->where('tipo', $tipo);
    }

    /**
     * Formatar CPF para exibição
     */
    public function getCpfFormatadoAttribute()
    {
        return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $this->cpf);
    }

    /**
     * Formatar telefone para exibição
     */
    public function getTelefoneFormatadoAttribute()
    {
        if (!$this->telefone) return null;
        
        return preg_replace('/(\d{2})(\d{4,5})(\d{4})/', '($1) $2-$3', $this->telefone);
    }

    /**
     * Formatar celular para exibição
     */
    public function getCelularFormatadoAttribute()
    {
        if (!$this->celular) return null;
        
        return preg_replace('/(\d{2})(\d{4,5})(\d{4})/', '($1) $2-$3', $this->celular);
    }
}
