<?php

namespace App\Services;

use App\Models\Estoque;
use App\Models\Evento;
use App\Models\Item;
use App\Models\MovimentacaoEstoque;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Exception;

/**
 * Serviço para lógica de negócio relacionada ao estoque
 * 
 * Centraliza operações complexas de estoque e movimentações
 */
class EstoqueService
{
    /**
     * Baixa estoque baseado nos coquetéis de um evento
     * 
     * @param Evento $evento
     * @return array Resultado da operação com sucesso/erro e detalhes
     */
    public function baixarEstoquePorEvento(Evento $evento): array
    {
        try {
            DB::beginTransaction();

            // Carregar coquetéis do evento com seus itens
            $evento->load([
                'coqueteis.itens' => function($query) {
                    $query->withPivot('quantidade');
                }
            ]);

            $movimentacoes = [];
            $erros = [];
            $alertas = [];

            foreach ($evento->coqueteis as $coquetel) {
                $quantidadeCoquetel = $coquetel->pivot->quantidade_coquetel;
                
                foreach ($coquetel->itens as $item) {
                    $quantidadeNecessaria = $item->pivot->quantidade * $quantidadeCoquetel;
                    
                    // Buscar estoque do item
                    $estoque = Estoque::where('item_id', $item->id)->first();
                    
                    if (!$estoque) {
                        $erros[] = "Item '{$item->nome}' não possui registro de estoque.";
                        continue;
                    }
                    
                    // Verificar se há quantidade suficiente
                    if ($estoque->quantidade < $quantidadeNecessaria) {
                        $erros[] = "Estoque insuficiente para '{$item->nome}'. Necessário: {$quantidadeNecessaria}, Disponível: {$estoque->quantidade}";
                        continue;
                    }
                    
                    // Remover do estoque
                    $estoque->removerQuantidade($quantidadeNecessaria);
                    
                    // Registrar movimentação
                    $movimentacao = MovimentacaoEstoque::create([
                        'item_id' => $item->id,
                        'tipo' => 'saida',
                        'quantidade' => $quantidadeNecessaria,
                        'data_movimentacao' => now(),
                        'referencia_evento_id' => $evento->id,
                        'observacoes' => "Baixa automática - Evento: {$evento->nome} - Coquetel: {$coquetel->nome}"
                    ]);
                    
                    $movimentacoes[] = $movimentacao;
                    
                    // Verificar se ficou abaixo do mínimo
                    if ($estoque->isAbaixoMinimo()) {
                        $alertas[] = "ATENÇÃO: Item '{$item->nome}' ficou abaixo do estoque mínimo ({$estoque->estoque_minimo}). Atual: {$estoque->quantidade}";
                    }
                }
            }
            
            // Se houver erros, fazer rollback
            if (!empty($erros)) {
                DB::rollBack();
                return [
                    'sucesso' => false,
                    'erros' => $erros,
                    'message' => 'Não foi possível baixar o estoque devido aos erros listados.'
                ];
            }
            
            DB::commit();
            
            return [
                'sucesso' => true,
                'movimentacoes' => $movimentacoes,
                'alertas' => $alertas,
                'message' => 'Estoque baixado com sucesso para o evento.',
                'total_movimentacoes' => count($movimentacoes)
            ];
            
        } catch (Exception $e) {
            DB::rollBack();
            return [
                'sucesso' => false,
                'erros' => ['Erro interno: ' . $e->getMessage()],
                'message' => 'Erro ao processar baixa de estoque.'
            ];
        }
    }
    
    /**
     * Verifica itens com estoque abaixo do mínimo
     * 
     * @return Collection
     */
    public function verificarEstoqueMinimo(): Collection
    {
        try {
            return Estoque::with('item:id,nome,unidade_medida')
                ->abaixoMinimo()
                ->select('id', 'item_id', 'quantidade', 'estoque_minimo', 'updated_at')
                ->orderBy('quantidade', 'asc')
                ->get()
                ->map(function ($estoque) {
                    $percentual = $estoque->estoque_minimo > 0 
                        ? ($estoque->quantidade / $estoque->estoque_minimo) * 100 
                        : 0;
                    
                    return [
                        'id' => $estoque->id,
                        'item_id' => $estoque->item_id,
                        'item_nome' => $estoque->item->nome,
                        'unidade_medida' => $estoque->item->unidade_medida,
                        'quantidade' => (float) $estoque->quantidade,
                'estoque_minimo' => (float) $estoque->estoque_minimo,
                        'percentual_minimo' => round($percentual, 2),
                        'diferenca' => $estoque->estoque_minimo - $estoque->quantidade,
                        'ultima_atualizacao' => $estoque->updated_at->format('d/m/Y H:i'),
                        'criticidade' => $this->calcularCriticidade($percentual)
                    ];
                });
        } catch (Exception $e) {
            return collect();
        }
    }
    
