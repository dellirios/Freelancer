<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use App\Models\Cargo;
use App\Models\FuncionarioUniformeEpi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

/**
 * Controller para gerenciamento de funcionários
 * 
 * Responsável por todas as operações CRUD de funcionários,
 * incluindo gestão de uniformes, EPIs e relatórios.
 */
class FuncionarioController extends Controller
{
    /**
     * Exibe o dashboard de funcionários com estatísticas e alertas
     * 
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        // Estatísticas gerais
        $estatisticas = [
            'total_funcionarios' => Funcionario::count(),
            'funcionarios_ativos' => Funcionario::where('status', 'ativo')->count(),
            'total_cargos' => Cargo::count(),
            'cargos_ativos' => Cargo::where('ativo', true)->count(),
            'total_treinamentos' => DB::table('treinamentos')->count(),
            'treinamentos_obrigatorios' => DB::table('treinamentos')->where('obrigatorio', true)->count(),
            'total_uniformes' => DB::table('uniformes')->count(),
            'total_epis' => DB::table('epis')->count(),
            'epis_obrigatorios' => DB::table('epis')->where('obrigatorio', true)->count(),
        ];
        
        // Funcionários recentes (últimos 5)
        $funcionarios_recentes = Funcionario::with('cargo')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Alertas de treinamentos próximos ao vencimento (próximos 30 dias)
        $alertas_treinamentos = DB::table('funcionario_treinamentos')
            ->join('funcionarios', 'funcionario_treinamentos.funcionario_id', '=', 'funcionarios.id')
            ->join('treinamentos', 'funcionario_treinamentos.treinamento_id', '=', 'treinamentos.id')
            ->where('funcionario_treinamentos.data_vencimento', '<=', Carbon::now()->addDays(30))
            ->where('funcionario_treinamentos.data_vencimento', '>=', Carbon::now())
            ->select(
                'funcionario_treinamentos.*',
                'funcionarios.nome_completo as funcionario_nome',
                'treinamentos.nome as treinamento_nome'
            )
            ->get()
            ->map(function ($item) {
                return (object) [
                    'funcionario' => (object) ['nome_completo' => $item->funcionario_nome],
                    'treinamento' => (object) ['nome' => $item->treinamento_nome],
                    'data_vencimento' => $item->data_vencimento
                ];
            });
        
        // Alertas de EPIs próximos ao vencimento (próximos 30 dias)
        $alertas_epis = DB::table('funcionario_uniformes_epis')
            ->join('funcionarios', 'funcionario_uniformes_epis.funcionario_id', '=', 'funcionarios.id')
            ->join('epis', 'funcionario_uniformes_epis.epi_id', '=', 'epis.id')
            ->where('funcionario_uniformes_epis.data_vencimento', '<=', Carbon::now()->addDays(30))
            ->where('funcionario_uniformes_epis.data_vencimento', '>=', Carbon::now())
            ->whereNotNull('funcionario_uniformes_epis.epi_id')
            ->select(
                'funcionario_uniformes_epis.*',
                'funcionarios.nome_completo as funcionario_nome',
                'epis.nome as epi_nome'
            )
            ->get()
            ->map(function ($item) {
                return (object) [
                    'funcionario' => (object) ['nome_completo' => $item->funcionario_nome],
                    'epi' => (object) ['nome' => $item->epi_nome],
                    'data_vencimento' => $item->data_vencimento
                ];
            });
        
        // Distribuição de funcionários por cargo
        $distribuicao_cargos = Cargo::withCount('funcionarios')
            ->having('funcionarios_count', '>', 0)
            ->orderBy('funcionarios_count', 'desc')
            ->get();
        
        return view('funcionarios.dashboard', compact(
            'estatisticas',
            'funcionarios_recentes',
            'alertas_treinamentos',
            'alertas_epis',
            'distribuicao_cargos'
        ));
    }

    /**
     * Exibe a listagem de funcionários
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $query = Funcionario::with('cargo');
        
        // Filtros de busca
        if ($request->filled('busca')) {
            $query->buscarPorNome($request->busca);
        }
        
        if ($request->filled('cargo_id')) {
            $query->porCargo($request->cargo_id);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Ordenação
        $ordenacao = $request->get('ordenacao', 'nome_completo');
        $direcao = $request->get('direcao', 'asc');
        $query->orderBy($ordenacao, $direcao);
        
        $funcionarios = $query->paginate(15)->withQueryString();
        $cargos = Cargo::ativos()->orderBy('nome')->get();
        
        return view('funcionarios.index', compact('funcionarios', 'cargos'));
    }

    /**
     * Exibe o formulário de criação de funcionário
     * 
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $cargos = Cargo::ativos()->orderBy('nome')->get();
        $uniformes = \App\Models\Uniforme::ativos()->orderBy('nome')->get();
        $epis = \App\Models\Epi::ativos()->orderBy('nome')->get();
        $treinamentos = \App\Models\Treinamento::ativos()->orderBy('nome')->get();
        
        return view('funcionarios.create', compact('cargos', 'uniformes', 'epis', 'treinamentos'));
    }

    /**
     * Armazena um novo funcionário
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validator = $this->validarFuncionario($request);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator->errors())
                ->withInput();
        }
        
        try {
            DB::beginTransaction();
            
            $dadosValidados = $validator->validated();
            
            // Criptografar senha
            if (isset($dadosValidados['password'])) {
                $dadosValidados['password'] = bcrypt($dadosValidados['password']);
            }
            
            // Extrair relacionamentos antes de criar o funcionário
            $uniformes = $dadosValidados['uniformes'] ?? [];
            $treinamentos = $dadosValidados['treinamentos'] ?? [];
            $epis = $dadosValidados['epis'] ?? [];
            
            // Remover relacionamentos dos dados do funcionário
            unset($dadosValidados['uniformes'], $dadosValidados['treinamentos'], $dadosValidados['epis']);
            
            // Criar funcionário
            $funcionario = Funcionario::create($dadosValidados);
            
            // Processar uniformes
            if (!empty($uniformes)) {
                foreach ($uniformes as $uniformeId) {
                    FuncionarioUniformeEpi::create([
                        'funcionario_id' => $funcionario->id,
                        'tipo_item' => 'uniforme',
                        'uniforme_id' => $uniformeId,
                        'epi_id' => null,
                        'quantidade' => 1,
                        'data_entrega' => now(),
                        'status' => 'entregue',
                        'entregue_por' => Auth::id() ?? 1
                    ]);
                }
            }
            
            // Processar EPIs
            if (!empty($epis)) {
                foreach ($epis as $epiId) {
                    FuncionarioUniformeEpi::create([
                        'funcionario_id' => $funcionario->id,
                        'tipo_item' => 'epi',
                        'uniforme_id' => null,
                        'epi_id' => $epiId,
                        'quantidade' => 1,
                        'data_entrega' => now(),
                        'status' => 'entregue',
                        'entregue_por' => Auth::id() ?? 1
                    ]);
                }
            }
            
            // Processar treinamentos
            if (!empty($treinamentos)) {
                $treinamentosData = [];
                foreach ($treinamentos as $treinamentoId) {
                    $treinamentosData[$treinamentoId] = [
                        'data_realizacao' => Carbon::now()->format('Y-m-d'),
                        'status' => 'inscrito',
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                }
                $funcionario->treinamentos()->attach($treinamentosData);
            }
            
            DB::commit();
            
            return redirect()->route('funcionarios.show', ['funcionario' => $funcionario->id])
                ->with('success', 'Funcionário cadastrado com sucesso!');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->back()
                ->with('error', 'Erro ao cadastrar funcionário: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Exibe os detalhes de um funcionário
     * 
     * @param Funcionario $funcionario
     * @return \Illuminate\View\View
     */
    public function show(Funcionario $funcionario)
    {
        $funcionario->load([
            'cargo',
            'uniformesEpis' => function($query) {
                $query->with(['uniforme', 'epi'])
                      ->orderBy('data_entrega', 'desc');
            },
            'ocorrencias' => function($query) {
                $query->orderBy('data_ocorrencia', 'desc')
                      ->limit(10);
            },
            'treinamentos' => function($query) {
                $query->orderBy('data_inicio', 'desc')
                      ->limit(5);
            }
        ]);
        
        // Estatísticas do funcionário
        $estatisticas = [
            'uniformes_ativos' => $funcionario->uniformesAtivos()->count(),
            'epis_ativos' => $funcionario->episAtivos()->count(),
            'ocorrencias_mes' => $funcionario->ocorrencias()
                ->whereMonth('data_ocorrencia', Carbon::now()->month)
                ->whereYear('data_ocorrencia', Carbon::now()->year)
                ->count(),
            'tempo_empresa' => $funcionario->tempo_empresa
        ];
        
        return view('funcionarios.show', compact('funcionario', 'estatisticas'));
    }

