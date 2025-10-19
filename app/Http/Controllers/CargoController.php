<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Controller para gerenciamento de cargos
 * 
 * Responsável por todas as operações CRUD de cargos,
 * incluindo gestão de EPIs necessários e relatórios.
 */
class CargoController extends Controller
{
    /**
     * Exibe a listagem de cargos
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $query = Cargo::query();
        
        // Filtros de busca
        if ($request->filled('busca')) {
            $query->buscarPorNome($request->busca);
        }
        
        if ($request->filled('status')) {
            if ($request->status === 'ativo') {
                $query->ativos();
            } else {
                $query->where('ativo', false);
            }
        }
        
        // Ordenação
        $ordenacao = $request->get('ordenacao', 'nome');
        $direcao = $request->get('direcao', 'asc');
        $query->orderBy($ordenacao, $direcao);
        
        $cargos = $query->withCount('funcionarios')->paginate(15)->withQueryString();
        
        return view('cargos.index', compact('cargos'));
    }

    /**
     * Exibe o formulário de criação de cargo
     * 
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('cargos.create');
    }

    /**
     * Armazena um novo cargo
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // Para modal rápido, apenas validar campos básicos
        if ($request->ajax() || $request->wantsJson()) {
            $rules = [
                'nome' => 'required|string|max:255|unique:cargos,nome',
                'descricao' => 'nullable|string|max:1000',
                'nivel_acesso' => 'required|in:basico,intermediario,avancado,gerencial',
                'quantidade_uniformes' => 'required|integer|min:1'
            ];
            
            $messages = [
                'nome.required' => 'O nome do cargo é obrigatório.',
                'nome.unique' => 'Já existe um cargo com este nome.'
            ];
            
            $validator = Validator::make($request->all(), $rules, $messages);
            
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dados inválidos',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            try {
                DB::beginTransaction();
                
                $cargo = Cargo::create([
                    'nome' => $request->nome,
                    'descricao' => $request->descricao,
                    'salario_base' => 0, // Valor padrão para modal rápido
                    'nivel_acesso' => $request->nivel_acesso,
                    'quantidade_uniformes' => $request->quantidade_uniformes,
                    'ativo' => true
                ]);
                
                DB::commit();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Cargo cadastrado com sucesso!',
                    'cargo' => [
                        'id' => $cargo->id,
                        'nome' => $cargo->nome,
                        'descricao' => $cargo->descricao
                    ]
                ]);
                
            } catch (\Exception $e) {
                DB::rollback();
                
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao cadastrar cargo: ' . $e->getMessage()
                ], 500);
            }
        }
        
        // Validação completa para formulário normal
        $validator = $this->validarCargo($request);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->with('errors', $validator->errors())
                ->withInput();
        }
        
        try {
            DB::beginTransaction();
            
            $cargo = Cargo::create($request->validated());
            
            DB::commit();
            
            return redirect()->route('cargos.show', ['cargo' => $cargo->id])
                ->with('success', 'Cargo cadastrado com sucesso!');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->back()
                ->with('error', 'Erro ao cadastrar cargo: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Exibe os detalhes de um cargo
     * 
     * @param Cargo $cargo
     * @return \Illuminate\View\View
     */
    public function show(Cargo $cargo)
    {
        $cargo->load([
            'funcionarios' => function($query) {
                $query->ativos()
                      ->orderBy('nome_completo')
                      ->limit(10);
            }
        ]);
        
        // Estatísticas do cargo
        $estatisticas = [
            'total_funcionarios' => $cargo->funcionarios()->count(),
            'funcionarios_ativos' => $cargo->funcionariosAtivos()->count(),
            'salario_medio' => (float) ($cargo->funcionarios()
                ->where('status', 'ativo')
                ->avg('salario_atual') ?? 0),
            'admissoes_mes' => (int) $cargo->funcionarios()
                ->whereMonth('data_admissao', (string) now()->month)
                ->whereYear('data_admissao', (string) now()->year)
                ->count()
        ];
        
        return view('cargos.show', compact('cargo', 'estatisticas'));
    }

    /**
     * Exibe o formulário de edição de cargo
     * 
     * @param Cargo $cargo
     * @return \Illuminate\View\View
     */
    public function edit(Cargo $cargo)
    {
        return view('cargos.edit', compact('cargo'));
    }

