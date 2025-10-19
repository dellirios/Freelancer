<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Coquetel;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

/**
 * Controller para gerenciamento de eventos
 * 
 * Implementa CRUD completo com validações e gestão de coquetéis
 * 
 * Propriedades mágicas utilizadas:
 * @property \Illuminate\Database\Eloquent\Relations\Pivot $pivot - Propriedade pivot dos relacionamentos many-to-many
 * @property int $quantidade_coquetel - Quantidade de coquetel na tabela pivot coquetel_evento
 * @property int $quantidade_item - Quantidade de item na tabela pivot (coquetel_item, evento_item)
 * @property string|null $observacoes - Observações na tabela pivot evento_item
 */
class EventoController extends Controller
{
    /**
     * Exibe listagem de eventos com eager loading
     * Suporta requisições AJAX para atualização em tempo real
     * 
     * @param Request $request
     * @return View|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            $eventos = Evento::with([
                'coqueteis:id,nome',
                'movimentacoesEstoque'
            ])
                ->select('id', 'nome', 'data_evento', 'local', 'status', 'created_at', 'updated_at')
                ->orderBy('data_evento', 'desc')
                ->paginate(12);

            // Se for requisição AJAX para atualização em tempo real
            if ($request->ajax() && $request->has('last_update')) {
                $lastUpdate = $request->get('last_update');
                
                // Verifica se há eventos atualizados desde a última verificação
                $updatedEvents = Evento::where('updated_at', '>', $lastUpdate)
                    ->orWhere('created_at', '>', $lastUpdate)
                    ->count();
                
                if ($updatedEvents > 0) {
                    // Renderiza apenas o grid de eventos
                    $eventosHtml = view('eventos.partials.eventos-grid', compact('eventos'))->render();
                    
                    return response()->json([
                        'has_updates' => true,
                        'updates_count' => $updatedEvents,
                        'eventos' => $eventosHtml,
                        'current_time' => now()->toISOString()
                    ]);
                } else {
                    return response()->json([
                        'has_updates' => false,
                        'current_time' => now()->toISOString()
                    ]);
                }
            }

            return view('eventos.index', compact('eventos'));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'has_updates' => false,
                    'error' => 'Erro ao verificar atualizações: ' . $e->getMessage()
                ], 500);
            }
            
            return view('eventos.index', [
                'eventos' => collect(),
                'error' => 'Erro ao carregar eventos: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Retorna dados de eventos para API/AJAX
     * Usado principalmente para seleção de eventos em relatórios
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    /**
     * Retorna eventos em formato JSON para uso em APIs
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function api(Request $request): \Illuminate\Http\JsonResponse
    {
        try {
            $query = Evento::select('id', 'nome', 'data_evento', 'numero_participantes', 'local', 'status')
                ->orderBy('data_evento', 'desc');

            // Filtros opcionais
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('nome', 'like', "%{$search}%")
                      ->orWhere('local', 'like', "%{$search}%");
                });
            }

            // Limitar resultados para performance
            $limit = min($request->get('limit', 50), 100);
            
            $eventos = $query->limit($limit)->get();

            $eventosFormatados = $eventos->map(function ($evento) {
                return [
                    'id' => $evento->id,
                    'nome' => $evento->nome,
                    'data_evento' => $evento->data_evento->toDateString(),
                    'data_evento_formatada' => $evento->data_evento->format('d/m/Y'),
                    'numero_pessoas' => $evento->numero_pessoas,
                    'local' => $evento->local,
                    'status' => $evento->status,
                    'ja_passou' => $evento->data_evento->isPast()
                ];
            });

            $response = [
                'success' => true,
                'eventos' => $eventosFormatados
            ];

            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erro ao carregar eventos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exibe formulário para criar novo evento
     * 
     * @return View|RedirectResponse
     */
    public function create(): View|RedirectResponse
    {
        try {
            // Carrega coquetéis com seus itens e calcula custo total
            $coqueteis = Coquetel::with(['itens' => function($query) {
                    $query->select('itens.id', 'itens.nome', 'itens.unidade_medida', 'itens.custo_por_unidade')
                          ->withPivot('quantidade');
                }])
                ->select('id', 'nome', 'descricao', 'instrucoes_preparo')
                ->orderBy('nome')
                ->get()
                ->map(function($coquetel) {
                    // O custo_total é calculado automaticamente pelo accessor
                    // Não é necessário atribuir valor, apenas acessar para forçar o cálculo
                    $coquetel->custo_total;
                    return $coquetel;
                });

            $funcionarios = \App\Models\Funcionario::with('cargo:id,nome')
                ->select('id', 'nome_completo', 'cargo_id')
                ->where('status', 'ativo')
                ->orderBy('nome_completo')
                ->get();

            $itens = Item::select('id', 'nome', 'unidade_medida', 'custo_por_unidade')
                ->orderBy('nome')
                ->get();

            return view('eventos.create', compact('coqueteis', 'funcionarios', 'itens'));
        } catch (\Exception $e) {
            return redirect()->route('eventos.index')
                ->with('error', 'Erro ao carregar formulário: ' . $e->getMessage());
        }
    }