    /**
     * Exibe o formulário de edição de funcionário
     * 
     * @param Funcionario $funcionario
     * @return \Illuminate\View\View
     */
    public function edit(Funcionario $funcionario)
    {
        $cargos = Cargo::ativos()->orderBy('nome')->get();
        $uniformes = \App\Models\Uniforme::ativos()->orderBy('nome')->get();
        $treinamentos = \App\Models\Treinamento::where('ativo', true)->orderBy('nome')->get();
        $epis = \App\Models\Epi::ativos()->orderBy('nome')->get();
        
        return view('funcionarios.edit', compact('funcionario', 'cargos', 'uniformes', 'treinamentos', 'epis'));
    }

    /**
     * Atualiza um funcionário
     * 
     * @param Request $request
     * @param Funcionario $funcionario
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Funcionario $funcionario)
    {
        $validator = $this->validarFuncionario($request, $funcionario->id);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator->errors())
                ->withInput();
        }
        
        try {
            DB::beginTransaction();
            
            $dadosValidados = $validator->validated();
            
            // Criptografar senha se fornecida
            if (isset($dadosValidados['password']) && !empty($dadosValidados['password'])) {
                $dadosValidados['password'] = bcrypt($dadosValidados['password']);
            } else {
                unset($dadosValidados['password']);
            }
            
            // Extrair relacionamentos antes de atualizar o funcionário
            $uniformes = $dadosValidados['uniformes'] ?? [];
            $treinamentos = $dadosValidados['treinamentos'] ?? [];
            $epis = $dadosValidados['epis'] ?? [];
            
            // Remover relacionamentos dos dados do funcionário
            unset($dadosValidados['uniformes'], $dadosValidados['treinamentos'], $dadosValidados['epis']);
            
            // Atualizar funcionário
            $funcionario->update($dadosValidados);
            
            // Atualizar uniformes (remover antigos e adicionar novos)
            FuncionarioUniformeEpi::where('funcionario_id', $funcionario->id)
                ->where('tipo_item', 'uniforme')->delete();
            if (!empty($uniformes)) {
                foreach ($uniformes as $uniformeId) {
                    FuncionarioUniformeEpi::create([
                        'funcionario_id' => $funcionario->id,
                        'tipo_item' => 'uniforme',
                        'uniforme_id' => $uniformeId,
                        'epi_id' => null,
                        'quantidade' => 1,
                        'data_entrega' => now(),
                        'status' => 'entregue',
                        'entregue_por' => Auth::id() ?? 1
                    ]);
                }
            }
            
            // Atualizar EPIs (remover antigos e adicionar novos)
            FuncionarioUniformeEpi::where('funcionario_id', $funcionario->id)
                ->where('tipo_item', 'epi')->delete();
            if (!empty($epis)) {
                foreach ($epis as $epiId) {
                    FuncionarioUniformeEpi::create([
                        'funcionario_id' => $funcionario->id,
                        'tipo_item' => 'epi',
                        'uniforme_id' => null,
                        'epi_id' => $epiId,
                        'quantidade' => 1,
                        'data_entrega' => now(),
                        'status' => 'entregue',
                        'entregue_por' => Auth::id() ?? 1
                    ]);
                }
            }
            
            // Atualizar treinamentos (sincronizar)
            if (!empty($treinamentos)) {
                $treinamentosData = [];
                foreach ($treinamentos as $treinamentoId) {
                    $treinamentosData[$treinamentoId] = [
                        'data_realizacao' => Carbon::now()->format('Y-m-d'),
                        'status' => 'inscrito',
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                }
                $funcionario->treinamentos()->sync($treinamentosData);
            } else {
                $funcionario->treinamentos()->detach();
            }
            
            // Processar ocorrências (se houver)
            if ($request->has('ocorrencias')) {
                foreach ($request->ocorrencias as $ocorrenciaData) {
                    $funcionario->ocorrencias()->create([
                        'tipo' => $ocorrenciaData['tipo'] ?? 'geral',
                        'descricao' => $ocorrenciaData['descricao'] ?? '',
                        'data_ocorrencia' => $ocorrenciaData['data_ocorrencia'] ?? now(),
                        'status' => 'ativo'
                    ]);
                }
            }
            
            DB::commit();
            
            return redirect()->route('funcionarios.show', ['funcionario' => $funcionario->id])
                ->with('success', 'Funcionário atualizado com sucesso!');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->back()
                ->with('error', 'Erro ao atualizar funcionário: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove um funcionário (soft delete)
     * 
     * @param Funcionario $funcionario
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Funcionario $funcionario)
    {
        try {
            // Verificar se tem uniformes/EPIs em uso
            $itensEmUso = FuncionarioUniformeEpi::where('funcionario_id', $funcionario->id)
                ->where('status', 'entregue')
                ->whereNull('data_devolucao')
                ->count();
            
            if ($itensEmUso > 0) {
                return redirect()->back()
                    ->with('error', 'Não é possível excluir funcionário com uniformes/EPIs em uso.');
            }
            
            DB::beginTransaction();
            
            // Marcar como desligado ao invés de excluir
            $funcionario->update([
                'status' => 'desligado',
                'data_demissao' => now()
            ]);
            
            DB::commit();
            
            return redirect()->route('funcionarios.index')
                ->with('success', 'Funcionário marcado como desligado.');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->back()
                ->with('error', 'Erro ao processar demissão: ' . $e->getMessage());
        }
    }

    /**
     * Exibe o formulário de entrega de uniformes/EPIs
     * 
     * @param Funcionario $funcionario
     * @return \Illuminate\View\View
     */
    public function uniformesEpis(Funcionario $funcionario)
    {
        $funcionario->load('cargo');
        
        // Buscar uniformes e EPIs disponíveis
        $uniformes = \App\Models\Uniforme::ativos()->orderBy('nome')->get();
        $epis = \App\Models\Epi::ativos()->orderBy('nome')->get();
        
        // Histórico de entregas
        $historico = FuncionarioUniformeEpi::where('funcionario_id', $funcionario->id)
            ->with(['uniforme', 'epi'])
            ->orderBy('data_entrega', 'desc')
            ->paginate(10);
        
        return view('funcionarios.uniformes-epis', compact('funcionario', 'uniformes', 'epis', 'historico'));
    }