    /**
     * Atualiza um cargo
     * 
     * @param Request $request
     * @param Cargo $cargo
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Cargo $cargo)
    {
        $validator = $this->validarCargo($request, $cargo->id);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator->errors())
                ->withInput();
        }
        
        try {
            DB::beginTransaction();
            
            $cargo->update($request->validated());
            
            DB::commit();
            
            return redirect()->route('cargos.show', ['cargo' => $cargo->id])
                ->with('success', 'Cargo atualizado com sucesso!');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->back()
                ->with('error', 'Erro ao atualizar cargo: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove um cargo (soft delete)
     * 
     * @param Cargo $cargo
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Cargo $cargo)
    {
        try {
            // Verificar se tem funcionários ativos
            $funcionariosAtivos = $cargo->funcionariosAtivos()->count();
            
            if ($funcionariosAtivos > 0) {
                return redirect()->back()
                    ->with('error', 'Não é possível excluir cargo com funcionários ativos.');
            }
            
            DB::beginTransaction();
            
            // Marcar como inativo ao invés de excluir
            $cargo->update(['ativo' => false]);
            
            DB::commit();
            
            return redirect()->route('cargos.index')
                ->with('success', 'Cargo desativado com sucesso.');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->back()
                ->with('error', 'Erro ao desativar cargo: ' . $e->getMessage());
        }
    }

    /**
     * Ativa um cargo desativado
     * 
     * @param Cargo $cargo
     * @return \Illuminate\Http\RedirectResponse
     */
    public function ativar(Cargo $cargo)
    {
        try {
            $cargo->update(['ativo' => true]);
            
            return redirect()->back()
                ->with('success', 'Cargo ativado com sucesso.');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erro ao ativar cargo: ' . $e->getMessage());
        }
    }

    /**
     * Relatório de cargos
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function relatorio(Request $request)
    {
        $dados = [
            'total_cargos' => Cargo::count(),
            'cargos_ativos' => Cargo::ativos()->count(),
            'cargos_com_funcionarios' => Cargo::has('funcionarios')->count(),
            'cargo_mais_funcionarios' => Cargo::withCount('funcionarios')
                ->orderBy('funcionarios_count', 'desc')
                ->first(),
            'salario_medio_geral' => Cargo::join('funcionarios', 'cargos.id', '=', 'funcionarios.cargo_id')
                ->where('funcionarios.status', 'ativo')
                ->avg('funcionarios.salario_atual'),
            'cargos_por_faixa_salarial' => Cargo::selectRaw('
                CASE 
                    WHEN salario_base < 2000 THEN "Até R$ 2.000"
                    WHEN salario_base BETWEEN 2000 AND 5000 THEN "R$ 2.000 - R$ 5.000"
                    WHEN salario_base BETWEEN 5000 AND 10000 THEN "R$ 5.000 - R$ 10.000"
                    ELSE "Acima de R$ 10.000"
                END as faixa,
                COUNT(*) as total
            ')
                ->groupBy('faixa')
                ->get()
        ];
        
        return view('cargos.relatorio', compact('dados'));
    }

    /**
     * API para buscar cargos (para select2 ou similar)
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function api(Request $request)
    {
        $query = Cargo::ativos();
        
        if ($request->filled('q')) {
            $query->buscarPorNome($request->q);
        }
        
        $cargos = $query->select('id', 'nome', 'salario_base')
            ->orderBy('nome')
            ->limit(20)
            ->get();
        
        return response()->json([
            'results' => $cargos->map(function($cargo) {
                return [
                    'id' => $cargo->id,
                    'text' => $cargo->nome . ' - ' . $cargo->salario_formatado
                ];
            })
        ]);
    }

    /**
     * Validação de dados do cargo
     * 
     * @param Request $request
     * @param int|null $cargoId
     * @return \Illuminate\Validation\Validator
     */
    private function validarCargo(Request $request, $cargoId = null)
    {
        $rules = [
            'nome' => 'required|string|max:255|unique:cargos,nome' . ($cargoId ? ',' . $cargoId : ''),
            'descricao' => 'nullable|string|max:1000',
            'salario_base' => 'required|numeric|min:0',
            'nivel' => 'required|in:junior,pleno,senior,especialista,coordenador,gerente,diretor',
            'departamento' => 'nullable|string|max:100',
            'carga_horaria' => 'required|integer|min:1|max:44',
            'requer_experiencia' => 'boolean',
            'tempo_experiencia_minimo' => 'nullable|integer|min:0',
            'escolaridade_minima' => 'nullable|in:fundamental,medio,tecnico,superior,pos_graduacao,mestrado,doutorado',
            'epis_necessarios' => 'nullable|array',
            'epis_necessarios.*' => 'string|max:255',
            'observacoes' => 'nullable|string|max:1000',
            'ativo' => 'boolean'
        ];
        
        $messages = [
            'nome.required' => 'O nome do cargo é obrigatório.',
            'nome.unique' => 'Já existe um cargo com este nome.',
            'salario_base.required' => 'O salário base é obrigatório.',
            'salario_base.numeric' => 'O salário deve ser um valor numérico.',
            'salario_base.min' => 'O salário deve ser maior que zero.',
            'nivel.required' => 'O nível do cargo é obrigatório.',
            'nivel.in' => 'Nível selecionado é inválido.',
            'carga_horaria.required' => 'A carga horária é obrigatória.',
            'carga_horaria.min' => 'A carga horária deve ser pelo menos 1 hora.',
            'carga_horaria.max' => 'A carga horária não pode exceder 44 horas.',
            'tempo_experiencia_minimo.min' => 'O tempo de experiência deve ser positivo.',
            'escolaridade_minima.in' => 'Escolaridade selecionada é inválida.'
        ];
        
        return Validator::make($request->all(), $rules, $messages);
    }
}