    /**
     * Armazena novo evento no banco de dados
     * 
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $this->logEventoStoreInicio($request);

        try {
            $validatedData = $this->validateEventoData($request);
            $evento = $this->createEvento($validatedData);
            $this->attachRelatedData($evento, $validatedData);
            
            $this->logEventoStoreSucesso($evento);
            
            return redirect()->route('eventos.show', $evento)
                ->with('success', 'Evento criado com sucesso!');
                
        } catch (ValidationException $e) {
            $this->logEventoStoreErro('Erro de validação', $e);
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            $this->logEventoStoreErro('Erro geral', $e);
            return redirect()->back()
                ->with('error', 'Erro ao criar evento: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Registra log inicial do processo de criação
     * 
     * @param Request $request
     * @return void
     */
    private function logEventoStoreInicio(Request $request): void
    {
        Log::info('EVENTO_STORE_INICIO', [
            'dados_recebidos' => $request->all(),
            'ip_usuario' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'timestamp' => now()->toDateTimeString()
        ]);
    }

    /**
     * Valida os dados do evento com regras aprimoradas
     * 
     * @param Request $request
     * @return array
     * @throws ValidationException
     */
    private function validateEventoData(Request $request): array
    {
        return $request->validate([
            // Campos obrigatórios básicos
            'nome' => 'required|string|min:3|max:255|unique:eventos,nome',
            'data_evento' => 'required|date|after:today',
            'duracao_horas' => 'required|numeric|min:0.5|max:24',
            'numero_participantes' => 'required|integer|min:1|max:10000',
            'local' => 'required|string|min:3|max:255',
            'status' => 'required|in:planejado,em_andamento,concluido,cancelado',
            'orcamento_estimado' => 'required|numeric|min:0|max:999999.99',
            'observacoes' => 'nullable|string|max:1000',
            
            // Validações para coquetéis
            'coqueteis' => 'nullable|array|max:50',
            'coqueteis.*.id' => 'required|exists:coqueteis,id',
            'coqueteis.*.quantidade' => 'required|numeric|min:0.1|max:99999.99',
            
            // Validações para funcionários
            'funcionarios' => 'nullable|array|max:100',
            'funcionarios.*.id' => 'required|exists:funcionarios,id',
            'funcionarios.*.funcao_no_evento' => 'required|in:barman,garcom,chef_bar,maitre,auxiliar,coordenador,outros',
            'funcionarios.*.horario_entrada' => 'nullable|date_format:H:i',
            'funcionarios.*.valor_pago' => 'required|numeric|min:0|max:99999.99',
            
            // Validações para itens extras
            'itens_extras' => 'nullable|array|max:100',
            'itens_extras.*.id' => 'required|exists:itens,id',
            'itens_extras.*.quantidade' => 'required|numeric|min:0.1|max:99999.99'
        ], [
            // Mensagens para campos básicos
            'nome.required' => 'Nome do evento é obrigatório.',
            'nome.min' => 'Nome deve ter pelo menos 3 caracteres.',
            'nome.unique' => 'Já existe um evento com este nome.',
            'data_evento.required' => 'Data do evento é obrigatória.',
            'data_evento.after' => 'Data do evento deve ser futura.',
            'duracao_horas.required' => 'Duração em horas é obrigatória.',
            'duracao_horas.min' => 'Duração mínima é de 0.5 horas.',
            'duracao_horas.max' => 'Duração máxima é de 24 horas.',
            'numero_participantes.required' => 'Número de participantes é obrigatório.',
            'numero_participantes.min' => 'Deve ter pelo menos 1 participante.',
            'numero_participantes.max' => 'Máximo de 10.000 participantes permitido.',
            'local.required' => 'Local do evento é obrigatório.',
            'local.min' => 'Local deve ter pelo menos 3 caracteres.',
            'status.required' => 'Status do evento é obrigatório.',
            'orcamento_estimado.required' => 'Orçamento estimado é obrigatório.',
            'orcamento_estimado.min' => 'Orçamento deve ser maior que zero.',
            'orcamento_estimado.max' => 'Orçamento não pode exceder R$ 999.999,99.',
            
            // Mensagens para coquetéis
            'coqueteis.max' => 'Máximo de 50 coquetéis por evento.',
            'coqueteis.*.id.exists' => 'Coquetel selecionado não existe.',
            'coqueteis.*.quantidade.min' => 'Quantidade mínima é 0.1.',
            'coqueteis.*.quantidade.max' => 'Quantidade máxima é 99.999,99.',
            
            // Mensagens para funcionários
            'funcionarios.max' => 'Máximo de 100 funcionários por evento.',
            'funcionarios.*.id.exists' => 'Funcionário selecionado não existe.',
            'funcionarios.*.funcao_no_evento.required' => 'Função no evento é obrigatória.',
            'funcionarios.*.funcao_no_evento.min' => 'Função deve ter pelo menos 2 caracteres.',
            'funcionarios.*.valor_pago.required' => 'Valor a pagar é obrigatório.',
            'funcionarios.*.valor_pago.max' => 'Valor não pode exceder R$ 99.999,99.',
            
            // Mensagens para itens extras
            'itens_extras.max' => 'Máximo de 100 itens extras por evento.',
            'itens_extras.*.id.exists' => 'Item extra selecionado não existe.',
            'itens_extras.*.quantidade.min' => 'Quantidade mínima é 0.1.',
            'itens_extras.*.quantidade.max' => 'Quantidade máxima é 99.999,99.',
            'funcionarios.*.valor_pago.min' => 'Valor pago deve ser maior ou igual a zero.'
        ]);
    }

