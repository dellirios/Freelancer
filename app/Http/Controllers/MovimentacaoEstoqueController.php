<?php

namespace App\Http\Controllers;

use App\Models\MovimentacaoEstoque;
use App\Models\Item;
use App\Models\Evento;
use App\Services\EstoqueService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

/**
 * Controller para gerenciamento de movimentações de estoque
 * 
 * Implementa consultas e relatórios de movimentações
 */
class MovimentacaoEstoqueController extends Controller
{
    /**
     * Serviço de estoque
     * 
     * @var EstoqueService
     */
    protected EstoqueService $estoqueService;

    /**
     * Construtor do controller
     * 
     * @param EstoqueService $estoqueService
     */
    public function __construct(EstoqueService $estoqueService)
    {
        $this->estoqueService = $estoqueService;
    }

    /**
     * Exibe listagem de movimentações com filtros
     * 
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        try {
            $query = MovimentacaoEstoque::with([
                'item:id,nome,unidade_medida',
                'evento:id,nome'
            ])->select('id', 'item_id', 'tipo', 'quantidade', 'data_movimentacao', 'referencia_evento_id', 'observacoes', 'created_at');

            // Filtro por tipo de movimentação
            if ($request->filled('tipo')) {
                if ($request->tipo === 'entrada') {
                    $query->entradas();
                } elseif ($request->tipo === 'saida') {
                    $query->saidas();
                }
            }

            // Filtro por item
            if ($request->filled('item_id')) {
                $query->where('item_id', $request->item_id);
            }

            // Filtro por evento
            if ($request->filled('evento_id')) {
                $query->comEvento($request->evento_id);
            }

            // Filtro por período
            if ($request->filled('data_inicio') && $request->filled('data_fim')) {
                $query->porPeriodo($request->data_inicio, $request->data_fim);
            } elseif ($request->filled('periodo_preset')) {
                $this->aplicarPeriodoPreset($query, $request->periodo_preset);
            }

            // Filtro por busca em observações
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where('observacoes', 'like', "%{$search}%");
            }

            $movimentacoes = $query->orderBy('data_movimentacao', 'desc')
                ->paginate(20)
                ->withQueryString();

            // Dados para os filtros
            $itens = Item::select('id', 'nome')
                ->whereHas('movimentacoesEstoque')
                ->orderBy('nome')
                ->get();

            $eventos = Evento::select('id', 'nome')
                ->whereHas('movimentacoesEstoque')
                ->orderBy('nome')
                ->get();

            // Estatísticas rápidas
            $estatisticas = $this->calcularEstatisticas($request);

            return view('movimentacoes.index', compact(
                'movimentacoes',
                'itens',
                'eventos',
                'estatisticas'
            ));
        } catch (\Exception $e) {
            return view('movimentacoes.index', [
                'movimentacoes' => collect(),
                'itens' => collect(),
                'eventos' => collect(),
                'estatisticas' => [],
                'error' => 'Erro ao carregar movimentações: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Exibe histórico de movimentações por item
     * 
     * @param int $itemId
     * @return View|RedirectResponse
     */
    public function showByItem(int $itemId): View|RedirectResponse
    {
        try {
            $item = Item::with('categoria:id,nome')
                ->select('id', 'nome', 'unidade_medida', 'categoria_id')
                ->findOrFail($itemId);

            // Buscar estoque atual
            $estoque = $item->estoque;

            // Buscar movimentações do item
            $movimentacoes = MovimentacaoEstoque::where('item_id', $itemId)
                ->with('evento:id,nome')
                ->select('id', 'tipo', 'quantidade', 'data_movimentacao', 'referencia_evento_id', 'observacoes', 'motivo', 'fornecedor', 'created_at')
                ->orderBy('data_movimentacao', 'desc')
                ->paginate(20);

            // Calcular totais
            $totalEntradas = MovimentacaoEstoque::where('item_id', $itemId)
                ->where('tipo', 'entrada')
                ->sum('quantidade');

            $totalSaidas = MovimentacaoEstoque::where('item_id', $itemId)
                ->where('tipo', 'saida')
                ->sum('quantidade');

            return view('movimentacao-estoque.show', compact('item', 'estoque', 'movimentacoes', 'totalEntradas', 'totalSaidas'));
        } catch (\Exception $e) {
            return redirect()->route('estoque.index')
                ->with('error', 'Erro ao carregar histórico: ' . $e->getMessage());
        }
    }

