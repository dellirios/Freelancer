<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Funcionario;
use App\Models\ListaCompra;
use App\Models\MovimentacaoEstoque;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RelatorioExport;

/**
 * Controller para geração de relatórios financeiros e operacionais
 * Inclui cálculos automáticos de custos de eventos
 * 
 * Propriedades mágicas utilizadas:
 * @property \Illuminate\Database\Eloquent\Relations\Pivot $pivot - Propriedade pivot dos relacionamentos many-to-many
 * @property int|float $quantidade - Quantidade na tabela pivot (coquetel_item, evento_item)
 * @property string|null $observacoes - Observações na tabela pivot evento_item
 * @property float $custo_unitario - Custo unitário calculado dos itens
 * @property \Illuminate\Database\Eloquent\Collection $eventoItens - Relacionamento com itens do evento
 * @property \Illuminate\Database\Eloquent\Collection $itens - Relacionamento com itens (alias para itensExtras)
 * @property \Illuminate\Database\Eloquent\Collection $ingredientes - Relacionamento com ingredientes do coquetel
 * @property float $preco_unitario - Preço unitário do item (accessor)
 */
class RelatorioController extends Controller
{
    /**
     * Exibe dashboard de relatórios disponíveis
     * 
     * @return View
     */
    public function index(): View
    {
        // Estatísticas gerais para o dashboard
        $totalEventos = Evento::count();
        $totalCoqueteis = DB::table('coquetel_evento')
            ->join('coqueteis', 'coquetel_evento.coquetel_id', '=', 'coqueteis.id')
            ->distinct('coqueteis.id')
            ->count();
        
        $alertasAtivos = $this->contarItensBaixoEstoque();
        $itensEstoque = DB::table('estoques')->count();
        
        // Eventos recentes (últimos 6)
        $eventosRecentes = Evento::orderBy('data_evento', 'desc')
            ->limit(6)
            ->get();
        
        return view('relatorios.index', compact(
            'totalEventos',
            'totalCoqueteis', 
            'alertasAtivos',
            'itensEstoque',
            'eventosRecentes'
        ));
    }
    
    /**
     * Relatório financeiro detalhado de um evento
     * 
     * @param Evento $evento
     * @return View
     */
    public function financeiro(Evento $evento): View
    {
        $evento->load([
            'coqueteis.ingredientes.item',
            'funcionarios.cargo',
            'listaCompras.item'
        ]);
        
        // Cálculos financeiros automáticos
        $custoIngredientes = $evento->calcularCustoTotal();
        $custoFuncionarios = $evento->calcularCustoFuncionarios();
        $custoItensExtras = $evento->calcularCustoItensExtras();
        $custoTotalReal = $evento->calcularCustoTotalReal();
        
        // Detalhamento por categoria
        $detalhamentoIngredientes = $this->detalharCustoIngredientes($evento);
        $detalhamentoFuncionarios = $this->detalharCustoFuncionarios($evento);
        
        // Comparativo orçado vs real
        $comparativo = [
            'orcado' => $evento->orcamento_total ?? 0,
            'real' => $custoTotalReal,
            'diferenca' => ($evento->orcamento_total ?? 0) - $custoTotalReal,
            'percentual' => $evento->orcamento_total > 0 ? 
                (($custoTotalReal / $evento->orcamento_total) * 100) : 0
        ];
        
        return view('relatorios.financeiro', compact(
            'evento', 'custoIngredientes', 'custoFuncionarios', 
            'custoItensExtras', 'custoTotalReal', 'detalhamentoIngredientes',
            'detalhamentoFuncionarios', 'comparativo'
        ));
    }
    
    /**
     * Relatório de recursos utilizados em um evento
     * 
     * @param Evento $evento
     * @return View
     */
    public function recursos(Evento $evento): View
    {
        $evento->load([
            'coqueteis.ingredientes.item.categoria',
            'funcionarios.cargo'
        ]);
        
        // Agrupamento de ingredientes por categoria
        $ingredientesPorCategoria = [];
        foreach ($evento->coqueteis as $coquetel) {
            foreach ($coquetel->ingredientes as $ingrediente) {
                $categoria = $ingrediente->item->categoria->nome ?? 'Sem Categoria';
                if (!isset($ingredientesPorCategoria[$categoria])) {
                    $ingredientesPorCategoria[$categoria] = [];
                }
                
                $key = $ingrediente->item->nome;
                if (!isset($ingredientesPorCategoria[$categoria][$key])) {
                    $ingredientesPorCategoria[$categoria][$key] = [
                        'item' => $ingrediente->item,
                        'quantidade_total' => 0,
                        'custo_total' => 0
                    ];
                }
                
                $quantidadeNecessaria = ($ingrediente->quantidade * $evento->numero_participantes);
                $ingredientesPorCategoria[$categoria][$key]['quantidade_total'] += $quantidadeNecessaria;
                $ingredientesPorCategoria[$categoria][$key]['custo_total'] += 
                    ($quantidadeNecessaria * $ingrediente->item->custo_por_unidade);
            }
        }
        
        // Agrupamento de funcionários por cargo
        $funcionariosPorCargo = $evento->funcionarios->groupBy('cargo.nome');
        
        return view('relatorios.recursos', compact(
            'evento', 'ingredientesPorCategoria', 'funcionariosPorCargo'
        ));
    }
    