    /**
     * Cria o evento principal
     * 
     * @param array $validatedData
     * @return Evento
     */
    private function createEvento(array $validatedData): Evento
    {
        return Evento::create([
            'nome' => $validatedData['nome'],
            'data_evento' => $validatedData['data_evento'],
            'duracao_horas' => $validatedData['duracao_horas'],
            'numero_participantes' => $validatedData['numero_participantes'],
            'local' => $validatedData['local'],
            'status' => $validatedData['status'],
            'orcamento_estimado' => $validatedData['orcamento_estimado'],
            'observacoes' => $validatedData['observacoes'] ?? null,
        ]);
    }

    /**
     * Anexa dados relacionados ao evento
     * 
     * @param Evento $evento
     * @param array $validatedData
     * @return void
     */
    private function attachRelatedData(Evento $evento, array $validatedData): void
    {
        // Preenche automaticamente as tabelas relacionadas se não foram fornecidas
        $coqueteis = $validatedData['coqueteis'] ?? $this->getDefaultCoqueteis();
        $funcionarios = $validatedData['funcionarios'] ?? $this->getDefaultFuncionarios($evento);
        $itensExtras = $validatedData['itens_extras'] ?? $this->getDefaultItens();

        $this->attachCoqueteis($evento, $coqueteis);
        $this->attachFuncionarios($evento, $funcionarios);
        $this->attachItensExtras($evento, $itensExtras);
    }

    /**
     * Obtém coquetéis padrão para preenchimento automático
     * 
     * @return array
     */
    private function getDefaultCoqueteis(): array
    {
        // Busca os 5 primeiros coquetéis disponíveis no sistema
        $coqueteis = \App\Models\Coquetel::take(5)->get();
        
        $defaultCoqueteis = [];
        foreach ($coqueteis as $coquetel) {
            $defaultCoqueteis[] = [
                'id' => $coquetel->id,
                'quantidade' => 1.0 // Quantidade padrão
            ];
        }
        
        return $defaultCoqueteis;
    }