    /**
     * Exibe detalhes de uma movimentação específica
     * 
     * @param MovimentacaoEstoque $movimentacaoEstoque
     * @return View|RedirectResponse
     */
    public function show(MovimentacaoEstoque $movimentacaoEstoque): View|RedirectResponse
    {
        try {
            $movimentacaoEstoque->load([
                'item:id,nome,unidade_medida,categoria_id',
                'item.categoria:id,nome',
                'evento:id,nome,data_evento'
            ]);

            // Buscar movimentações relacionadas do mesmo item
            $movimentacoesRelacionadas = MovimentacaoEstoque::where('item_id', $movimentacaoEstoque->item_id)
                ->where('id', '!=', $movimentacaoEstoque->id)
                ->with('evento:id,nome')
                ->select('id', 'tipo', 'quantidade', 'data_movimentacao', 'referencia_evento_id', 'observacoes', 'created_at')
                ->orderBy('data_movimentacao', 'desc')
                ->limit(5)
                ->get();

            return view('movimentacoes.show', compact('movimentacaoEstoque', 'movimentacoesRelacionadas'));
        } catch (\Exception $e) {
            return redirect()->route('movimentacoes.index')
                ->with('error', 'Erro ao carregar movimentação: ' . $e->getMessage());
        }
    }

    /**
     * Gera relatório de movimentações
     * 
     * @param Request $request
     * @return View|RedirectResponse
     */
    public function relatorio(Request $request): View|RedirectResponse
    {
        $request->validate([
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date|after_or_equal:data_inicio',
            'item_id' => 'nullable|exists:itens,id'
        ], [
            'data_inicio.required' => 'Data de início é obrigatória.',
            'data_fim.required' => 'Data de fim é obrigatória.',
            'data_fim.after_or_equal' => 'Data de fim deve ser posterior ou igual à data de início.',
            'item_id.exists' => 'Item selecionado não existe.'
        ]);

        try {
            $relatorio = $this->estoqueService->relatorioMovimentacoes(
                $request->data_inicio,
                $request->data_fim,
                $request->item_id
            );

            $item = null;
            if ($request->item_id) {
                $item = Item::select('id', 'nome', 'unidade_medida')->find($request->item_id);
            }

            return view('movimentacoes.relatorio', compact('relatorio', 'item'));
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Erro ao gerar relatório: ' . $e->getMessage());
        }
    }

