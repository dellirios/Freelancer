<?php

namespace App\Http\Controllers;

use App\Models\Estoque;
use App\Models\Evento;
use App\Models\Item;
use App\Models\MovimentacaoEstoque;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\EstoqueNotificationService;
use Illuminate\Validation\Rule;

/**
 * Controller para gerenciamento de estoque
 * 
 * Implementa CRUD e operações de entrada/saída de itens
 */
class EstoqueController extends Controller
{
    /**
     * Exibe listagem de estoque com alertas de estoque mínimo
     * 
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        try {
            $query = Estoque::with(['item:id,nome,unidade_medida,categoria_id', 'item.categoria:id,nome', 'item.modosPreparoOpcoes'])
                ->select('id', 'item_id', 'quantidade', 'estoque_minimo', 'updated_at');

            // Filtro por status de estoque
            if ($request->filled('status')) {
                switch ($request->status) {
                    case 'baixo':
                        $query->abaixoMinimo();
                        break;
                    case 'normal':
                        $query->whereRaw('quantidade >= estoque_minimo');
                        break;
                }
            }

            // Filtro por busca de item
            if ($request->filled('search')) {
                $search = $request->search;
                $query->whereHas('item', function($q) use ($search) {
                    $q->where('nome', 'like', "%{$search}%");
                });
            }

            $estoques = $query->orderBy('quantidade', 'asc')
                ->paginate(15)
                ->withQueryString();

            // Buscar alertas de estoque crítico e baixo
            $alertasCriticos = Estoque::with(['item:id,nome,unidade_medida,categoria_id', 'item.categoria:id,nome'])
                ->whereRaw('quantidade <= 0')
                ->get();

            $alertasBaixos = Estoque::with(['item:id,nome,unidade_medida,categoria_id', 'item.categoria:id,nome'])
                 ->whereRaw('quantidade > 0 AND quantidade <= estoque_minimo')
                 ->get();

            // Integrar estoque de modo_preparo_opcoes
            $this->integrarEstoqueModoPreparoOpcoes();

            return view('estoque.index', compact('estoques', 'alertasCriticos', 'alertasBaixos'));
        } catch (\Exception $e) {
            return view('estoque.index', [
                'estoques' => collect(),
                'alertasCriticos' => collect(),
                'alertasBaixos' => collect(),
                'error' => 'Erro ao carregar estoque: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Exibe formulário para criar novo registro de estoque
     * 
     * @return View|RedirectResponse
     */
    public function create(): View|RedirectResponse
    {
        try {
            // Buscar itens que ainda não têm estoque
            $itensDisponiveis = Item::whereDoesntHave('estoque')
                ->select('id', 'nome', 'unidade_medida')
                ->orderBy('nome')
                ->get();

            if ($itensDisponiveis->isEmpty()) {
                return redirect()->route('estoque.index')
                    ->with('info', 'Todos os itens já possuem registro de estoque.');
            }

            return view('estoque.create', compact('itensDisponiveis'));
        } catch (\Exception $e) {
            return redirect()->route('estoque.index')
                ->with('error', 'Erro ao carregar formulário: ' . $e->getMessage());
        }
    }