    /**
     * Relatório de equipe para um evento
     * 
     * @param Evento $evento
     * @return View
     */
    public function equipe(Evento $evento): View
    {
        $evento->load([
            'funcionarios.cargo',
            'funcionarios.treinamentos',
            'funcionarios.uniformesEpis'
        ]);
        
        $custoTotalEquipe = $evento->calcularCustoFuncionarios();
        $funcionariosPorCargo = $evento->funcionarios->groupBy('cargo.nome');
        
        // Verificar conformidades da equipe
        $conformidades = [];
        foreach ($evento->funcionarios as $funcionario) {
            $conformidades[$funcionario->id] = [
                'treinamentos_ok' => $funcionario->treinamentos->where('pivot.data_validade', '>=', now())->count() > 0,
                'uniformes_ok' => $funcionario->uniformesEpis->where('tipo', 'uniforme')->count() > 0,
                'epis_ok' => $funcionario->uniformesEpis->where('tipo', 'epi')->where('pivot.data_validade', '>=', now())->count() > 0
            ];
        }
        
        return view('relatorios.equipe', compact(
            'evento', 'custoTotalEquipe', 'funcionariosPorCargo', 'conformidades'
        ));
    }
    
    /**
     * Relatório detalhado de receitas de coquetéis
     * 
     * @param Evento $evento
     * @return View
     */
    public function receitasDetalhadas(Evento $evento): View
    {
        $evento->load([
            'coqueteis.ingredientes.item.categoria',
            'coqueteis.modosPreparo.opcoes'
        ]);
        
        // Calcular rendimento e custo por coquetel
        $detalhamentoCoqueteis = [];
        foreach ($evento->coqueteis as $coquetel) {
            $custoUnitario = 0;
            $ingredientesDetalhados = [];
            
            foreach ($coquetel->ingredientes as $ingrediente) {
                $custoIngrediente = $ingrediente->quantidade * $ingrediente->item->custo_por_unidade;
                $custoUnitario += $custoIngrediente;
                
                $ingredientesDetalhados[] = [
                    'nome' => $ingrediente->item->nome,
                    'quantidade' => $ingrediente->quantidade,
                    'unidade' => $ingrediente->item->unidade_medida,
                    'custo_unitario' => $ingrediente->item->custo_por_unidade,
                    'custo_total' => $custoIngrediente
                ];
            }
            
            $detalhamentoCoqueteis[] = [
                'coquetel' => $coquetel,
                'custo_unitario' => $custoUnitario,
                'custo_total_evento' => $custoUnitario * $evento->numero_participantes,
                'ingredientes' => $ingredientesDetalhados
            ];
        }
        
        return view('relatorios.receitas-detalhadas', compact(
            'evento', 'detalhamentoCoqueteis'
        ));
    }
    
    /**
     * Calcula custo total do mês atual
     * 
     * @return float
     */
    private function calcularCustoTotalMes(): float
    {
        $eventos = Evento::whereMonth('data_evento', now()->month)
            ->with(['coqueteis.ingredientes.item', 'funcionarios.cargo'])
            ->get();
        
        return $eventos->sum(function($evento) {
            return $evento->calcularCustoTotalReal();
        });
    }
    
    /**
     * Conta itens com estoque baixo
     * 
     * @return int
     */
    private function contarItensBaixoEstoque(): int
    {
        return DB::table('estoques')
            ->whereRaw('quantidade <= estoque_minimo')
            ->count();
    }
    
    /**
     * Detalha custos de ingredientes por categoria
     * 
     * @param Evento $evento
     * @return array
     */
    private function detalharCustoIngredientes(Evento $evento): array
    {
        $detalhamento = [];
        
        foreach ($evento->coqueteis as $coquetel) {
            foreach ($coquetel->ingredientes as $ingrediente) {
                $categoria = $ingrediente->item->categoria->nome ?? 'Sem Categoria';
                
                if (!isset($detalhamento[$categoria])) {
                    $detalhamento[$categoria] = 0;
                }
                
                $detalhamento[$categoria] += 
                    ($ingrediente->quantidade * $evento->numero_participantes * $ingrediente->item->custo_por_unidade);
            }
        }
        
        return $detalhamento;
    }
    
    /**
     * Detalha custos de funcionários por cargo
     * 
     * @param Evento $evento
     * @return array
     */
    private function detalharCustoFuncionarios(Evento $evento): array
    {
        $detalhamento = [];
        
        foreach ($evento->funcionarios as $funcionario) {
            $cargo = $funcionario->cargo->nome ?? 'Sem Cargo';
            
            if (!isset($detalhamento[$cargo])) {
                $detalhamento[$cargo] = [
                    'quantidade' => 0,
                    'custo_total' => 0
                ];
            }
            
            $detalhamento[$cargo]['quantidade']++;
            $detalhamento[$cargo]['custo_total'] += $funcionario->cargo->valor_hora * $evento->duracao_horas;
        }
        
        return $detalhamento;
    }
    
