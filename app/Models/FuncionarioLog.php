<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model para logs de funcionários
 * 
 * Registra todas as ações e mudanças relacionadas aos funcionários
 * no banco de dados para auditoria e rastreamento.
 * 
 * @property int $id
 * @property int $funcionario_id
 * @property string $acao
 * @property string|null $status_anterior
 * @property string|null $status_novo
 * @property array|null $detalhes
 * @property int|null $usuario_id
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\Funcionario $funcionario
 * @property-read \App\Models\User|null $usuario
 */
class FuncionarioLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'funcionario_id',
        'acao',
        'status_anterior',
        'status_novo',
        'detalhes',
        'usuario_id',
        'ip_address',
        'user_agent',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'detalhes' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relacionamento com o funcionário
     *
     * @return BelongsTo
     */
    public function funcionario(): BelongsTo
    {
        return $this->belongsTo(Funcionario::class);
    }

    /**
     * Relacionamento com o usuário que fez a alteração
     *
     * @return BelongsTo
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /**
     * Scope para filtrar por funcionário
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $funcionarioId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorFuncionario($query, int $funcionarioId)
    {
        return $query->where('funcionario_id', $funcionarioId);
    }

    /**
     * Scope para filtrar por ação
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $acao
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorAcao($query, string $acao)
    {
        return $query->where('acao', $acao);
    }

    /**
     * Scope para filtrar por período
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $dataInicio
     * @param string $dataFim
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorPeriodo($query, string $dataInicio, string $dataFim)
    {
        return $query->whereBetween('created_at', [$dataInicio, $dataFim]);
    }
}