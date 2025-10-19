<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model para relacionamento entre funcionários e eventos
 * 
 * Representa a participação dos funcionários em eventos,
 * incluindo informações sobre função, horários e pagamento.
 * 
 * @property int $id
 * @property int $funcionario_id
 * @property int $evento_id
 * @property string $funcao_evento
 * @property \Carbon\Carbon|null $horario_inicio
 * @property \Carbon\Carbon|null $horario_fim
 * @property float|null $valor_pago
 * @property string $status_participacao
 * @property string|null $observacoes
 * @property bool $confirmado
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class FuncionarioEvento extends Model
{
    use HasFactory;

    /**
     * Nome da tabela no banco de dados
     */
    protected $table = 'funcionario_eventos';

    /**
     * Campos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'funcionario_id',
        'evento_id',
        'funcao_evento',
        'horario_inicio',
        'horario_fim',
        'valor_pago',
        'status_participacao',
        'observacoes',
        'confirmado'
    ];

    /**
     * Conversão de tipos para os atributos
     */
    protected $casts = [
        'horario_inicio' => 'datetime',
        'horario_fim' => 'datetime',
        'valor_pago' => 'float',
        'confirmado' => 'boolean',
        'funcionario_id' => 'integer',
        'evento_id' => 'integer'
    ];

    /**
     * Valores padrão para os atributos
     */
    protected $attributes = [
        'status_participacao' => 'escalado',
        'confirmado' => false
    ];

    /**
     * Relacionamento: Pertence a um funcionário
     */
    public function funcionario(): BelongsTo
    {
        return $this->belongsTo(Funcionario::class);
    }

    /**
     * Relacionamento: Pertence a um evento
     */
    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class);
    }

    /**
     * Verifica se a participação foi confirmada
     */
    public function estaConfirmado(): bool
    {
        return $this->confirmado === true;
    }

    /**
     * Calcula as horas trabalhadas
     */
    public function getHorasTrabalhadasAttribute(): float
    {
        if (!$this->horario_inicio || !$this->horario_fim) {
            return 0;
        }

        return $this->horario_inicio->diffInHours($this->horario_fim);
    }

    /**
     * Verifica se o funcionário está presente no evento
     */
    public function estaPresente(): bool
    {
        return in_array($this->status_participacao, ['presente', 'finalizado']);
    }

    /**
     * Accessor para formatar o valor pago
     */
    public function getValorFormatadoAttribute(): string
    {
        return $this->valor_pago ? 'R$ ' . number_format($this->valor_pago, 2, ',', '.') : 'Não definido';
    }
}