    /**
     * Armazena novo registro de estoque
     * 
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'item_id' => 'required|exists:itens,id|unique:estoques,item_id',
            'quantidade' => 'required|numeric|min:0|max:999999.99',
            'estoque_minimo' => 'required|numeric|min:0|max:999999.99'
        ], [
            'item_id.required' => 'Selecione um item.',
            'item_id.exists' => 'Item selecionado não existe.',
            'item_id.unique' => 'Este item já possui registro de estoque.',
            'quantidade.required' => 'A quantidade atual é obrigatória.',
            'quantidade.numeric' => 'Quantidade atual deve ser um número.',
            'quantidade.min' => 'Quantidade atual não pode ser negativa.',
            'estoque_minimo.required' => 'A quantidade mínima é obrigatória.',
            'estoque_minimo.numeric' => 'Quantidade mínima deve ser um número.',
            'estoque_minimo.min' => 'Quantidade mínima não pode ser negativa.'
        ]);

        try {
            DB::beginTransaction();

            $estoque = Estoque::create([
                'item_id' => $request->item_id,
                'quantidade' => $request->quantidade,
                'estoque_minimo' => $request->estoque_minimo
            ]);

            // Registrar movimentação inicial se quantidade > 0
            if ($request->quantidade > 0) {
                MovimentacaoEstoque::create([
                    'item_id' => $estoque->item_id,
                    'tipo' => 'entrada',
                    'quantidade' => $request->quantidade,
                    'data_movimentacao' => now(),
                    'observacoes' => 'Estoque inicial'
                ]);
            }

            DB::commit();

            return redirect()->route('estoque.show', $estoque)
                ->with('success', 'Registro de estoque criado com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Erro ao criar registro: ' . $e->getMessage());
        }
    }

    /**
     * Exibe detalhes de um registro de estoque
     * 
     * @param Estoque $estoque
     * @return View|RedirectResponse
     */
    public function show(Estoque $estoque): View|RedirectResponse
    {
        try {
            $estoque->load([
                'item:id,nome,unidade_medida,categoria_id',
                'item.categoria:id,nome'
            ]);

            // Buscar últimas movimentações
            $movimentacoes = MovimentacaoEstoque::where('item_id', $estoque->item_id)
                ->with('evento:id,nome')
                ->select('id', 'tipo', 'quantidade', 'data_movimentacao', 'observacoes', 'referencia_evento_id', 'created_at')
                ->orderBy('data_movimentacao', 'desc')
                ->limit(10)
                ->get();

            $isAbaixoMinimo = $estoque->isAbaixoMinimo();

            return view('estoque.show', compact('estoque', 'movimentacoes', 'isAbaixoMinimo'));
        } catch (\Exception $e) {
            return redirect()->route('estoque.index')
                ->with('error', 'Erro ao carregar registro: ' . $e->getMessage());
        }
    }

    /**
     * Exibe formulário para editar registro de estoque
     * 
     * @param Estoque $estoque
     * @return View|RedirectResponse
     */
    public function edit(Estoque $estoque): View|RedirectResponse
    {
        try {
            $estoque->load('item:id,nome,unidade_medida');
            
            return view('estoque.edit', compact('estoque'));
        } catch (\Exception $e) {
            return redirect()->route('estoque.index')
                ->with('error', 'Erro ao carregar formulário: ' . $e->getMessage());
        }
    }

    /**
     * Atualiza registro de estoque
     * 
     * @param Request $request
     * @param Estoque $estoque
     * @return RedirectResponse
     */
    public function update(Request $request, Estoque $estoque): RedirectResponse
    {
        $request->validate([
            'estoque_minimo' => 'required|numeric|min:0|max:999999.99'
        ], [
            'estoque_minimo.required' => 'A quantidade mínima é obrigatória.',
            'estoque_minimo.numeric' => 'Quantidade mínima deve ser um número.',
            'estoque_minimo.min' => 'Quantidade mínima não pode ser negativa.'
        ]);

        try {
            $estoque->update([
                'estoque_minimo' => $request->estoque_minimo
            ]);

            return redirect()->route('estoque.show', $estoque)
                ->with('success', 'Registro atualizado com sucesso!');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Erro ao atualizar registro: ' . $e->getMessage());
        }
    }

    /**
     * Remove registro de estoque
     * 
     * @param Estoque $estoque
     * @return RedirectResponse
     */
    public function destroy(Estoque $estoque): RedirectResponse
    {
        try {
            // Verificar se há movimentações associadas
            if (MovimentacaoEstoque::where('item_id', $estoque->item_id)->exists()) {
                return back()->with('error', 'Não é possível excluir este registro pois existem movimentações associadas.');
            }

            $estoque->delete();

            return redirect()->route('estoque.index')
                ->with('success', 'Registro de estoque excluído com sucesso!');

        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao excluir registro. Tente novamente.');
        }
    }

