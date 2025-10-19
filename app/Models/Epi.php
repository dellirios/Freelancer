<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model para gerenciamento de EPIs (Equipamentos de Proteção Individual)
 * 
 * Representa os diferentes tipos de EPIs disponíveis para os funcionários,
 * incluindo informações sobre certificações, validade e controle de entrega.
 * 
 * @property int $id
 * @property string $nome
 * @property string|null $descricao
 * @property string $categoria
 * @property string|null $certificacao
 * @property \Carbon\Carbon|null $validade_certificacao
 * @property string|null $fornecedor
 * @property decimal $preco_unitario
 * @property int $estoque_minimo
 * @property string|null $instrucoes_uso
 * @property bool $ativo
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Epi extends Model
{
    use HasFactory;

    /**
     * Campos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'nome',
        'descricao',
        'categoria',
        'certificacao',
        'validade_certificacao',
        'fornecedor',
        'preco_unitario',
        'estoque_minimo',
        'instrucoes_uso',
        'ativo'
    ];

    /**
     * Conversão de tipos para os atributos
     */
    protected $casts = [
        'validade_certificacao' => 'date',
        'preco_unitario' => 'float',
        'ativo' => 'boolean',
        'estoque_minimo' => 'integer'
    ];

    /**
     * Valores padrão para os atributos
     */
    protected $attributes = [
        'ativo' => true,
        'estoque_minimo' => 10
    ];

    /**
     * Relacionamento: EPI tem muitos registros de entrega
     */
    public function funcionarioEpis(): HasMany
    {
        return $this->hasMany(FuncionarioUniformeEpi::class, 'epi_id');
    }

    /**
     * Scope para EPIs ativos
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
     * Scope para EPIs com certificação vencida ou próxima do vencimento
     */
    public function scopeCertificacaoVencendo($query, $dias = 30)
    {
        return $query->whereNotNull('validade_certificacao')
                    ->where('validade_certificacao', '<=', now()->addDays($dias));
    }

    /**
     * Accessor para formatar o preço unitário
     */
    public function getPrecoFormatadoAttribute()
    {
        return 'R$ ' . number_format($this->preco_unitario, 2, ',', '.');
    }

    /**
     * Verifica se a certificação está válida
     */
    public function certificacaoValida(): bool
    {
        if (!$this->validade_certificacao) {
            return true; // Se não tem validade definida, considera válida
        }
        
        return $this->validade_certificacao->isFuture();
    }

    /**
     * Verifica se a certificação está próxima do vencimento
     */
    public function certificacaoVencendo($dias = 30): bool
    {
        if (!$this->validade_certificacao) {
            return false;
        }
        
        return $this->validade_certificacao->diffInDays(now()) <= $dias && $this->certificacaoValida();
    }

    /**
     * Retorna EPIs entregues e não devolvidos
     */
    public function episEmUso()
    {
        return $this->funcionarioEpis()
            ->where('tipo_item', 'epi')
            ->where('status', 'entregue')
            ->whereNull('data_devolucao');
    }

    /**
     * Conta quantos EPIs estão em uso
     */
    public function getQuantidadeEmUsoAttribute(): int
    {
        return $this->episEmUso()->count();
    }

    /**
     * Retorna o status da certificação
     */
    public function getStatusCertificacaoAttribute(): string
    {
        if (!$this->validade_certificacao) {
            return 'Sem validade definida';
        }
        
        if (!$this->certificacaoValida()) {
            return 'Vencida';
        }
        
        if ($this->certificacaoVencendo()) {
            return 'Vencendo em breve';
        }
        
        return 'Válida';
    }

    /**
     * Retorna a cor do status da certificação para UI
     */
    public function getCorStatusCertificacaoAttribute(): string
    {
        switch ($this->status_certificacao) {
            case 'Vencida':
                return 'red';
            case 'Vencendo em breve':
                return 'yellow';
            case 'Válida':
                return 'green';
            default:
                return 'gray';
        }
    }
}