    /**
     * Calcula a necessidade de estoque para um evento
     * 
     * @param Evento $evento
     * @return array
     */
    public function calcularNecessidadeEstoque(Evento $evento): array
    {
        try {
            $evento->load([
                'coqueteis.itens' => function($query) {
                    $query->withPivot('quantidade');
                }
            ]);
            
            $necessidades = [];
            
            foreach ($evento->coqueteis as $coquetel) {
                $quantidadeCoquetel = $coquetel->pivot->quantidade_coquetel;
                
                foreach ($coquetel->itens as $item) {
                    $quantidadeNecessaria = $item->pivot->quantidade * $quantidadeCoquetel;
                    
                    if (!isset($necessidades[$item->id])) {
                        $necessidades[$item->id] = [
                            'item_id' => $item->id,
                            'item_nome' => $item->nome,
                            'unidade_medida' => $item->unidade_medida,
                            'quantidade_necessaria' => 0,
                            'coqueteis' => []
                        ];
                    }
                    
                    $necessidades[$item->id]['quantidade_necessaria'] += $quantidadeNecessaria;
                    $necessidades[$item->id]['coqueteis'][] = [
                        'coquetel_nome' => $coquetel->nome,
                        'quantidade_coquetel' => $quantidadeCoquetel,
                        'quantidade_item' => $quantidadeNecessaria
                    ];
                }
            }
            
            // Verificar disponibilidade no estoque
            foreach ($necessidades as &$necessidade) {
                $estoque = Estoque::where('item_id', $necessidade['item_id'])->first();
                
                $necessidade['estoque_atual'] = $estoque ? (float) $estoque->quantidade : 0;
                $necessidade['disponivel'] = $necessidade['estoque_atual'] >= $necessidade['quantidade_necessaria'];
                $necessidade['diferenca'] = $necessidade['quantidade_necessaria'] - $necessidade['estoque_atual'];
            }
            
            return array_values($necessidades);
            
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Gera relatório de movimentações por período
     * 
     * @param string $dataInicio
     * @param string $dataFim
     * @param int|null $itemId
     * @return array
     */
    public function relatorioMovimentacoes(string $dataInicio, string $dataFim, ?int $itemId = null): array
    {
        try {
            $query = MovimentacaoEstoque::with(['item:id,nome,unidade_medida', 'evento:id,nome'])
                ->porPeriodo(\Carbon\Carbon::parse($dataInicio), \Carbon\Carbon::parse($dataFim));
            
            if ($itemId) {
                $query->where('item_id', $itemId);
            }
            
            $movimentacoes = $query->orderBy('data_movimentacao', 'desc')->get();
            
            $resumo = [
                'total_movimentacoes' => $movimentacoes->count(),
                'total_entradas' => $movimentacoes->where('tipo', 'entrada')->sum('quantidade'),
                'total_saidas' => $movimentacoes->where('tipo', 'saida')->sum('quantidade'),
                'itens_movimentados' => $movimentacoes->pluck('item_id')->unique()->count(),
                'eventos_relacionados' => $movimentacoes->whereNotNull('referencia_evento_id')->pluck('referencia_evento_id')->unique()->count()
            ];
            
            return [
                'movimentacoes' => $movimentacoes,
                'resumo' => $resumo,
                'periodo' => [
                    'inicio' => $dataInicio,
                    'fim' => $dataFim
                ]
            ];
            
        } catch (Exception $e) {
            return [
                'movimentacoes' => collect(),
                'resumo' => [],
                'erro' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Calcula criticidade baseada no percentual do estoque mínimo
     * 
     * @param float $percentual
     * @return string
     */
    private function calcularCriticidade(float $percentual): string
    {
        if ($percentual <= 25) {
            return 'critica';
        } elseif ($percentual <= 50) {
            return 'alta';
        } elseif ($percentual <= 75) {
            return 'media';
        } else {
            return 'baixa';
        }
    }
    
    /**
     * Sugere quantidade de reposição baseada no histórico
     * 
     * @param int $itemId
     * @param int $diasHistorico
     * @return float
     */
    public function sugerirReposicao(int $itemId, int $diasHistorico = 30): float
    {
        try {
            $dataInicio = now()->subDays($diasHistorico);
            $dataFim = now();
            
            $totalSaidas = MovimentacaoEstoque::where('item_id', $itemId)
                ->where('tipo', 'saida')
                ->porPeriodo($dataInicio, $dataFim)
                ->sum('quantidade');
            
            $mediaDiaria = $totalSaidas / $diasHistorico;
            
            // Sugerir para 15 dias de consumo
            $sugestao = $mediaDiaria * 15;
            
            return round($sugestao, 2);
            
        } catch (Exception $e) {
            return 0;
        }
    }
}