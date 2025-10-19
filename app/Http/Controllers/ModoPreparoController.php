<?php

namespace App\Http\Controllers;

use App\Models\ModoPreparo;
use App\Models\ModoPreparoOpcao;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Controller para gerenciamento de modos de preparo e suas opções
 * 
 * Implementa CRUD completo com gerenciamento de opções associadas
 */
class ModoPreparoController extends Controller
{
    /**
     * Exibe listagem de modos de preparo com contagem de opções
     * 
     * @return View
     */
    public function index(): View
    {
        try {
            $modosPreparos = ModoPreparo::withCount('opcoes')
                ->select('id', 'nome', 'created_at')
                ->orderBy('nome')
                ->paginate(15);

            return view('modos-preparo.index', compact('modosPreparos'));
        } catch (\Exception $e) {
            return view('modos-preparo.index', [
                'modosPreparos' => collect(),
                'error' => 'Erro ao carregar modos de preparo: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Exibe formulário para criar novo modo de preparo
     * 
     * @return View
     */
    public function create(): View
    {
        return view('modos-preparo.create');
    }

    /**
     * Armazena novo modo de preparo no banco de dados
     * 
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255|unique:modos_preparo,nome',
            'descricao' => 'nullable|string|max:500',
            'ativo' => 'nullable|boolean',
            'opcoes' => 'nullable|array',
            'opcoes.*.nome' => 'required|string|max:255',
            'opcoes.*.descricao' => 'nullable|string|max:500'
        ], [
            'nome.required' => 'O nome do modo de preparo é obrigatório.',
            'nome.unique' => 'Já existe um modo de preparo com este nome.',
            'nome.max' => 'O nome não pode ter mais de 255 caracteres.',
            'opcoes.*.nome.required' => 'O nome da opção é obrigatório.',
            'opcoes.*.nome.max' => 'O nome da opção não pode ter mais de 255 caracteres.',
            'opcoes.*.descricao.max' => 'A descrição da opção não pode ter mais de 500 caracteres.'
        ]);

        try {
            DB::beginTransaction();

            $modoPreparo = ModoPreparo::create([
                'nome' => $validated['nome'],
                'descricao' => $validated['descricao'] ?? null,
                'ativo' => (bool) ($validated['ativo'] ?? true)
            ]);

            // Criar opções se fornecidas
            if (!empty($validated['opcoes'])) {
                foreach ($validated['opcoes'] as $opcaoData) {
                    if (!empty(trim($opcaoData['nome']))) {
                        ModoPreparoOpcao::create([
                            'modo_preparo_id' => $modoPreparo->id,
                            'opcao' => trim($opcaoData['nome']),
                            'descricao' => !empty($opcaoData['descricao']) ? trim($opcaoData['descricao']) : null,
                            'ativo' => true
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('modos-preparo.show', ['modo_preparo' => $modoPreparo->id])
                ->with('success', 'Modo de preparo criado com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Erro ao criar modo de preparo. Tente novamente.');
        }
    }

    /**
     * Exibe detalhes de um modo de preparo específico
     * 
     * @param ModoPreparo $modoPreparo
     * @return View|RedirectResponse
     */
    public function show(ModoPreparo $modoPreparo): View|RedirectResponse
    {
        try {
            if (!$modoPreparo->exists) {
                return redirect()->route('modos-preparo.index')
                    ->with('error', 'Modo de preparo não encontrado.');
            }

            $modoPreparo->load([
                'opcoes:id,modo_preparo_id,opcao,created_at'
            ]);

            return view('modos-preparo.show', compact('modoPreparo'));
        } catch (\Exception $e) {
            return redirect()->route('modos-preparo.index')
                ->with('error', 'Erro ao carregar modo de preparo: ' . $e->getMessage());
        }
    }

    /**
     * Exibe formulário para editar modo de preparo
     * 
     * @param ModoPreparo $modoPreparo
     * @return View|RedirectResponse
     */
    public function edit(ModoPreparo $modoPreparo): View|RedirectResponse
    {
        try {
            if (!$modoPreparo->exists) {
                return redirect()->route('modos-preparo.index')
                    ->with('error', 'Modo de preparo não encontrado.');
            }

            $modoPreparo->load('opcoes');

            return view('modos-preparo.edit', compact('modoPreparo'));
        } catch (\Exception $e) {
            return redirect()->route('modos-preparo.index')
                ->with('error', 'Erro ao carregar formulário de edição: ' . $e->getMessage());
        }
    }

    /**
     * Atualiza modo de preparo no banco de dados
     * 
     * @param Request $request
     * @param ModoPreparo $modoPreparo
     * @return RedirectResponse
     */
    public function update(Request $request, ModoPreparo $modoPreparo): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255', Rule::unique('modos_preparo', 'nome')->ignore($modoPreparo->id)],
            'opcoes' => 'nullable|array',
            'opcoes.*' => 'required|string|max:255|distinct',
            'opcoes_existentes' => 'nullable|array',
            'opcoes_existentes.*' => 'exists:modo_preparo_opcoes,id'
        ], [
            'nome.required' => 'O nome do modo de preparo é obrigatório.',
            'nome.unique' => 'Já existe um modo de preparo com este nome.',
            'nome.max' => 'O nome não pode ter mais de 255 caracteres.',
            'opcoes.*.required' => 'Todas as opções devem ser preenchidas.',
            'opcoes.*.max' => 'As opções não podem ter mais de 255 caracteres.',
            'opcoes.*.distinct' => 'As opções não podem ser duplicadas.'
        ]);

        try {
            DB::beginTransaction();

            $modoPreparo->update([
                'nome' => $validated['nome']
            ]);

            // Remover opções não selecionadas
            $opcoesExistentes = $validated['opcoes_existentes'] ?? [];
            $modoPreparo->opcoes()
                ->whereNotIn('id', $opcoesExistentes)
                ->delete();

            // Adicionar novas opções
            if (!empty($validated['opcoes'])) {
                foreach ($validated['opcoes'] as $opcao) {
                    if (!empty(trim($opcao))) {
                        ModoPreparoOpcao::create([
                            'modo_preparo_id' => $modoPreparo->id,
                            'opcao' => trim($opcao)
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('modos-preparo.show', ['modo_preparo' => $modoPreparo->id])
                ->with('success', 'Modo de preparo atualizado com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Erro ao atualizar modo de preparo. Tente novamente.');
        }
    }

    /**
     * Remove modo de preparo do banco de dados
     * 
     * @param ModoPreparo $modoPreparo
     * @return RedirectResponse
     */
    public function destroy(ModoPreparo $modoPreparo): RedirectResponse
    {
        try {
            DB::beginTransaction();

            // Verificar se o modo de preparo está sendo usado em itens
            $itensUsando = DB::table('item_modo_preparo_opcoes')
                ->whereIn('modo_preparo_opcao_id', function($query) use ($modoPreparo) {
                    $query->select('id')
                        ->from('modo_preparo_opcoes')
                        ->where('modo_preparo_id', $modoPreparo->id);
                })
                ->count();

            if ($itensUsando > 0) {
                return back()->with('error', 
                    "Não é possível excluir este modo de preparo pois ele está sendo usado em {$itensUsando} item(ns).");
            }

            // Remover opções associadas
            $modoPreparo->opcoes()->delete();
            
            // Remover modo de preparo
            $modoPreparo->delete();

            DB::commit();

            return redirect()->route('modos-preparo.index')
                ->with('success', 'Modo de preparo removido com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao remover modo de preparo. Tente novamente.');
        }
    }

    /**
     * Cria uma nova opção para um modo de preparo
     * 
     * @param Request $request
     * @return RedirectResponse
     */
    public function storeOpcao(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'modo_preparo_id' => 'required|exists:modos_preparo,id',
                'opcao' => 'required|string|max:255',
                'descricao' => 'nullable|string|max:500',
                'ativo' => 'boolean'
            ]);

            // Verificar se a opção já existe para este modo de preparo
            $existeOpcao = ModoPreparoOpcao::where('modo_preparo_id', $validated['modo_preparo_id'])
                ->where('opcao', $validated['opcao'])
                ->exists();

            if ($existeOpcao) {
                return back()->with('error', 'Esta opção já existe para este modo de preparo.');
            }

            ModoPreparoOpcao::create([
                'modo_preparo_id' => $validated['modo_preparo_id'],
                'opcao' => $validated['opcao'],
                'descricao' => $validated['descricao'] ?? null,
                'ativo' => $validated['ativo'] ?? true
            ]);

            return back()->with('success', 'Opção adicionada com sucesso!');

        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao adicionar opção. Tente novamente.');
        }
    }

    /**
     * Remove uma opção específica de um modo de preparo
     * 
     * @param ModoPreparo $modoPreparo
     * @param ModoPreparoOpcao $opcao
     * @return RedirectResponse
     */
    public function destroyOpcao(ModoPreparo $modoPreparo, ModoPreparoOpcao $opcao): RedirectResponse
    {
        try {
            // Verificar se a opção pertence ao modo de preparo
            if ($opcao->modo_preparo_id !== $modoPreparo->id) {
                return back()->with('error', 'Opção não pertence a este modo de preparo.');
            }

            // Verificar se a opção está sendo usada em itens
            if ($opcao->itens()->count() > 0) {
                return back()->with('error', 'Não é possível excluir esta opção pois ela está sendo usada em itens.');
            }

            $opcao->delete();

            return back()->with('success', 'Opção excluída com sucesso!');

        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao excluir opção. Tente novamente.');
        }
    }

    /**
     * Retorna lista de modos de preparo com opções para uso em APIs ou AJAX
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function api(): \Illuminate\Http\JsonResponse
    {
        try {
            $modosPreparos = ModoPreparo::with([
                'opcoes:id,modo_preparo_id,opcao'
            ])
                ->select('id', 'nome')
                ->orderBy('nome')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $modosPreparos
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar modos de preparo.'
            ], 500);
        }
    }
}