    /**
     * Obtém funcionários padrão para preenchimento automático
     * 
     * @param Evento $evento
     * @return array
     */
    private function getDefaultFuncionarios(Evento $evento): array
    {
        // Busca funcionários ativos no sistema
        $funcionarios = \App\Models\Funcionario::where('status', 'ativo')->take(3)->get();
        
        $defaultFuncionarios = [];
        $funcoes = ['barman', 'garcom', 'auxiliar']; // Valores válidos do enum
        
        foreach ($funcionarios as $index => $funcionario) {
            $defaultFuncionarios[] = [
                'id' => $funcionario->id,
                'funcao_no_evento' => $funcoes[$index] ?? 'auxiliar',
                'horario_entrada' => $evento->data_evento->format('Y-m-d') . ' 18:00', // Horário padrão
                'valor_pago' => 150.00 // Valor padrão
            ];
        }
        
        return $defaultFuncionarios;
    }

    /**
     * Obtém itens padrão para preenchimento automático
     * 
     * @return array
     */
    private function getDefaultItens(): array
    {
        // Busca os primeiros itens disponíveis no sistema
        $itens = \App\Models\Item::take(5)->get();
        
        $defaultItens = [];
        foreach ($itens as $item) {
            $defaultItens[] = [
                'id' => $item->id,
                'quantidade' => 10.0 // Quantidade padrão
            ];
        }
        
        return $defaultItens;
    }

    /**
     * Anexa coquetéis ao evento
     * @param array $coqueteis
     * @return void
     */
    private function attachCoqueteis(Evento $evento, array $coqueteis): void
    {
        if (empty($coqueteis)) return;

        $coqueteisData = [];
        foreach ($coqueteis as $coquetel) {
            $coqueteisData[$coquetel['id']] = [
                'quantidade_coquetel' => $coquetel['quantidade']
            ];
        }
        $evento->coqueteis()->attach($coqueteisData);
    }

    /**
     * Anexa funcionários ao evento
     * 
     * @param Evento $evento
     * @param array $funcionarios
     * @return void
     */
    private function attachFuncionarios(Evento $evento, array $funcionarios): void
    {
        if (empty($funcionarios)) return;

        $funcionariosData = [];
        foreach ($funcionarios as $funcionario) {
            // Converter horário de entrada para datetime completo
            $horarioEntrada = null;
            if (!empty($funcionario['horario_entrada'])) {
                // Se já é um datetime completo, usar diretamente
                if (strlen($funcionario['horario_entrada']) > 8) {
                    $horarioEntrada = $funcionario['horario_entrada'];
                } else {
                    // Se é apenas horário, combinar com a data do evento
                    $dataEvento = Carbon::parse($evento->data_evento)->format('Y-m-d');
                    $horarioEntrada = $dataEvento . ' ' . $funcionario['horario_entrada'] . ':00';
                }
            }

            $funcionariosData[$funcionario['id']] = [
                'funcao_no_evento' => $funcionario['funcao_no_evento'] ?? null,
                'horario_entrada' => $horarioEntrada,
                'valor_pago' => $funcionario['valor_pago'] ?? 0
            ];
        }
        $evento->funcionarios()->attach($funcionariosData);
    }

    /**
     * Anexa itens extras ao evento
     * 
     * @param Evento $evento
     * @param array $itensExtras
     * @return void
     */
    private function attachItensExtras(Evento $evento, array $itensExtras): void
    {
        if (empty($itensExtras)) return;

        $itensData = [];
        foreach ($itensExtras as $item) {
            $itemModel = Item::findOrFail($item['id']);
            $custoUnitario = $itemModel->custo_por_unidade;
            $custoTotal = $item['quantidade'] * $custoUnitario;
            
            $itensData[$item['id']] = [
                'quantidade' => $item['quantidade'],
                'custo_unitario' => $custoUnitario,
                'custo_total' => $custoTotal
            ];
        }
        $evento->itensExtras()->attach($itensData);
    }

    /**
     * Registra log de sucesso
     * 
     * @param Evento $evento
     * @return void
     */
    private function logEventoStoreSucesso(Evento $evento): void
    {
        Log::info('EVENTO_STORE_SUCESSO', [
            'evento_id' => $evento->id,
            'evento_nome' => $evento->nome,
            'timestamp' => now()->toDateTimeString()
        ]);
    }