    /**
     * Exibe o formulário de entrada de estoque
     */
    /**
     * Exibe formulário de entrada de estoque
     * 
     * @return View|RedirectResponse
     */
    public function entrada()
    {
        Log::info('EstoqueController@entrada - Método chamado', [
            'timestamp' => now(),
            'user_id' => Auth::user()?->id,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
        
        try {
            Log::info('EstoqueController@entrada - Buscando itens do banco');
            
            $itens = Item::with('categoria')->orderBy('nome')->get();
            
            Log::info('EstoqueController@entrada - Itens carregados com sucesso', [
                'total_itens' => $itens->count()
            ]);
            
            Log::info('EstoqueController@entrada - Retornando view estoque.entrada');
            
            return view('estoque.entrada', compact('itens'));
        } catch (\Exception $e) {
            Log::error('EstoqueController@entrada - Erro capturado', [
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'stack_trace' => $e->getTraceAsString()
            ]);
            
            return back()->with('error', 'Erro ao carregar formulário: ' . $e->getMessage());
        }
    }

    /**
     * Processa a entrada de estoque com validações robustas
     * 
     * @param Request $request
     * @return RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function processarEntrada(Request $request)
    {
        // Validações aprimoradas com mensagens personalizadas
        $request->validate([
            'item_id' => 'required|exists:itens,id',
            'quantidade' => 'required|numeric|min:0.01',
            'custo_unitario' => 'nullable|numeric|min:0',
            'fornecedor' => 'nullable|string|max:255',
            'observacoes' => 'nullable|string|max:1000'
        ], [
            'item_id.required' => 'O item é obrigatório.',
            'item_id.exists' => 'Item selecionado não existe.',
            'quantidade.required' => 'A quantidade é obrigatória.',
            'quantidade.numeric' => 'Quantidade deve ser um número válido.',
            'quantidade.min' => 'Quantidade deve ser maior que zero.',
            'custo_unitario.numeric' => 'Custo unitário deve ser um número válido.',
            'custo_unitario.min' => 'Custo unitário não pode ser negativo.',
            'fornecedor.max' => 'Nome do fornecedor não pode exceder 255 caracteres.',
            'observacoes.max' => 'Observações não podem exceder 1000 caracteres.'
        ]);

        // Log da operação
        Log::info('EstoqueController@processarEntrada - Iniciando processamento', [
            'item_id' => $request->item_id,
            'quantidade' => $request->quantidade,
            'custo_unitario' => $request->custo_unitario,
            'user_id' => Auth::user()?->id
        ]);

        try {
            DB::beginTransaction();

            // Verificar se o item existe e está ativo
            $item = Item::find($request->item_id);
            if (!$item) {
                throw new \Exception('Item não encontrado.');
            }

            // Buscar ou criar registro de estoque
            $estoque = Estoque::firstOrCreate(
                ['item_id' => $request->item_id],
                ['quantidade' => 0, 'estoque_minimo' => 10]
            );

            // Atualizar quantidade
            $quantidadeAnterior = $estoque->quantidade;
            $estoque->quantidade = $estoque->quantidade + $request->quantidade;
            $estoque->save();

            // Registrar movimentação
            MovimentacaoEstoque::create([
                'item_id' => $request->item_id,
                'tipo' => 'entrada',
                'quantidade' => $request->quantidade,
                'custo_unitario' => $request->custo_unitario ?? 0,
                'fornecedor' => $request->fornecedor,
                'observacoes' => $request->observacoes,
                'saldo_apos_movimentacao' => $estoque->quantidade,
                'data_movimentacao' => now()
            ]);

            DB::commit();

            Log::info('EstoqueController@processarEntrada - Entrada processada com sucesso', [
                'item_id' => $request->item_id,
                'quantidade_anterior' => $quantidadeAnterior,
                'quantidade_atual' => $estoque->quantidade
            ]);

            // Verificar se é uma requisição AJAX
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Entrada de estoque registrada com sucesso!',
                    'data' => [
                        'item_id' => $request->item_id,
                        'item_nome' => $item->nome,
                        'quantidade_anterior' => $quantidadeAnterior,
                        'quantidade_atual' => $estoque->quantidade,
                        'quantidade_entrada' => $request->quantidade
                    ]
                ]);
            }

            return redirect()->route('estoque.index')
                ->with('success', 'Entrada de estoque registrada com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('EstoqueController@processarEntrada - Erro ao processar entrada', [
                'error_message' => $e->getMessage(),
                'item_id' => $request->item_id,
                'quantidade' => $request->quantidade,
                'user_id' => Auth::user()?->id
            ]);
            
            // Verificar se é uma requisição AJAX
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao processar entrada: ' . $e->getMessage()
                ], 422);
            }
            
            return back()->withInput()
                ->with('error', 'Erro ao processar entrada: ' . $e->getMessage());
        }
    }

    /**
     * Exibe formulário de saída de estoque
     * 
     * @return View|RedirectResponse
     */
    public function saida()
    {
        Log::info('EstoqueController@saida - Método chamado', [
            'timestamp' => now(),
            'user_id' => Auth::user()?->id,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
        
        try {
            Log::info('EstoqueController@saida - Buscando estoques com quantidade > 0');
            
            $estoques = Estoque::with(['item:id,nome,unidade_medida,categoria_id', 'item.categoria:id,nome'])
                ->where('quantidade', '>', 0)
                ->orderBy('item_id')
                ->get();
            
            Log::info('EstoqueController@saida - Estoques carregados', [
                'total_estoques' => $estoques->count()
            ]);
            
            Log::info('EstoqueController@saida - Buscando eventos ativos');
            
            $eventos = Evento::where('status', 'planejado')
                ->orWhere('status', 'confirmado')
                ->orderBy('data_evento')
                ->get();
            
            Log::info('EstoqueController@saida - Eventos carregados', [
                'total_eventos' => $eventos->count()
            ]);
            
            Log::info('EstoqueController@saida - Retornando view estoque.saida');

            return view('estoque.saida', compact('estoques', 'eventos'));
        } catch (\Exception $e) {
            Log::error('EstoqueController@saida - Erro capturado', [
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'stack_trace' => $e->getTraceAsString()
            ]);
            
            return back()->with('error', 'Erro ao carregar formulário: ' . $e->getMessage());
        }
    }

    /**
     * Processa a saída de estoque com validações completas
     * 
     * @param Request $request
     * @return RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function processarSaida(Request $request)
    {
        // Validações aprimoradas com mensagens personalizadas
        $request->validate([
            'item_id' => 'required|exists:itens,id',
            'quantidade' => 'required|numeric|min:0.01|max:999999.99',
            'motivo' => 'nullable|in:evento,producao,vencimento,perda,transferencia,outros',
            'evento_id' => 'nullable|exists:eventos,id',
            'observacoes' => 'nullable|string|max:1000'
        ], [
            'item_id.required' => 'O item é obrigatório.',
            'item_id.exists' => 'Item selecionado não existe.',
            'quantidade.required' => 'A quantidade é obrigatória.',
            'quantidade.numeric' => 'Quantidade deve ser um número válido.',
            'quantidade.min' => 'Quantidade deve ser maior que zero.',
            'quantidade.max' => 'Quantidade não pode exceder 999.999,99.',
            'motivo.in' => 'Motivo selecionado é inválido.',
            'evento_id.exists' => 'Evento selecionado não existe.',
            'observacoes.max' => 'Observações não podem exceder 1000 caracteres.'
        ]);

        // Validação condicional: se motivo for 'evento', evento_id é obrigatório
        if ($request->motivo === 'evento' && !$request->evento_id) {
            $errorMessage = 'Para saídas por evento, é obrigatório selecionar um evento.';
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 422);
            }
            
            return back()->withInput()->with('error', $errorMessage);
        }

        // Log da operação
        Log::info('EstoqueController@processarSaida - Iniciando processamento', [
            'item_id' => $request->item_id,
            'quantidade' => $request->quantidade,
            'motivo' => $request->motivo,
            'evento_id' => $request->evento_id,
            'user_id' => Auth::user()?->id
        ]);

        try {
            DB::beginTransaction();

            // Verificar se o item existe e está ativo
            $item = Item::find($request->item_id);
            if (!$item) {
                throw new \Exception('Item não encontrado.');
            }

            // Buscar estoque
            $estoque = Estoque::where('item_id', $request->item_id)->first();
            
            if (!$estoque) {
                throw new \Exception('Item não encontrado no estoque.');
            }

            // Verificar se há estoque suficiente
            if ($estoque->quantidade < $request->quantidade) {
                throw new \Exception(sprintf(
                    'Estoque insuficiente. Disponível: %.2f %s, Solicitado: %.2f %s',
                    $estoque->quantidade,
                    $item->unidade_medida,
                    $request->quantidade,
                    $item->unidade_medida
                ));
            }

            // Calcular quantidade após saída
            $quantidadeAnterior = $estoque->quantidade;
            $quantidadeAposSaida = $estoque->quantidade - $request->quantidade;

            // Verificar se ficará abaixo do estoque mínimo
            $alertaEstoqueMinimo = false;
            if ($quantidadeAposSaida < $estoque->estoque_minimo) {
                $alertaEstoqueMinimo = true;
                Log::warning('EstoqueController@processarSaida - Estoque ficará abaixo do mínimo', [
                    'item_id' => $request->item_id,
                    'item_nome' => $item->nome,
                    'quantidade_atual' => $estoque->quantidade,
                    'quantidade_apos_saida' => $quantidadeAposSaida,
                    'estoque_minimo' => $estoque->estoque_minimo
                ]);
            }

            // Atualizar quantidade
            $estoque->quantidade = $quantidadeAposSaida;
            $estoque->save();

            // Registrar movimentação
            MovimentacaoEstoque::create([
                'item_id' => $request->item_id,
                'tipo' => 'saida',
                'quantidade' => $request->quantidade,
                'motivo' => $request->motivo ?? 'outros',
                'evento_id' => $request->evento_id,
                'observacoes' => $request->observacoes,
                'saldo_apos_movimentacao' => $estoque->quantidade,
                'data_movimentacao' => now()
            ]);

            DB::commit();

            Log::info('EstoqueController@processarSaida - Saída processada com sucesso', [
                'item_id' => $request->item_id,
                'quantidade_anterior' => $quantidadeAnterior,
                'quantidade_atual' => $estoque->quantidade,
                'alerta_estoque_minimo' => $alertaEstoqueMinimo
            ]);

            // Enviar notificação automática se estoque ficou baixo
            if ($alertaEstoqueMinimo) {
                try {
                    $notificationService = new EstoqueNotificationService();
                    $notificationService->enviarNotificacaoImediata(
                        $request->item_id,
                        $estoque->quantidade,
                        $estoque->estoque_minimo
                    );
                } catch (\Exception $e) {
                    Log::error('EstoqueController@processarSaida - Erro ao enviar notificação', [
                        'item_id' => $request->item_id,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            // Preparar mensagem de sucesso com alerta se necessário
            $mensagemSucesso = 'Saída de estoque registrada com sucesso!';
            if ($alertaEstoqueMinimo) {
                $mensagemSucesso .= sprintf(
                    ' ATENÇÃO: O estoque do item "%s" ficou abaixo do mínimo (%.2f). Quantidade atual: %.2f.',
                    $item->nome,
                    $estoque->estoque_minimo,
                    $estoque->quantidade
                );
            }

            // Verificar se é uma requisição AJAX
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $mensagemSucesso,
                    'data' => [
                        'item_id' => $request->item_id,
                        'item_nome' => $item->nome,
                        'quantidade_anterior' => $quantidadeAnterior,
                        'quantidade_atual' => $estoque->quantidade,
                        'quantidade_saida' => $request->quantidade,
                        'alerta_estoque_minimo' => $alertaEstoqueMinimo
                    ]
                ]);
            }

            return redirect()->route('estoque.index')
                ->with($alertaEstoqueMinimo ? 'warning' : 'success', $mensagemSucesso);
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('EstoqueController@processarSaida - Erro ao processar saída', [
                'error_message' => $e->getMessage(),
                'item_id' => $request->item_id,
                'quantidade' => $request->quantidade,
                'motivo' => $request->motivo,
                'user_id' => Auth::user()?->id
            ]);
            
            // Verificar se é uma requisição AJAX
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao processar saída: ' . $e->getMessage()
                ], 422);
            }
            
            return back()->withInput()
                ->with('error', 'Erro ao processar saída: ' . $e->getMessage());
        }
    }

    /**
     * Processa entrada de itens no estoque
     * 
     * @param Request $request
     * @param Estoque $estoque
     * @return RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function processarEntradaItem(Request $request, Estoque $estoque)
    {
        $request->validate([
            'quantidade' => 'required|numeric|min:0.01|max:999999.99',
            'observacoes' => 'nullable|string|max:500'
        ], [
            'quantidade.required' => 'A quantidade é obrigatória.',
            'quantidade.numeric' => 'Quantidade deve ser um número.',
            'quantidade.min' => 'Quantidade deve ser maior que zero.',
            'observacoes.max' => 'Observações não podem exceder 500 caracteres.'
        ]);

        try {
            DB::beginTransaction();

            // Guardar quantidade anterior para log
            $quantidadeAnterior = $estoque->quantidade;

            // Adicionar quantidade ao estoque
            $estoque->adicionarQuantidade($request->quantidade);

            // Registrar movimentação
            MovimentacaoEstoque::create([
                'item_id' => $estoque->item_id,
                'tipo' => 'entrada',
                'quantidade' => $request->quantidade,
                'data_movimentacao' => now(),
                'observacoes' => $request->observacoes ?? 'Entrada manual',
                'saldo_apos_movimentacao' => $estoque->quantidade
            ]);

            DB::commit();

            // Log da operação
            Log::info('EstoqueController@processarEntradaItem - Entrada processada com sucesso', [
                'item_id' => $estoque->item_id,
                'item_nome' => $estoque->item->nome,
                'quantidade_anterior' => $quantidadeAnterior,
                'quantidade_atual' => $estoque->quantidade,
                'quantidade_entrada' => $request->quantidade,
                'user_id' => Auth::user()?->id
            ]);

            // Retornar JSON se for requisição AJAX
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Entrada registrada com sucesso!',
                    'data' => [
                        'item_id' => $estoque->item_id,
                        'item_nome' => $estoque->item->nome,
                        'quantidade_anterior' => $quantidadeAnterior,
                        'quantidade_atual' => $estoque->quantidade,
                        'quantidade_entrada' => $request->quantidade
                    ]
                ]);
            }

            return back()->with('success', 'Entrada registrada com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('EstoqueController@processarEntradaItem - Erro ao processar entrada', [
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'item_id' => $estoque->item_id ?? null,
                'user_id' => Auth::user()?->id
            ]);

            // Retornar JSON se for requisição AJAX
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao registrar entrada: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Erro ao registrar entrada: ' . $e->getMessage());
        }
    }

    /**
     * Processa saída de itens do estoque
     * 
     * @param Request $request
     * @param Estoque $estoque
     * @return RedirectResponse
     */
    public function processarSaidaItem(Request $request, Estoque $estoque): RedirectResponse
    {
        $request->validate([
            'quantidade' => 'required|numeric|min:0.01|max:' . $estoque->quantidade,
            'observacoes' => 'nullable|string|max:500'
        ], [
            'quantidade.required' => 'A quantidade é obrigatória.',
            'quantidade.numeric' => 'Quantidade deve ser um número.',
            'quantidade.min' => 'Quantidade deve ser maior que zero.',
            'quantidade.max' => 'Quantidade não pode ser maior que o estoque atual (' . $estoque->quantidade . ').',
            'observacoes.max' => 'Observações não podem exceder 500 caracteres.'
        ]);

        try {
            DB::beginTransaction();

            // Remover quantidade do estoque
            $estoque->removerQuantidade($request->quantidade);

            // Registrar movimentação
            MovimentacaoEstoque::create([
                'item_id' => $estoque->item_id,
                'tipo' => 'saida',
                'quantidade' => $request->quantidade,
                'data_movimentacao' => now(),
                'observacoes' => $request->observacoes ?? 'Saída manual'
            ]);

            DB::commit();

            return back()->with('success', 'Saída registrada com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao registrar saída: ' . $e->getMessage());
        }
    }

    /**
     * Retorna dados de estoque para API/AJAX
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function api()
    {
        try {
            $estoques = Estoque::with('item:id,nome,unidade_medida')
                ->select('id', 'item_id', 'quantidade', 'estoque_minimo')
                ->get()
                ->map(function ($estoque) {
                    return [
                        'id' => $estoque->id,
                        'item_id' => $estoque->item_id,
                        'item_nome' => $estoque->item->nome,
                        'quantidade' => (float) $estoque->quantidade,
                         'estoque_minimo' => (float) $estoque->estoque_minimo,
                        'is_abaixo_minimo' => $estoque->isAbaixoMinimo()
                    ];
                });

            return response()->json($estoques);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao carregar dados de estoque'], 500);
        }
    }

    /**
     * Integra o estoque de modo_preparo_opcoes ao estoque de itens
     * 
     * @return void
     */
    private function integrarEstoqueModoPreparoOpcoes(): void
    {
        try {
            Log::info('EstoqueController - Iniciando integração de estoque modo_preparo_opcoes');
            
            // Buscar todos os itens que têm modo_preparo_opcoes
            $itensComModosPreparo = Item::with('modosPreparoOpcoes')
                ->whereHas('modosPreparoOpcoes')
                ->get();
            
            foreach ($itensComModosPreparo as $item) {
                // Buscar ou criar registro de estoque para o item
                $estoque = Estoque::firstOrCreate(
                    ['item_id' => $item->id],
                    ['quantidade' => 0, 'estoque_minimo' => 10]
                );
                
                // Somar quantidades dos modo_preparo_opcoes
                $quantidadeTotal = $item->modosPreparoOpcoes->sum('quantidade_estoque');
                
                if ($quantidadeTotal > 0) {
                    // Atualizar quantidade no estoque principal
                    $diferenca = $quantidadeTotal - $estoque->quantidade;
                    
                    if ($diferenca != 0) {
                        $estoque->quantidade = $quantidadeTotal;
                        $estoque->save();
                        
                        // Registrar movimentação se houve alteração
                        MovimentacaoEstoque::create([
                            'item_id' => $item->id,
                            'tipo' => $diferenca > 0 ? 'entrada' : 'saida',
                            'quantidade' => abs($diferenca),
                            'data_movimentacao' => now(),
                            'observacoes' => 'Integração automática de modo_preparo_opcoes'
                        ]);
                        
                        Log::info('EstoqueController - Estoque integrado', [
                            'item_id' => $item->id,
                            'item_nome' => $item->nome,
                            'quantidade_anterior' => $estoque->quantidade - $diferenca,
                            'quantidade_nova' => $estoque->quantidade,
                            'diferenca' => $diferenca
                        ]);
                    }
                }
            }
            
            Log::info('EstoqueController - Integração de estoque modo_preparo_opcoes concluída');
        } catch (\Exception $e) {
            Log::error('EstoqueController - Erro na integração de estoque modo_preparo_opcoes', [
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine()
            ]);
        }
    }

    /**
     * Atualiza o estoque mínimo de um item
     * 
     * @param Request $request
     * @param int $itemId - ID do item (não do estoque)
     * @return \Illuminate\Http\JsonResponse|RedirectResponse
     */
    public function atualizarEstoqueMinimo(Request $request, int $itemId)
    {
        try {
            // Validação dos dados
            $validated = $request->validate([
                'estoque_minimo' => 'required|numeric|min:0'
            ]);

            // Buscar o registro de estoque pelo item_id
            $estoque = Estoque::where('item_id', $itemId)->firstOrFail();
            
            // Armazenar valor anterior para log
            $estoqueAnterior = $estoque->estoque_minimo;
            
            // Atualizar estoque mínimo
            $estoque->estoque_minimo = $validated['estoque_minimo'];
            $estoque->save();
            
            // Log da operação
            Log::info('EstoqueController - Estoque mínimo atualizado', [
                'item_id' => $estoque->item_id,
                'item_nome' => $estoque->item->nome ?? 'N/A',
                'estoque_minimo_anterior' => $estoqueAnterior,
                'estoque_minimo_novo' => $estoque->estoque_minimo,
                'usuario_id' => Auth::id()
            ]);
            
            // Verificar se é requisição AJAX
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Estoque mínimo atualizado com sucesso!',
                    'data' => [
                        'id' => $estoque->id,
                        'estoque_minimo' => $estoque->estoque_minimo,
                        'item_nome' => $estoque->item->nome ?? 'N/A'
                    ]
                ]);
            }
            
            return redirect()->route('estoque.index')
                ->with('success', 'Estoque mínimo atualizado com sucesso!');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dados inválidos.',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
                
        } catch (\Exception $e) {
            Log::error('EstoqueController - Erro ao atualizar estoque mínimo', [
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'item_id' => $itemId ?? null,
                'usuario_id' => Auth::id()
            ]);
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro interno do servidor. Tente novamente.'
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Erro ao atualizar estoque mínimo. Tente novamente.');
        }
    }
}