    /**
     * Processa a entrega de uniforme/EPI
     * 
     * @param Request $request
     * @param Funcionario $funcionario
     * @return \Illuminate\Http\RedirectResponse
     */
    public function entregarItem(Request $request, Funcionario $funcionario)
    {
        $request->validate([
            'tipo_item' => 'required|in:uniforme,epi',
            'item_id' => 'required|integer',
            'quantidade' => 'required|integer|min:1',
            'tamanho' => 'nullable|string|max:10',
            'cor' => 'nullable|string|max:50',
            'data_entrega' => 'required|date',
            'data_vencimento' => 'nullable|date|after:data_entrega',
            'observacoes' => 'nullable|string|max:500',
            'entregue_por' => 'required|string|max:100'
        ]);
        
        try {
            DB::beginTransaction();
            
            $dados = $request->all();
            $dados['funcionario_id'] = $funcionario->id;
            
            if ($request->tipo_item === 'uniforme') {
                $dados['uniforme_id'] = $request->item_id;
                $dados['epi_id'] = null;
            } else {
                $dados['epi_id'] = $request->item_id;
                $dados['uniforme_id'] = null;
            }
            
            FuncionarioUniformeEpi::create($dados);
            
            DB::commit();
            
            return redirect()->back()
                ->with('success', 'Item entregue com sucesso!');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->back()
                ->with('error', 'Erro ao entregar item: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Processa a devolução de uniforme/EPI
     * 
     * @param Request $request
     * @param FuncionarioUniformeEpi $item
     * @return \Illuminate\Http\RedirectResponse
     */
    public function devolverItem(Request $request, FuncionarioUniformeEpi $item)
    {
        $request->validate([
            'recebido_por' => 'required|string|max:100',
            'observacoes' => 'nullable|string|max:500'
        ]);
        
        try {
            $item->registrarDevolucao(
                $request->recebido_por,
                $request->observacoes
            );
            
            return redirect()->back()
                ->with('success', 'Item devolvido com sucesso!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erro ao processar devolução: ' . $e->getMessage());
        }
    }

    /**
     * Verifica treinamentos próximos ao vencimento
     * 
     * @param int $dias_antecedencia
     * @return \Illuminate\Http\JsonResponse
     */
    public function verificarTreinamentosVencendo($dias_antecedencia = 30)
    {
        $treinamentos_vencendo = DB::table('funcionario_treinamentos')
            ->join('funcionarios', 'funcionario_treinamentos.funcionario_id', '=', 'funcionarios.id')
            ->join('treinamentos', 'funcionario_treinamentos.treinamento_id', '=', 'treinamentos.id')
            ->where('funcionario_treinamentos.data_vencimento', '<=', Carbon::now()->addDays($dias_antecedencia))
            ->where('funcionario_treinamentos.data_vencimento', '>=', Carbon::now())
            ->select(
                'funcionarios.id as funcionario_id',
                'funcionarios.nome_completo',
                'funcionarios.email',
                'treinamentos.nome as treinamento_nome',
                'funcionario_treinamentos.data_vencimento',
                'funcionario_treinamentos.data_conclusao'
            )
            ->orderBy('funcionario_treinamentos.data_vencimento')
            ->get();

        return response()->json([
            'success' => true,
            'total' => $treinamentos_vencendo->count(),
            'treinamentos' => $treinamentos_vencendo
        ]);
    }

    /**
     * Verifica EPIs próximos ao vencimento
     * 
     * @param int $dias_antecedencia
     * @return \Illuminate\Http\JsonResponse
     */
    public function verificarEpisVencendo($dias_antecedencia = 30)
    {
        $epis_vencendo = DB::table('funcionario_uniformes_epis')
            ->join('funcionarios', 'funcionario_uniformes_epis.funcionario_id', '=', 'funcionarios.id')
            ->join('epis', 'funcionario_uniformes_epis.epi_id', '=', 'epis.id')
            ->where('funcionario_uniformes_epis.data_vencimento', '<=', Carbon::now()->addDays($dias_antecedencia))
            ->where('funcionario_uniformes_epis.data_vencimento', '>=', Carbon::now())
            ->whereNotNull('funcionario_uniformes_epis.epi_id')
            ->select(
                'funcionarios.id as funcionario_id',
                'funcionarios.nome_completo',
                'funcionarios.email',
                'epis.nome as epi_nome',
                'funcionario_uniformes_epis.data_vencimento',
                'funcionario_uniformes_epis.data_entrega',
                'funcionario_uniformes_epis.numero_ca'
            )
            ->orderBy('funcionario_uniformes_epis.data_vencimento')
            ->get();

        return response()->json([
            'success' => true,
            'total' => $epis_vencendo->count(),
            'epis' => $epis_vencendo
        ]);
    }

    /**
     * Renova treinamento de funcionário
     * 
     * @param Request $request
     * @param int $funcionario_id
     * @param int $treinamento_id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function renovarTreinamento(Request $request, $funcionario_id, $treinamento_id)
    {
        $request->validate([
            'data_conclusao' => 'required|date',
            'data_vencimento' => 'required|date|after:data_conclusao',
            'observacoes' => 'nullable|string|max:500'
        ]);

        try {
            DB::table('funcionario_treinamentos')
                ->where('funcionario_id', $funcionario_id)
                ->where('treinamento_id', $treinamento_id)
                ->update([
                    'data_conclusao' => $request->data_conclusao,
                    'data_vencimento' => $request->data_vencimento,
                    'observacoes' => $request->observacoes,
                    'updated_at' => Carbon::now()
                ]);

            return redirect()->back()
                ->with('success', 'Treinamento renovado com sucesso!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erro ao renovar treinamento: ' . $e->getMessage());
        }
    }

    /**
     * Substitui EPI de funcionário
     * 
     * @param Request $request
     * @param int $funcionario_id
     * @param int $epi_id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function substituirEpi(Request $request, $funcionario_id, $epi_id)
    {
        $request->validate([
            'data_entrega' => 'required|date',
            'data_vencimento' => 'required|date|after:data_entrega',
            'numero_ca' => 'nullable|string|max:20',
            'observacoes' => 'nullable|string|max:500'
        ]);

        try {
            DB::table('funcionario_uniformes_epis')
                ->where('funcionario_id', $funcionario_id)
                ->where('epi_id', $epi_id)
                ->update([
                    'data_entrega' => $request->data_entrega,
                    'data_vencimento' => $request->data_vencimento,
                    'numero_ca' => $request->numero_ca,
                    'observacoes' => $request->observacoes,
                    'updated_at' => Carbon::now()
                ]);

            return redirect()->back()
                ->with('success', 'EPI substituído com sucesso!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erro ao substituir EPI: ' . $e->getMessage());
        }
    }

    /**
     * Gera relatório de validades (treinamentos e EPIs)
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function relatorioValidades(Request $request)
    {
        $dias_antecedencia = $request->get('dias_antecedencia', 30);
        
        // Treinamentos vencendo
        $treinamentos_vencendo = DB::table('funcionario_treinamentos')
            ->join('funcionarios', 'funcionario_treinamentos.funcionario_id', '=', 'funcionarios.id')
            ->join('treinamentos', 'funcionario_treinamentos.treinamento_id', '=', 'treinamentos.id')
            ->join('cargos', 'funcionarios.cargo_id', '=', 'cargos.id')
            ->where('funcionario_treinamentos.data_vencimento', '<=', Carbon::now()->addDays($dias_antecedencia))
            ->where('funcionario_treinamentos.data_vencimento', '>=', Carbon::now())
            ->select(
                'funcionarios.nome_completo',
                'funcionarios.email',
                'cargos.nome as cargo_nome',
                'treinamentos.nome as treinamento_nome',
                'funcionario_treinamentos.data_vencimento',
                'funcionario_treinamentos.data_conclusao'
            )
            ->orderBy('funcionario_treinamentos.data_vencimento')
            ->get();

        // EPIs vencendo
        $epis_vencendo = DB::table('funcionario_uniformes_epis')
            ->join('funcionarios', 'funcionario_uniformes_epis.funcionario_id', '=', 'funcionarios.id')
            ->join('epis', 'funcionario_uniformes_epis.epi_id', '=', 'epis.id')
            ->join('cargos', 'funcionarios.cargo_id', '=', 'cargos.id')
            ->where('funcionario_uniformes_epis.data_vencimento', '<=', Carbon::now()->addDays($dias_antecedencia))
            ->where('funcionario_uniformes_epis.data_vencimento', '>=', Carbon::now())
            ->whereNotNull('funcionario_uniformes_epis.epi_id')
            ->select(
                'funcionarios.nome_completo',
                'funcionarios.email',
                'cargos.nome as cargo_nome',
                'epis.nome as epi_nome',
                'funcionario_uniformes_epis.data_vencimento',
                'funcionario_uniformes_epis.data_entrega',
                'funcionario_uniformes_epis.numero_ca'
            )
            ->orderBy('funcionario_uniformes_epis.data_vencimento')
            ->get();

        return view('funcionarios.relatorio-validades', compact(
            'treinamentos_vencendo',
            'epis_vencendo',
            'dias_antecedencia'
        ));
    }

    /**
     * Relatório de funcionários
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function relatorio(Request $request)
    {
        $dados = [
            'total_funcionarios' => Funcionario::count(),
            'funcionarios_ativos' => Funcionario::ativos()->count(),
            'funcionarios_por_cargo' => Funcionario::select('cargo_id')
                ->with('cargo:id,nome')
                ->groupBy('cargo_id')
                ->selectRaw('cargo_id, count(*) as total')
                ->get(),
            'admissoes_mes' => Funcionario::whereMonth('data_admissao', Carbon::now()->month)
                ->whereYear('data_admissao', Carbon::now()->year)
                ->count(),
            'demissoes_mes' => Funcionario::whereMonth('data_demissao', Carbon::now()->month)
                ->whereYear('data_demissao', Carbon::now()->year)
                ->count()
        ];
        
        return view('funcionarios.relatorio', compact('dados'));
    }

    /**
     * Validação de dados do funcionário
     * 
     * @param Request $request
     * @param int|null $funcionarioId
     * @return \Illuminate\Validation\Validator
     */
    private function validarFuncionario(Request $request, $funcionarioId = null)
    {
        $rules = [
            'cargo_id' => 'required|exists:cargos,id',
            'nome_completo' => 'required|string|max:200',
            'email' => 'required|email|max:255|unique:funcionarios,email' . ($funcionarioId ? ',' . $funcionarioId : ''),
            'password' => $funcionarioId ? 'nullable|string|min:8|confirmed' : 'required|string|min:8|confirmed',
            'telefone_principal' => 'required|string|max:20',
            'telefones_adicionais' => 'nullable|array',
            'endereco_rua' => 'nullable|string|max:200',
            'endereco_numero' => 'nullable|string|max:20',
            'endereco_complemento' => 'nullable|string|max:100',
            'endereco_bairro' => 'nullable|string|max:100',
            'endereco_cidade' => 'nullable|string|max:100',
            'endereco_estado' => 'nullable|string|size:2',
            'endereco_cep' => 'nullable|string|max:10',
            'cpf' => 'nullable|string|max:14|unique:funcionarios,cpf' . ($funcionarioId ? ',' . $funcionarioId : ''),
            'rg' => 'nullable|string|max:20',
            'rg_orgao_emissor' => 'nullable|string|max:20',
            'data_nascimento' => 'required|date|before:today',
            'data_admissao' => 'required|date',
            'status' => 'required|in:ativo,inativo,treinamento,ferias,licenca,desligado',
            'vinculo_empregaticio' => 'required|in:clt,pj,autonomo,temporario,estagiario',
            'forma_pagamento' => 'required|in:diaria,mensal,comissionado,misto',
            'valor_base' => 'required|numeric|min:0',
            'banco_nome' => 'nullable|string|max:100',
            'banco_agencia' => 'nullable|string|max:10',
            'banco_conta' => 'nullable|string|max:20',
            'banco_tipo_conta' => 'nullable|in:corrente,poupanca',
            'pix_chave' => 'nullable|string|max:255',
            'pode_acessar_sistema' => 'nullable|boolean',
            'uniformes' => 'nullable|array',
            'uniformes.*' => 'exists:uniformes,id',
            'treinamentos' => 'nullable|array',
            'treinamentos.*' => 'exists:treinamentos,id',
            'epis' => 'nullable|array',
            'epis.*' => 'exists:epis,id'
        ];
        
        $messages = [
            'cargo_id.required' => 'O cargo é obrigatório.',
            'cargo_id.exists' => 'Cargo selecionado não existe.',
            'nome_completo.required' => 'O nome completo é obrigatório.',
            'cpf.max' => 'O CPF deve ter no máximo 14 caracteres.',
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'email.required' => 'O email é obrigatório.',
            'email.email' => 'Email deve ter um formato válido.',
            'email.unique' => 'Este email já está cadastrado.',
            'data_nascimento.before' => 'Data de nascimento deve ser anterior a hoje.',
            'data_admissao.required' => 'A data de admissão é obrigatória.',
            'valor_base.required' => 'O salário base é obrigatório.',
            'valor_base.numeric' => 'O salário deve ser um valor numérico.',
            'valor_base.min' => 'O salário deve ser maior que zero.'
        ];
        
        return Validator::make($request->all(), $rules, $messages);
    }
}