    /**
     * Processa baixa de estoque por evento
     * 
     * @param Request $request
     * @param Evento $evento
     * @return RedirectResponse
     */
    public function baixarEstoquePorEvento(Request $request, Evento $evento): RedirectResponse
    {
        try {
            // Verificar se o evento já teve estoque baixado
            $jaProcessado = MovimentacaoEstoque::where('referencia_evento_id', $evento->id)
                ->where('tipo', 'saida')
                ->exists();

            if ($jaProcessado && !$request->has('forcar')) {
                return back()->with('warning', 'Este evento já teve o estoque processado. Use a opção "Forçar" se necessário.');
            }

            $resultado = $this->estoqueService->baixarEstoquePorEvento($evento);

            if ($resultado['sucesso']) {
                $message = $resultado['message'];
                if (!empty($resultado['alertas'])) {
                    $message .= ' Alertas: ' . implode('; ', $resultado['alertas']);
                }
                return back()->with('success', $message);
            } else {
                $errorMessage = $resultado['message'];
                if (!empty($resultado['erros'])) {
                    $errorMessage .= ' Erros: ' . implode('; ', $resultado['erros']);
                }
                return back()->with('error', $errorMessage);
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao processar baixa de estoque: ' . $e->getMessage());
        }
    }

    /**
     * Retorna dados de movimentações para API/AJAX
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function api(Request $request): JsonResponse
    {
        try {
            $query = MovimentacaoEstoque::with('item:id,nome')
                ->select('id', 'item_id', 'tipo', 'quantidade', 'data_movimentacao');

            // Filtros opcionais
            if ($request->filled('item_id')) {
                $query->where('item_id', $request->item_id);
            }

            if ($request->filled('tipo')) {
                $query->where('tipo', $request->tipo);
            }

            if ($request->filled('dias')) {
                $dias = (int) $request->dias;
                $query->where('data_movimentacao', '>=', now()->subDays($dias));
            }

            $movimentacoes = $query->orderBy('data_movimentacao', 'desc')
                ->limit(50)
                ->get()
                ->map(function ($movimentacao) {
                    return [
                        'id' => $movimentacao->id,
                        'item_nome' => $movimentacao->item->nome,
                        'tipo' => $movimentacao->tipo,
                        'quantidade' => (float) $movimentacao->quantidade,
                        'data' => $movimentacao->data_movimentacao->format('d/m/Y H:i')
                    ];
                });

            return response()->json($movimentacoes);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao carregar movimentações'], 500);
        }
    }

    /**
     * Retorna estatísticas de movimentações para dashboard
     * 
     * @return JsonResponse
     */
    public function estatisticas(): JsonResponse
    {
        try {
            $hoje = now()->format('Y-m-d');
            $ontem = now()->subDay()->format('Y-m-d');
            $semanaPassada = now()->subWeek()->format('Y-m-d');
            $mesPassado = now()->subMonth()->format('Y-m-d');

            $stats = [
                'hoje' => [
                    'entradas' => MovimentacaoEstoque::entradas()->porPeriodo($hoje, $hoje)->count(),
                    'saidas' => MovimentacaoEstoque::saidas()->porPeriodo($hoje, $hoje)->count()
                ],
                'ontem' => [
                    'entradas' => MovimentacaoEstoque::entradas()->porPeriodo($ontem, $ontem)->count(),
                    'saidas' => MovimentacaoEstoque::saidas()->porPeriodo($ontem, $ontem)->count()
                ],
                'ultima_semana' => [
                    'entradas' => MovimentacaoEstoque::entradas()->porPeriodo($semanaPassada, $hoje)->count(),
                    'saidas' => MovimentacaoEstoque::saidas()->porPeriodo($semanaPassada, $hoje)->count()
                ],
                'ultimo_mes' => [
                    'entradas' => MovimentacaoEstoque::entradas()->porPeriodo($mesPassado, $hoje)->count(),
                    'saidas' => MovimentacaoEstoque::saidas()->porPeriodo($mesPassado, $hoje)->count()
                ]
            ];

            return response()->json($stats);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao carregar estatísticas'], 500);
        }
    }

    /**
     * Aplica período preset à query
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $preset
     * @return void
     */
    private function aplicarPeriodoPreset($query, string $preset): void
    {
        switch ($preset) {
            case 'hoje':
                $query->porPeriodo(now()->format('Y-m-d'), now()->format('Y-m-d'));
                break;
            case 'ontem':
                $ontem = now()->subDay()->format('Y-m-d');
                $query->porPeriodo($ontem, $ontem);
                break;
            case 'ultima_semana':
                $query->porPeriodo(now()->subWeek()->format('Y-m-d'), now()->format('Y-m-d'));
                break;
            case 'ultimo_mes':
                $query->porPeriodo(now()->subMonth()->format('Y-m-d'), now()->format('Y-m-d'));
                break;
            case 'ultimos_3_meses':
                $query->porPeriodo(now()->subMonths(3)->format('Y-m-d'), now()->format('Y-m-d'));
                break;
        }
    }

    /**
     * Calcula estatísticas baseadas nos filtros aplicados
     * 
     * @param Request $request
     * @return array
     */
    private function calcularEstatisticas(Request $request): array
    {
        try {
            $query = MovimentacaoEstoque::query();

            // Aplicar os mesmos filtros da listagem
            if ($request->filled('tipo')) {
                if ($request->tipo === 'entrada') {
                    $query->entradas();
                } elseif ($request->tipo === 'saida') {
                    $query->saidas();
                }
            }

            if ($request->filled('item_id')) {
                $query->where('item_id', $request->item_id);
            }

            if ($request->filled('evento_id')) {
                $query->comEvento($request->evento_id);
            }

            if ($request->filled('data_inicio') && $request->filled('data_fim')) {
                $query->porPeriodo($request->data_inicio, $request->data_fim);
            } elseif ($request->filled('periodo_preset')) {
                $this->aplicarPeriodoPreset($query, $request->periodo_preset);
            }

            return [
                'total' => $query->count(),
                'entradas' => (clone $query)->entradas()->sum('quantidade'),
                'saidas' => (clone $query)->saidas()->sum('quantidade'),
                'itens_distintos' => (clone $query)->distinct('item_id')->count('item_id')
            ];
        } catch (\Exception $e) {
            return [
                'total' => 0,
                'entradas' => 0,
                'saidas' => 0,
                'itens_distintos' => 0
            ];
        }
    }
}