    /**
     * Exibe detalhes de um evento específico
     * 
     * @param Evento $evento
     * @return View|RedirectResponse
     */
    public function show(Evento $evento): View|RedirectResponse
    {
        try {
            // Validação adicional para garantir que o evento existe
            if (!$evento->exists) {
                return redirect()->route('eventos.index')
                    ->with('error', 'Evento não encontrado.');
            }

            $evento->load([
                'coqueteis' => function($query) {
                    $query->select('coqueteis.id', 'coqueteis.nome', 'coqueteis.descricao')
                          ->withPivot('quantidade_coquetel');
                },
                'movimentacoesEstoque' => function($query) {
                    $query->with('item:id,nome,unidade_medida')
                          ->select('id', 'item_id', 'tipo', 'quantidade', 'data_movimentacao', 'referencia_evento_id', 'created_at')
                          ->orderBy('data_movimentacao', 'desc');
                }
            ]);
            
            $custoTotal = $evento->calcularCustoTotal();

            return view('eventos.show', compact('evento', 'custoTotal'));
        } catch (\Exception $e) {
            return redirect()->route('eventos.index')
                ->with('error', 'Erro ao excluir evento: ' . $e->getMessage());
        }
    }
    
    /**
     * Gera lista de compras para itens com estoque insuficiente
     * 
     * @param Evento $evento
     * @param array $itensInsuficientes
     * @return void
     */
    private function gerarListaComprasInsuficientes(Evento $evento, array $itensInsuficientes): void
    {
        try {
            foreach ($itensInsuficientes as $item) {
                // Verificar se já existe um registro na lista de compras para este item e evento
                $listaExistente = \App\Models\ListaCompra::where('evento_id', $evento->id)
                    ->where('item_id', $item['item_id'])
                    ->first();
                
                if ($listaExistente) {
                    // Atualizar quantidade se já existe
                    $listaExistente->quantidade_necessaria += $item['quantidade_faltante'];
                    $listaExistente->save();
                } else {
                    // Criar novo registro
                    \App\Models\ListaCompra::create([
                        'evento_id' => $evento->id,
                        'item_id' => $item['item_id'],
                        'quantidade_necessaria' => $item['quantidade_faltante'],
                        'quantidade_comprada' => 0,
                        'custo_unitario_estimado' => $item['custo_unitario'],
                        'custo_total_estimado' => $item['quantidade_faltante'] * $item['custo_unitario'],
                        'status' => 'pendente',
                        'observacoes' => "Estoque insuficiente - Origem: {$item['origem_nome']}"
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Log do erro mas não interrompe o fluxo
            Log::error('Erro ao gerar lista de compras para itens insuficientes: ' . $e->getMessage());
        }
    }
    
    /**
     * Gera lista de compras automática baseada nos ingredientes dos coquetéis
     * 
     * @param Evento $evento
     * @return void
     */
    private function gerarListaCompras(Evento $evento): void
    {
        try {
            // Buscar todos os ingredientes necessários dos coquetéis do evento
            $ingredientesNecessarios = [];
            
            foreach ($evento->coqueteis as $coquetel) {
                $quantidadeCoquetel = $coquetel->pivot->quantidade_coquetel;
                
                foreach ($coquetel->itens as $ingrediente) {
                    $quantidadeIngrediente = $ingrediente->pivot->quantidade_item;
                    $quantidadeTotal = $quantidadeIngrediente * $quantidadeCoquetel;
                    
                    if (isset($ingredientesNecessarios[$ingrediente->id])) {
                        $ingredientesNecessarios[$ingrediente->id] += $quantidadeTotal;
                    } else {
                        $ingredientesNecessarios[$ingrediente->id] = $quantidadeTotal;
                    }
                }
            }
            
            // Criar registros na lista de compras
            foreach ($ingredientesNecessarios as $itemId => $quantidadeNecessaria) {
                $item = Item::find($itemId);
                if ($item) {
                    \App\Models\ListaCompra::create([
                        'evento_id' => $evento->id,
                        'item_id' => $itemId,
                        'quantidade_necessaria' => $quantidadeNecessaria,
                        'custo_unitario_compra' => $item->custo_por_unidade,
                        'custo_total_compra' => $quantidadeNecessaria * $item->custo_por_unidade,
                        'status' => 'pendente'
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Erro ao gerar lista de compras: ' . $e->getMessage());
        }
    }
    
    /**
     * Cria movimentações de estoque para os ingredientes dos coquetéis
     * 
     * @param Evento $evento
     * @return void
     */
    private function criarMovimentacoesEstoque(Evento $evento): void
    {
        try {
            foreach ($evento->coqueteis as $coquetel) {
                $quantidadeCoquetel = $coquetel->pivot->quantidade_coquetel;
                
                foreach ($coquetel->itens as $ingrediente) {
                    $quantidadeIngrediente = $ingrediente->pivot->quantidade_item;
                    $quantidadeTotal = $quantidadeIngrediente * $quantidadeCoquetel;
                    
                    // Criar movimentação de saída do estoque
                    \App\Models\MovimentacaoEstoque::create([
                        'item_id' => $ingrediente->id,
                        'tipo' => 'saida',
                        'quantidade' => $quantidadeTotal,
                        'data_movimentacao' => now(),
                        'referencia_evento_id' => $evento->id,
                        'observacoes' => "Reserva automática para evento: {$evento->nome}"
                    ]);
                }
            }
            
            // Criar movimentações para itens extras
            foreach ($evento->itensExtras as $itemExtra) {
                \App\Models\MovimentacaoEstoque::create([
                    'item_id' => $itemExtra->id,
                    'tipo' => 'saida',
                    'quantidade' => $itemExtra->pivot->quantidade_item,
                    'data_movimentacao' => now(),
                    'referencia_evento_id' => $evento->id,
                    'observacoes' => "Item extra para evento: {$evento->nome}"
                ]);
            }
        } catch (\Exception $e) {
            // Erro silencioso - movimentações podem ser refeitas manualmente
        }
    }

    /**
     * Exibe formulário para editar evento
     * 
     * @param Evento $evento
     * @return View|RedirectResponse
     */
    public function edit(Evento $evento): View|RedirectResponse
    {
        try {
            // Validação adicional para garantir que o evento existe
            if (!$evento->exists) {
                return redirect()->route('eventos.index')
                    ->with('error', 'Evento não encontrado.');
            }

            $coqueteis = Coquetel::select('id', 'nome')
                ->orderBy('nome')
                ->get();

            // Carregar coquetéis do evento com dados do pivô
            $evento->load([
                'coqueteis' => function($query) {
                    $query->select('coqueteis.id', 'coqueteis.nome')
                          ->withPivot('quantidade_coquetel');
                }
            ]);

            // Preparar dados dos coquetéis para o formulário
            $coqueteisData = $evento->coqueteis->map(function ($coquetel) {
                return [
                    'id' => $coquetel->id,
                    'nome' => $coquetel->nome,
                    'quantidade' => (float) $coquetel->pivot->quantidade_coquetel
                ];
            })->values()->toArray();

            return view('eventos.edit', compact('evento', 'coqueteis', 'coqueteisData'));
        } catch (\Exception $e) {
            return redirect()->route('eventos.index')
                ->with('error', 'Erro ao carregar formulário de edição: ' . $e->getMessage());
        }
    }

    /**
     * Atualiza evento no banco de dados
     * 
     * @param Request $request
     * @param Evento $evento
     * @return RedirectResponse
     */
    public function update(Request $request, Evento $evento): RedirectResponse
    {
        $request->validate([
            'nome' => [
                'required',
                'string',
                'max:255',
                Rule::unique('eventos', 'nome')->ignore($evento->id)
            ],
            'data_evento' => 'required|date',
            'local' => 'nullable|string|max:255',
            'status' => 'required|in:planejado,em_andamento,concluido,cancelado',
            'observacoes' => 'nullable|string|max:1000',
            'coqueteis' => 'nullable|array',
            'coqueteis.*.id' => 'required|exists:coqueteis,id',
            'coqueteis.*.quantidade' => 'required|numeric|min:1|max:99999.99'
        ], [
            'nome.required' => 'O nome do evento é obrigatório.',
            'nome.unique' => 'Já existe um evento com este nome.',
            'data_evento.required' => 'A data do evento é obrigatória.',
            'status.required' => 'O status do evento é obrigatório.',
            'status.in' => 'Status inválido selecionado.',
            'coqueteis.*.id.exists' => 'Coquetel selecionado não existe.',
            'coqueteis.*.quantidade.required_with' => 'Quantidade é obrigatória para cada coquetel.',
            'coqueteis.*.quantidade.numeric' => 'Quantidade deve ser um número.',
            'coqueteis.*.quantidade.min' => 'Quantidade deve ser maior que zero.'
        ]);

        try {
            DB::beginTransaction();

            // Atualizar dados do evento
            $evento->update([
                'nome' => $request->nome,
                'data_evento' => $request->data_evento,
                'local' => $request->local,
                'status' => $request->status,
                'observacoes' => $request->observacoes
            ]);

            // Remover associações antigas de coquetéis
            $evento->coqueteis()->detach();

            // Associar novos coquetéis se fornecidos
            if ($request->has('coqueteis') && is_array($request->coqueteis)) {
                $coqueteisData = [];
                foreach ($request->coqueteis as $coquetelData) {
                    if (isset($coquetelData['id']) && isset($coquetelData['quantidade'])) {
                        $coqueteisData[$coquetelData['id']] = [
                            'quantidade_coquetel' => $coquetelData['quantidade']
                        ];
                    }
                }
                
                if (!empty($coqueteisData)) {
                    $evento->coqueteis()->attach($coqueteisData);
                }
            }

            DB::commit();

            return redirect()->route('eventos.show', $evento)
                ->with('success', 'Evento atualizado com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Erro ao atualizar evento: ' . $e->getMessage());
        }
    }

    /**
     * Reverte as movimentações de estoque associadas ao evento
     * 
     * @param int $eventoId
     * @return bool
     * @throws \Exception
     */
    private function reverterMovimentacoesEstoque(int $eventoId): bool
    {
        try {
            // Buscar todas as movimentações do evento
            $movimentacoes = \App\Models\MovimentacaoEstoque::where('referencia_evento_id', $eventoId)
                ->with('item')
                ->get();

            if ($movimentacoes->isEmpty()) {
                return true; // Não há movimentações para reverter
            }

            foreach ($movimentacoes as $movimentacao) {
                $estoque = \App\Models\Estoque::where('item_id', $movimentacao->item_id)->first();
                
                if (!$estoque) {
                    throw new \Exception("Estoque não encontrado para o item: {$movimentacao->item->nome}");
                }

                // Reverter a movimentação:
                // - Se foi uma saída, devolver ao estoque (adicionar)
                // - Se foi uma entrada, remover do estoque
                if ($movimentacao->tipo === 'saida') {
                    // Devolver quantidade ao estoque
                    $estoque->quantidade += $movimentacao->quantidade;
                } else {
                    // Remover quantidade do estoque (reverter entrada)
                    $estoque->quantidade -= $movimentacao->quantidade;
                    
                    // Verificar se não ficará negativo
                    if ($estoque->quantidade < 0) {
                        throw new \Exception("Reversão resultaria em estoque negativo para o item: {$movimentacao->item->nome}");
                    }
                }

                $estoque->save();

                // Registrar a movimentação de reversão
                \App\Models\MovimentacaoEstoque::create([
                    'item_id' => $movimentacao->item_id,
                    'tipo' => $movimentacao->tipo === 'saida' ? 'entrada' : 'saida',
                    'quantidade' => $movimentacao->quantidade,
                    'data_movimentacao' => now(),
                    'observacoes' => "Reversão automática - Exclusão do evento ID: {$eventoId}",
                    'referencia_evento_id' => null // Não associar à reversão
                ]);
            }

            // Remover as movimentações originais do evento
            \App\Models\MovimentacaoEstoque::where('referencia_evento_id', $eventoId)->delete();

            return true;

        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Remove evento do banco de dados
     * 
     * @param Evento $evento
     * @return RedirectResponse
     */
    public function destroy(Evento $evento): RedirectResponse
    {
        try {
            // Verificar se o evento tem movimentações de estoque
            $movimentacoes = $evento->movimentacoesEstoque()->count();
            
            if ($movimentacoes > 0) {
                // Reverter automaticamente as movimentações de estoque
                $this->reverterMovimentacoesEstoque($evento->id);
            }

            DB::beginTransaction();
            
            // Remover relacionamentos com coquetéis
            $evento->coqueteis()->detach();
            
            // Excluir o evento
            $evento->delete();
            
            DB::commit();

            $mensagem = $movimentacoes > 0 
                ? 'Evento excluído com sucesso! As movimentações de estoque foram revertidas automaticamente.'
                : 'Evento excluído com sucesso!';

            return redirect()->route('eventos.index')
                ->with('success', $mensagem);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao excluir evento: ' . $e->getMessage());
        }
    }


}