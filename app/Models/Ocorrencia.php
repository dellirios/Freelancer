<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model para gerenciamento de ocorrências dos funcionários
 * 
 * Representa eventos ou situações relacionadas aos funcionários como
 * advertências, elogios, faltas, atrasos, acidentes de trabalho, etc.
 * 
 * @property int $id
 * @property int $funcionario_id
 * @property string $tipo
 * @property string $titulo
 * @property string|null $descricao
 * @property \Carbon\Carbon $data_ocorrencia
 * @property string $gravidade
 * @property string|null $medidas_tomadas
 * @property string $status
 * @property int|null $responsavel_id
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Ocorrencia extends Model
{
    use HasFactory;

    /**
     * Campos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'funcionario_id',
        'tipo',
        'titulo',
        'descricao',
        'data_ocorrencia',
        'gravidade',
        'medidas_tomadas',
        'status',
        'responsavel_id',
        'registrado_por'
    ];

    /**
     * Conversão de tipos para os atributos
     */
    protected $casts = [
        'data_ocorrencia' => 'date',
        'funcionario_id' => 'integer',
        'responsavel_id' => 'integer'
    ];

    /**
     * Valores padrão para os atributos
     */
    protected $attributes = [
        'status' => 'aberta'
    ];

    /**
     * Relacionamento: Uma ocorrência pertence a um funcionário
     */
    public function funcionario(): BelongsTo
    {
        return $this->belongsTo(Funcionario::class);
    }

    /**
     * Relacionamento: Uma ocorrência pode ter um responsável (usuário)
     */
    public function responsavel(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsavel_id');
    }

    /**
     * Verifica se a ocorrência está em aberto
     */
    public function estaAberta(): bool
    {
        return $this->status === 'aberta';
    }

    /**
     * Verifica se a ocorrência é grave
     */
    public function ehGrave(): bool
    {
        return in_array($this->gravidade, ['alta', 'critica']);
    }
}