    /**
     * Relatório detalhado de coquetéis do evento para visualização e impressão
     * Lista todos os coquetéis com ingredientes, quantidades e modo de preparo
     * Suporta tanto carregamento direto via URL quanto requisições AJAX dinâmicas.
     * 
     * @param Evento $evento
     * @return View|\Illuminate\Http\Response
     */
    public function coqueteisDetalhado(Evento $evento)
    {
        try {
            // 1. Mova a lógica de carregamento para fora do IF
            $evento->load(['coqueteis.itens.categoria']);
            
            $coqueteisDetalhados = [];
            
            foreach ($evento->coqueteis as $coquetel) {
                $ingredientesDetalhados = [];
                $custoTotalCoquetel = 0;
                
                foreach ($coquetel->itens as $ingrediente) {
                    // Correção: a quantidade do ingrediente está no pivot coquetel_item
                    $quantidadeUnitaria = $ingrediente->pivot->quantidade;
                    $quantidadeTotal = $quantidadeUnitaria * $coquetel->pivot->quantidade_coquetel;
                    $custoIngrediente = $quantidadeTotal * $ingrediente->custo_por_unidade;
                    $custoTotalCoquetel += $custoIngrediente;
                    
                    $ingredientesDetalhados[] = [
                        'nome' => $ingrediente->nome,
                        'categoria' => $ingrediente->categoria->nome ?? 'Sem Categoria',
                        'quantidade_unitaria' => $quantidadeUnitaria,
                        'quantidade_total' => $quantidadeTotal,
                        'unidade_medida' => $ingrediente->unidade_medida,
                        'custo_unitario' => $ingrediente->custo_por_unidade,
                        'custo_total' => $custoIngrediente
                    ];
                }
                
                $coqueteisDetalhados[] = [
                    'coquetel' => $coquetel,
                    'ingredientes' => $ingredientesDetalhados,
                    'custo_total' => $custoTotalCoquetel,
                    'modo_preparo' => $coquetel->instrucoes_preparo ?? 'Não especificado', // Corrigido
                    'tempo_preparo' => $coquetel->tempo_preparo_minutos ? $coquetel->tempo_preparo_minutos . ' min' : 'N/A', // Corrigido
                    'rendimento' => $coquetel->rendimento_por_receita ?? 1, // Corrigido
                    'quantidade_evento' => $coquetel->pivot->quantidade_coquetel
                ];
            }
            
            // 2. Verifique se a requisição é AJAX e retorne a partial
            if (request()->ajax()) {
                $html = view('relatorios.partials.coqueteis-detalhado-content', compact('evento', 'coqueteisDetalhados'))->render();
                return response($html);
            }
            
            // 3. Para requisições normais, retorne a view completa PASSANDO OS DADOS
            return view('relatorios.coqueteis-detalhado', compact('evento', 'coqueteisDetalhados'));

        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao carregar relatório: ' . $e->getMessage()
                ], 500);
            }

            // Para acesso direto, redireciona com erro
            return redirect()->route('relatorios.index')
                ->with('error', 'Erro ao carregar o relatório do evento: ' . $e->getMessage());
        }
    }
    
    /**
     * Relatório de itens extras utilizados no evento
     * Relaciona todos os itens adicionais com especificações completas
     * 
     * @param Evento|null $evento
     * @return View
     */
    public function itensExtras(?Evento $evento = null)
    {
        // Se um evento foi passado na URL, carregar os dados e exibir o relatório
        if ($evento) {
            $evento->load([
                'itensExtras.categoria'
            ]);
            
            $itensExtrasDetalhados = [];
            $custoTotalItensExtras = 0;
            
            foreach ($evento->itensExtras as $item) {
                // Usar os dados da tabela pivot evento_itens
                $custoTotal = $item->pivot->custo_total ?? ($item->pivot->quantidade * $item->pivot->custo_unitario);
                $custoTotalItensExtras += $custoTotal;
                
                $itensExtrasDetalhados[] = [
                    'item' => $item,
                    'quantidade_utilizada' => $item->pivot->quantidade,
                    'unidade_medida' => $item->unidade_medida,
                    'categoria' => $item->categoria->nome ?? 'Sem Categoria',
                    'fornecedor' => 'Não especificado',
                    'descricao_completa' => $item->descricao ?? $item->nome,
                    'custo_unitario' => $item->pivot->custo_unitario,
                    'custo_total' => $custoTotal,
                    'observacoes' => ''
                ];
            }
            
            // Agrupar por categoria para melhor organização
            $itensPorCategoria = collect($itensExtrasDetalhados)->groupBy('categoria');
            
            return view('relatorios.itens-extras', compact(
                'evento', 
                'itensExtrasDetalhados', 
                'itensPorCategoria', 
                'custoTotalItensExtras'
            ));
        }
        
        // Requisição normal - retornar página com seleção de eventos
        return view('relatorios.itens-extras');
    }
    
    /**
     * Relatório de itens para reposição com alertas críticos
     * Lista de compras para itens com estoque insuficiente ou esgotado
     * 
     * @param Evento|null $evento
     * @return View
     */
    public function itensReposicao(?Evento $evento = null)
    {
        // Se for requisição AJAX, retornar apenas o conteúdo do relatório
        if (request()->ajax() && $evento) {
            $evento->load([
                'coqueteis.itens.categoria',
                'itensExtras.categoria'
            ]);
            
            $itensNecessarios = [];
            $alertasCriticos = [];
            
            // Calcular necessidades de ingredientes para coquetéis
            foreach ($evento->coqueteis as $coquetel) {
                foreach ($coquetel->itens as $ingrediente) {
                    $quantidadeUnitaria = $ingrediente->pivot->quantidade;
                    $quantidadeNecessaria = $quantidadeUnitaria * $coquetel->pivot->quantidade_coquetel;
                    
                    if (!isset($itensNecessarios[$ingrediente->id])) {
                        $itensNecessarios[$ingrediente->id] = [
                            'item' => $ingrediente,
                            'quantidade_necessaria' => 0,
                            'origem' => []
                        ];
                    }
                    
                    $itensNecessarios[$ingrediente->id]['quantidade_necessaria'] += $quantidadeNecessaria;
                    $itensNecessarios[$ingrediente->id]['origem'][] = "Coquetel: {$coquetel->nome}";
                }
            }
            
            // Calcular necessidades de itens extras
            foreach ($evento->itensExtras as $itemExtra) {
                if (!isset($itensNecessarios[$itemExtra->id])) {
                    $itensNecessarios[$itemExtra->id] = [
                        'item' => $itemExtra,
                        'quantidade_necessaria' => 0,
                        'origem' => []
                    ];
                }
                
                $itensNecessarios[$itemExtra->id]['quantidade_necessaria'] += $itemExtra->pivot->quantidade;
                $itensNecessarios[$itemExtra->id]['origem'][] = "Item Extra";
            }
            
            // Verificar estoque disponível e gerar alertas
            $itensParaCompra = [];
            
            foreach ($itensNecessarios as $itemData) {
                $item = $itemData['item'];
                $quantidadeNecessaria = $itemData['quantidade_necessaria'];
                
                // Buscar estoque atual
                $estoque = DB::table('estoques')
                    ->where('item_id', $item->id)
                    ->first();
                
                $quantidadeDisponivel = $estoque->quantidade ?? 0;
                $estoqueMinimo = $estoque->estoque_minimo ?? 0;
                $quantidadeFaltante = max(0, $quantidadeNecessaria - $quantidadeDisponivel);
                
                if ($quantidadeFaltante > 0 || $quantidadeDisponivel <= $estoqueMinimo) {
                    $criticidade = $this->calcularCriticidade($quantidadeDisponivel, $quantidadeNecessaria, $estoqueMinimo);
                    
                    $itemCompra = [
                        'item' => $item,
                        'quantidade_necessaria' => $quantidadeNecessaria,
                        'quantidade_disponivel' => $quantidadeDisponivel,
                        'quantidade_faltante' => $quantidadeFaltante,
                        'estoque_minimo' => $estoqueMinimo,
                        'criticidade' => $criticidade,
                        'origem' => $itemData['origem'],
                        'custo_estimado' => $quantidadeFaltante * $item->custo_por_unidade,
                        'fornecedor' => 'Não especificado', // Removido relacionamento inexistente
                    ];
                    
                    $itensParaCompra[] = $itemCompra;
                    
                    if ($criticidade === 'critico') {
                        $alertasCriticos[] = $itemCompra;
                    }
                }
            }
            
            // Ordenar por criticidade
            usort($itensParaCompra, function($a, $b) {
                $ordem = ['critico' => 1, 'alto' => 2, 'medio' => 3, 'baixo' => 4];
                return $ordem[$a['criticidade']] <=> $ordem[$b['criticidade']];
            });
            
            $custoTotalCompras = array_sum(array_column($itensParaCompra, 'custo_estimado'));
            
            return view('relatorios.partials.itens-reposicao-content', compact(
                'evento',
                'itensParaCompra',
                'alertasCriticos',
                'custoTotalCompras'
            ));
        }
        
        // Requisição normal - retornar página com seleção de eventos
        return view('relatorios.itens-reposicao');
    }
    
    /**
     * Exibe página geral de alertas de estoque (sem evento específico)
     * 
     * @return View
     */
    public function alertasEstoqueGeral(): View
    {
        // Buscar todos os itens com estoque baixo
        $alertas = DB::table('estoques')
            ->join('itens', 'estoques.item_id', '=', 'itens.id')
            ->leftJoin('categorias', 'itens.categoria_id', '=', 'categorias.id')
            ->select(
                'itens.nome',
                'itens.unidade_medida',
                'estoques.quantidade',
                'estoques.estoque_minimo',
                'categorias.nome as categoria_nome'
            )
            ->whereRaw('estoques.quantidade <= estoques.estoque_minimo')
            ->orderBy('estoques.quantidade', 'asc')
            ->get();
        
        // Contar alertas por nível
        $contadores = [
            'criticos' => $alertas->where('quantidade', '<=', 0)->count(),
            'alertas' => $alertas->where('quantidade', '>', 0)->where('quantidade', '<=', function($item) {
                return $item->estoque_minimo;
            })->count(),
            'total' => $alertas->count()
        ];
        
        return view('relatorios.alertas-estoque-geral', compact('alertas', 'contadores'));
    }
    
    /**
     * Gera relatório de alertas de estoque para um evento
     */
    public function alertasEstoque(Request $request)
    {
        // Se for requisição AJAX, retornar apenas o conteúdo do relatório
        if ($request->ajax()) {
            $eventoId = $request->get('evento_id');
            
            if (!$eventoId) {
                return response()->json(['error' => 'ID do evento é obrigatório'], 400);
            }
            
            $evento = Evento::with(['itens.categoria'])->findOrFail($eventoId);
            
            // Calcular alertas de estoque
            $alertas = [];
            $contadores = [
                'criticos' => 0,
                'alertas' => 0,
                'adequados' => 0,
                'total' => 0
            ];
            
            foreach ($evento->itens as $item) {
                $estoqueAtual = $item->estoque_atual ?? 0;
                $quantidadeNecessaria = $item->pivot->quantidade ?? 0;
                
                // Determinar nível de alerta
                $nivelAlerta = 'adequado';
                $disponivel = true;
                $acaoRecomendada = 'Monitorar';
                
                if ($estoqueAtual <= 0) {
                    $nivelAlerta = 'critico';
                    $disponivel = false;
                    $acaoRecomendada = 'Comprar urgente';
                    $contadores['criticos']++;
                } elseif ($estoqueAtual < $quantidadeNecessaria) {
                    $nivelAlerta = 'alerta';
                    $disponivel = false;
                    $acaoRecomendada = 'Reabastecer';
                    $contadores['alertas']++;
                } else {
                    $contadores['adequados']++;
                }
                
                $contadores['total']++;
                
                $alertas[] = [
                    'nome' => $item->nome,
                    'categoria' => $item->categoria->nome ?? 'Sem categoria',
                    'descricao' => $item->descricao,
                    'estoque_atual' => $estoqueAtual,
                    'quantidade_necessaria' => $quantidadeNecessaria,
                    'unidade_medida' => $item->unidade_medida ?? 'un',
                    'nivel_alerta' => $nivelAlerta,
                    'disponivel' => $disponivel,
                    'acao_recomendada' => $acaoRecomendada,
                    'criticidade' => $this->calcularCriticidade($estoqueAtual, $quantidadeNecessaria)
                ];
            }
            
            // Determinar status geral
            $statusGeral = 'adequado';
            if ($contadores['criticos'] > 0) {
                $statusGeral = 'critico';
            } elseif ($contadores['alertas'] > 0) {
                $statusGeral = 'alerta';
            }
            
            // Separar alertas críticos para destaque
            $alertasCriticos = collect($alertas)->where('nivel_alerta', 'critico')->toArray();
            
            return view('relatorios.partials.alertas-estoque-content', compact(
                'evento',
                'alertas',
                'alertasCriticos',
                'contadores',
                'statusGeral'
            ));
        }
        
        // Requisição normal - mostrar página com seleção de eventos
        return view('relatorios.alertas-estoque');
    }
    
    /**
     * Calcula o nível de criticidade baseado no estoque disponível
     * 
     * @param float $estoqueAtual Quantidade atual em estoque
     * @param float $quantidadeNecessaria Quantidade necessária
     * @param float $estoqueMinimo Estoque mínimo recomendado
     * @return string Nível de criticidade
     */
    private function calcularCriticidade($estoqueAtual, $quantidadeNecessaria, $estoqueMinimo = 0)
    {
        if ($estoqueAtual <= 0) {
            return 'critico'; // Crítico máximo - sem estoque
        }
        
        if ($estoqueAtual < $quantidadeNecessaria) {
            $percentualDisponivel = ($estoqueAtual / $quantidadeNecessaria) * 100;
            
            if ($percentualDisponivel <= 25) {
                return 'critico'; // Muito crítico - menos de 25% disponível
            } elseif ($percentualDisponivel <= 50) {
                return 'alto'; // Crítico - menos de 50% disponível
            } elseif ($percentualDisponivel <= 75) {
                return 'medio'; // Moderado - menos de 75% disponível
            } else {
                return 'baixo'; // Baixo - mais de 75% mas insuficiente
            }
        }
        
        // Verificar se está abaixo do estoque mínimo mesmo tendo o suficiente
        if ($estoqueMinimo > 0 && $estoqueAtual <= $estoqueMinimo) {
            return 'baixo'; // Baixo - abaixo do estoque mínimo
        }
        
        return 'adequado'; // Adequado - estoque suficiente
    }

    /**
     * Calcula o custo total de itens baseado na quantidade e preço unitário
     * 
     * @param array $itens Array de itens com quantidade e preço
     * @return float Custo total calculado
     */
    private function calcularCustoTotal($itens)
    {
        $custoTotal = 0;
        
        foreach ($itens as $item) {
            $quantidade = $item['quantidade'] ?? 0;
            $precoUnitario = $item['preco_unitario'] ?? 0;
            $custoTotal += $quantidade * $precoUnitario;
        }
        
        return $custoTotal;
    }

    /**
     * Formata valor monetário para exibição
     * 
     * @param float $valor Valor a ser formatado
     * @return string Valor formatado em reais
     */
    private function formatarMoeda($valor)
    {
        return 'R$ ' . number_format($valor, 2, ',', '.');
    }

    /**
     * Determina a cor CSS baseada no nível de criticidade
     * 
     * @param int $criticidade Nível de criticidade (0-5)
     * @return array Array com classes CSS para background, texto e borda
     */
    private function obterCoresCriticidade($criticidade)
    {
        switch ($criticidade) {
            case 5:
            case 4:
                return [
                    'bg' => 'bg-red-100',
                    'text' => 'text-red-800',
                    'border' => 'border-red-300'
                ];
            case 3:
            case 2:
                return [
                    'bg' => 'bg-yellow-100',
                    'text' => 'text-yellow-800',
                    'border' => 'border-yellow-300'
                ];
            case 1:
                return [
                    'bg' => 'bg-orange-100',
                    'text' => 'text-orange-800',
                    'border' => 'border-orange-300'
                ];
            default:
                return [
                    'bg' => 'bg-green-100',
                    'text' => 'text-green-800',
                    'border' => 'border-green-300'
                ];
        }
    }

    /**
     * Exporta relatório de itens extras em PDF
     */
    public function exportarItensExtrasPdf(Evento $evento)
    {
        $evento->load(['itens.categoria']);
        
        // Calcular dados dos itens extras
        $itensExtras = [];
        $custoTotal = 0;
        
        foreach ($evento->itens as $item) {
            $quantidade = $item->pivot->quantidade ?? 0;
            $precoUnitario = $item->preco_unitario ?? 0;
            $custoItem = $quantidade * $precoUnitario;
            $custoTotal += $custoItem;
            
            $itensExtras[] = [
                'nome' => $item->nome,
                'categoria' => $item->categoria->nome ?? 'Sem categoria',
                'descricao' => $item->descricao,
                'quantidade' => $quantidade,
                'unidade_medida' => $item->unidade_medida ?? 'un',
                'preco_unitario' => $precoUnitario,
                'custo_total' => $custoItem,
                'observacoes' => $item->pivot->observacoes ?? ''
            ];
        }
        
        // Agrupar por categoria
        $itensPorCategoria = $this->agruparPorCategoria(collect($itensExtras));
        
        $dados = [
            'evento' => $evento,
            'itensExtras' => $itensExtras,
            'itensPorCategoria' => $itensPorCategoria,
            'custoTotal' => $custoTotal,
            'dataGeracao' => now()->format('d/m/Y H:i')
        ];
        
        $pdf = Pdf::loadView('relatorios.pdf.itens-extras', $dados);
        $pdf->setPaper('A4', 'portrait');
        
        $nomeArquivo = 'itens-extras-' . $evento->nome . '-' . now()->format('Y-m-d') . '.pdf';
        
        return $pdf->download($nomeArquivo);
    }

    /**
     * Exporta relatório de itens extras em Excel
     */
    public function exportarItensExtrasExcel(Evento $evento)
    {
        $evento->load(['itens.categoria']);
        
        // Calcular dados dos itens extras
        $itensExtras = [];
        
        foreach ($evento->itens as $item) {
            $quantidade = $item->pivot->quantidade ?? 0;
            $precoUnitario = $item->preco_unitario ?? 0;
            $custoItem = $quantidade * $precoUnitario;
            
            $itensExtras[] = [
                'nome' => $item->nome,
                'categoria' => $item->categoria->nome ?? 'Sem categoria',
                'descricao' => $item->descricao,
                'quantidade' => $quantidade,
                'unidade_medida' => $item->unidade_medida ?? 'un',
                'preco_unitario' => $precoUnitario,
                'custo_total' => $custoItem,
                'observacoes' => $item->pivot->observacoes ?? ''
            ];
        }
        
        $nomeArquivo = 'itens-extras-' . $evento->nome . '-' . now()->format('Y-m-d') . '.xlsx';
        
        return Excel::download(new RelatorioExport($itensExtras, 'itens-extras', $evento), $nomeArquivo);
    }

    /**
     * Exporta relatório de itens para reposição em PDF
     */
    public function exportarItensReposicaoPdf(Evento $evento)
    {
        $evento->load(['itens.categoria']);
        
        // Calcular necessidades de reposição
        $itensReposicao = [];
        $contadores = ['critico' => 0, 'alta' => 0, 'normal' => 0, 'total' => 0];
        $custoTotal = 0;
        
        foreach ($evento->itens as $item) {
            $estoqueAtual = $item->estoque_atual ?? 0;
            $quantidadeNecessaria = $item->pivot->quantidade ?? 0;
            
            if ($estoqueAtual < $quantidadeNecessaria) {
                $quantidadeComprar = $quantidadeNecessaria - $estoqueAtual;
                $custoEstimado = $quantidadeComprar * ($item->preco_unitario ?? 0);
                $custoTotal += $custoEstimado;
                
                $criticidade = $this->calcularCriticidade($estoqueAtual, $quantidadeNecessaria);
                $prioridade = $this->definirPrioridade($criticidade);
                
                $contadores[$prioridade]++;
                $contadores['total']++;
                
                $itensReposicao[] = [
                    'nome' => $item->nome,
                    'categoria' => $item->categoria->nome ?? 'Sem categoria',
                    'estoque_atual' => $estoqueAtual,
                    'quantidade_necessaria' => $quantidadeNecessaria,
                    'quantidade_comprar' => $quantidadeComprar,
                    'unidade_medida' => $item->unidade_medida ?? 'un',
                    'prioridade' => $prioridade,
                    'criticidade' => $criticidade,
                    'custo_estimado' => $custoEstimado
                ];
            }
        }
        
        // Ordenar por criticidade
        usort($itensReposicao, function($a, $b) {
            return $b['criticidade'] - $a['criticidade'];
        });
        
        $dados = [
            'evento' => $evento,
            'itensReposicao' => $itensReposicao,
            'contadores' => $contadores,
            'custoTotal' => $custoTotal,
            'dataGeracao' => now()->format('d/m/Y H:i')
        ];
        
        $pdf = Pdf::loadView('relatorios.pdf.itens-reposicao', $dados);
        $pdf->setPaper('A4', 'portrait');
        
        $nomeArquivo = 'itens-reposicao-' . $evento->nome . '-' . now()->format('Y-m-d') . '.pdf';
        
        return $pdf->download($nomeArquivo);
    }

    /**
     * Exporta relatório de itens para reposição em Excel
     */
    public function exportarItensReposicaoExcel(Evento $evento)
    {
        $evento->load(['itens.categoria']);
        
        // Calcular necessidades de reposição
        $itensReposicao = [];
        
        foreach ($evento->itens as $item) {
            $estoqueAtual = $item->estoque_atual ?? 0;
            $quantidadeNecessaria = $item->pivot->quantidade ?? 0;
            
            if ($estoqueAtual < $quantidadeNecessaria) {
                $quantidadeComprar = $quantidadeNecessaria - $estoqueAtual;
                $custoEstimado = $quantidadeComprar * ($item->preco_unitario ?? 0);
                
                $criticidade = $this->calcularCriticidade($estoqueAtual, $quantidadeNecessaria);
                $prioridade = $this->definirPrioridade($criticidade);
                
                $itensReposicao[] = [
                    'nome' => $item->nome,
                    'categoria' => $item->categoria->nome ?? 'Sem categoria',
                    'estoque_atual' => $estoqueAtual,
                    'quantidade_necessaria' => $quantidadeNecessaria,
                    'quantidade_comprar' => $quantidadeComprar,
                    'unidade_medida' => $item->unidade_medida ?? 'un',
                    'prioridade' => $prioridade,
                    'criticidade' => $criticidade,
                    'custo_estimado' => $custoEstimado
                ];
            }
        }
        
        $nomeArquivo = 'itens-reposicao-' . $evento->nome . '-' . now()->format('Y-m-d') . '.xlsx';
        
        return Excel::download(new RelatorioExport($itensReposicao, 'itens-reposicao', $evento), $nomeArquivo);
    }

    /**
     * Exporta relatório de alertas de estoque em PDF
     */
    public function exportarAlertasEstoquePdf(Evento $evento)
    {
        $evento->load(['itens.categoria']);
        
        // Calcular alertas de estoque
        $alertas = [];
        $contadores = ['criticos' => 0, 'alertas' => 0, 'adequados' => 0, 'total' => 0];
        
        foreach ($evento->itens as $item) {
            $estoqueAtual = $item->estoque_atual ?? 0;
            $quantidadeNecessaria = $item->pivot->quantidade ?? 0;
            
            $nivelAlerta = 'adequado';
            $disponivel = true;
            $acaoRecomendada = 'Monitorar';
            
            if ($estoqueAtual <= 0) {
                $nivelAlerta = 'critico';
                $disponivel = false;
                $acaoRecomendada = 'Comprar urgente';
                $contadores['criticos']++;
            } elseif ($estoqueAtual < $quantidadeNecessaria) {
                $nivelAlerta = 'alerta';
                $disponivel = false;
                $acaoRecomendada = 'Reabastecer';
                $contadores['alertas']++;
            } else {
                $contadores['adequados']++;
            }
            
            $contadores['total']++;
            
            $alertas[] = [
                'nome' => $item->nome,
                'categoria' => $item->categoria->nome ?? 'Sem categoria',
                'descricao' => $item->descricao,
                'estoque_atual' => $estoqueAtual,
                'quantidade_necessaria' => $quantidadeNecessaria,
                'unidade_medida' => $item->unidade_medida ?? 'un',
                'nivel_alerta' => $nivelAlerta,
                'disponivel' => $disponivel,
                'acao_recomendada' => $acaoRecomendada,
                'criticidade' => $this->calcularCriticidade($estoqueAtual, $quantidadeNecessaria)
            ];
        }
        
        $statusGeral = 'adequado';
        if ($contadores['criticos'] > 0) {
            $statusGeral = 'critico';
        } elseif ($contadores['alertas'] > 0) {
            $statusGeral = 'alerta';
        }
        
        $alertasCriticos = collect($alertas)->where('nivel_alerta', 'critico')->toArray();
        
        $dados = [
            'evento' => $evento,
            'alertas' => $alertas,
            'alertasCriticos' => $alertasCriticos,
            'contadores' => $contadores,
            'statusGeral' => $statusGeral,
            'dataGeracao' => now()->format('d/m/Y H:i')
        ];
        
        $pdf = Pdf::loadView('relatorios.pdf.alertas-estoque', $dados);
        $pdf->setPaper('A4', 'portrait');
        
        $nomeArquivo = 'alertas-estoque-' . $evento->nome . '-' . now()->format('Y-m-d') . '.pdf';
        
        return $pdf->download($nomeArquivo);
    }

    /**
     * Exporta relatório de alertas de estoque em Excel
     */
    public function exportarAlertasEstoqueExcel(Evento $evento)
    {
        $evento->load(['itens.categoria']);
        
        // Calcular alertas de estoque
        $alertas = [];
        
        foreach ($evento->itens as $item) {
            $estoqueAtual = $item->estoque_atual ?? 0;
            $quantidadeNecessaria = $item->pivot->quantidade ?? 0;
            
            $nivelAlerta = 'adequado';
            $disponivel = true;
            $acaoRecomendada = 'Monitorar';
            
            if ($estoqueAtual <= 0) {
                $nivelAlerta = 'critico';
                $disponivel = false;
                $acaoRecomendada = 'Comprar urgente';
            } elseif ($estoqueAtual < $quantidadeNecessaria) {
                $nivelAlerta = 'alerta';
                $disponivel = false;
                $acaoRecomendada = 'Reabastecer';
            }
            
            $alertas[] = [
                'nome' => $item->nome,
                'categoria' => $item->categoria->nome ?? 'Sem categoria',
                'descricao' => $item->descricao,
                'estoque_atual' => $estoqueAtual,
                'quantidade_necessaria' => $quantidadeNecessaria,
                'unidade_medida' => $item->unidade_medida ?? 'un',
                'nivel_alerta' => $nivelAlerta,
                'disponivel' => $disponivel,
                'acao_recomendada' => $acaoRecomendada,
                'criticidade' => $this->calcularCriticidade($estoqueAtual, $quantidadeNecessaria)
            ];
        }
        
        $nomeArquivo = 'alertas-estoque-' . $evento->nome . '-' . now()->format('Y-m-d') . '.xlsx';
        
        return Excel::download(new RelatorioExport($alertas, 'alertas-estoque', $evento), $nomeArquivo);
    }

    /**
     * Define a prioridade baseada na criticidade
     */
    private function definirPrioridade($criticidade)
    {
        if ($criticidade >= 4) {
            return 'critico';
        } elseif ($criticidade >= 2) {
            return 'alta';
        } else {
            return 'normal';
        }
    }

    /**
     * Exporta relatório de coquetéis detalhado em PDF
     * 
     * @param Evento $evento
     * @return \Illuminate\Http\Response
     */
    public function exportarCoqueteisDetalhadoPdf(Evento $evento)
    {
        // Buscar coquetéis do evento com ingredientes
        $coqueteis = DB::table('coquetel_evento')
            ->join('coqueteis', 'coquetel_evento.coquetel_id', '=', 'coqueteis.id')
            ->where('coquetel_evento.evento_id', $evento->id)
            ->select('coqueteis.*', 'coquetel_evento.quantidade_coquetel as quantidade_estimada')
            ->get();

        foreach ($coqueteis as $coquetel) {
            $coquetel->ingredientes = DB::table('coquetel_item')
                ->join('itens', 'coquetel_item.item_id', '=', 'itens.id')
                ->where('coquetel_item.coquetel_id', $coquetel->id)
                ->select('itens.*', 'coquetel_item.quantidade')
                ->get();
        }

        $pdf = Pdf::loadView('relatorios.pdf.coqueteis-detalhado', compact('evento', 'coqueteis'));
        
        return $pdf->download("relatorio-coqueteis-detalhado-{$evento->nome}.pdf");
    }

    /**
     * Exporta relatório de coquetéis detalhado em Excel
     * 
     * @param Evento $evento
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportarCoqueteisDetalhadoExcel(Evento $evento)
    {
        // Buscar coquetéis do evento com ingredientes
        $coqueteis = DB::table('coquetel_evento')
            ->join('coqueteis', 'coquetel_evento.coquetel_id', '=', 'coqueteis.id')
            ->where('coquetel_evento.evento_id', $evento->id)
            ->select('coqueteis.*', 'coquetel_evento.quantidade_coquetel as quantidade_estimada')
            ->get();

        foreach ($coqueteis as $coquetel) {
            $coquetel->ingredientes = DB::table('coquetel_item')
                ->join('itens', 'coquetel_item.item_id', '=', 'itens.id')
                ->where('coquetel_item.coquetel_id', $coquetel->id)
                ->select('itens.*', 'coquetel_item.quantidade')
                ->get();
        }

        return Excel::download(
            new RelatorioExport(compact('evento', 'coqueteis'), 'coqueteis-detalhado', $evento), 
            "relatorio-coqueteis-detalhado-{$evento->nome}.xlsx"
        );
    }

    /**
     * Agrupa itens por categoria para relatórios
     * 
     * @param \Illuminate\Support\Collection $itens Coleção de itens
     * @return array Itens agrupados por categoria
     */
    private function agruparPorCategoria($itens)
    {
        return $itens->groupBy(function ($item) {
            return $item['categoria'] ?? 'Sem categoria';
        })->toArray();
    }
    
    /**
     * Define o tipo de alerta baseado na disponibilidade e tempo
     * 
     * @param int $quantidadeDisponivel
     * @param int $quantidadeNecessaria
     * @param int $diasParaEvento
     * @return string
     */
    private function definirTipoAlerta(int $quantidadeDisponivel, int $quantidadeNecessaria, int $diasParaEvento): string
    {
        if ($quantidadeDisponivel == 0 && $diasParaEvento <= 3) {
            return 'emergencia';
        } elseif ($quantidadeDisponivel == 0 && $diasParaEvento <= 7) {
            return 'urgente';
        } elseif ($quantidadeDisponivel < ($quantidadeNecessaria * 0.5) && $diasParaEvento <= 5) {
            return 'urgente';
        } elseif ($quantidadeDisponivel < $quantidadeNecessaria && $diasParaEvento <= 10) {
            return 'atencao';
        } else {
            return 'monitorar';
        }
    }
    
    /**
     * Define ação recomendada baseada no tipo de alerta
     * 
     * @param string $tipoAlerta
     * @param int $diasParaEvento
     * @return string
     */
    private function definirAcaoRecomendada(string $tipoAlerta, int $diasParaEvento): string
    {
        switch ($tipoAlerta) {
            case 'emergencia':
                return 'COMPRA IMEDIATA - Contatar fornecedor urgentemente';
            case 'urgente':
                return 'Compra prioritária - Agendar para hoje/amanhã';
            case 'atencao':
                return 'Programar compra nos próximos 2-3 dias';
            case 'monitorar':
                return 'Monitorar estoque e programar compra';
            default:
                return 'Avaliar necessidade de compra';
        }
    }
}
