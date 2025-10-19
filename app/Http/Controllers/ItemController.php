<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\ModoPreparo;
use App\Models\ModoPreparoOpcao;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Controller para gerenciamento de insumos/itens
 * 
 * Implementa CRUD completo com validações e relacionamentos
 */
class ItemController extends Controller
{
    /**
     * Exibe listagem de itens com eager loading
     * 
     * @return View
     */
    public function index(): View
    {
        try {
            $itens = Item::with([
                'categoria:id,nome',
                'modosPreparoOpcoes.modoPreparo:id,nome',
                'coqueteis:id,nome'
            ])
                ->select('id', 'nome', 'unidade_medida', 'custo_por_unidade', 'categoria_id', 'created_at')
                ->orderBy('nome')
                ->paginate(15);

            return view('itens.index', compact('itens'));
        } catch (\Exception $e) {
            return view('itens.index', [
                'itens' => collect(),
                'error' => 'Erro ao carregar itens: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Exibe formulário para criar novo item
     * 
     * @return View|RedirectResponse
     */
    public function create(): View|RedirectResponse
    {
        try {
            $categorias = Category::select('id', 'nome')
                ->orderBy('nome')
                ->get();

            $modosPreparos = ModoPreparo::with([
                'opcoes:id,modo_preparo_id,opcao'
            ])
                ->select('id', 'nome')
                ->orderBy('nome')
                ->get();

            return view('itens.create', compact('categorias', 'modosPreparos'));
        } catch (\Exception $e) {
            return redirect()->route('itens.index')
                ->with('error', 'Erro ao carregar formulário: ' . $e->getMessage());
        }
    }

    /**
     * Armazena novo item no banco de dados
     * 
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255|unique:itens,nome',
            'unidade_medida' => 'required|string|max:50',
            'custo_por_unidade' => 'required|numeric|min:0|max:999999.99',
            'categoria_id' => 'required|exists:categorias,id',
            'modos_preparo_opcoes' => 'nullable|array',
            'modos_preparo_opcoes.*' => 'exists:modo_preparo_opcoes,id'
        ], [
            'nome.required' => 'O nome do item é obrigatório.',
            'nome.unique' => 'Já existe um item com este nome.',
            'unidade_medida.required' => 'A unidade de medida é obrigatória.',
            'custo_por_unidade.required' => 'O custo por unidade é obrigatório.',
            'custo_por_unidade.numeric' => 'O custo deve ser um valor numérico.',
            'custo_por_unidade.min' => 'O custo não pode ser negativo.',
            'categoria_id.required' => 'A categoria é obrigatória.',
            'categoria_id.exists' => 'Categoria selecionada não existe.'
        ]);

        try {
            DB::beginTransaction();

            $item = Item::create([
                'nome' => $validated['nome'],
                'unidade_medida' => $validated['unidade_medida'],
                'custo_por_unidade' => $validated['custo_por_unidade'],
                'categoria_id' => $validated['categoria_id']
            ]);

            // Anexar opções de modo de preparo se fornecidas
            if (!empty($validated['modos_preparo_opcoes'])) {
                $item->modosPreparoOpcoes()->attach($validated['modos_preparo_opcoes']);
            }

            DB::commit();

            return redirect()->route('itens.show', ['item' => $item->id])
                ->with('success', 'Item criado com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Erro ao criar item. Tente novamente.');
        }
    }

    /**
     * Exibe detalhes de um item específico
     * 
     * @param Item $item
     * @return View|RedirectResponse
     */
    public function show(Item $item): View|RedirectResponse
    {
        try {
            if (!$item->exists) {
                return redirect()->route('itens.index')
                    ->with('error', 'Item não encontrado.');
            }

            $item->load([
                'categoria:id,nome',
                'modosPreparoOpcoes.modoPreparo:id,nome',
                'coqueteis:id,nome'
            ]);

            return view('itens.show', compact('item'));
        } catch (\Exception $e) {
            return redirect()->route('itens.index')
                ->with('error', 'Erro ao carregar item: ' . $e->getMessage());
        }
    }

    /**
     * Exibe formulário para editar item
     * 
     * @param Item $item
     * @return View|RedirectResponse
     */
    public function edit(Item $item): View|RedirectResponse
    {
        try {
            if (!$item->exists) {
                return redirect()->route('itens.index')
                    ->with('error', 'Item não encontrado.');
            }

            $item->load('modosPreparoOpcoes');
            
            $categorias = Category::select('id', 'nome')
                ->orderBy('nome')
                ->get();

            $modosPreparos = ModoPreparo::with([
                'opcoes:id,modo_preparo_id,opcao'
            ])
                ->select('id', 'nome')
                ->orderBy('nome')
                ->get();

            $modosPreparoOpcoesSelecionadas = $item->modosPreparoOpcoes ? $item->modosPreparoOpcoes->pluck('id')->toArray() : [];

            return view('itens.edit', compact('item', 'categorias', 'modosPreparos', 'modosPreparoOpcoesSelecionadas'));
        } catch (\Exception $e) {
            return redirect()->route('itens.index')
                ->with('error', 'Erro ao carregar formulário de edição: ' . $e->getMessage());
        }
    }

    /**
     * Atualiza item no banco de dados
     * 
     * @param Request $request
     * @param Item $item
     * @return RedirectResponse
     */
    public function update(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255', Rule::unique('itens', 'nome')->ignore($item->id)],
            'unidade_medida' => 'required|string|max:50',
            'custo_por_unidade' => 'required|numeric|min:0|max:999999.99',
            'categoria_id' => 'required|exists:categorias,id',
            'modos_preparo_opcoes' => 'nullable|array',
            'modos_preparo_opcoes.*' => 'exists:modo_preparo_opcoes,id'
        ], [
            'nome.required' => 'O nome do item é obrigatório.',
            'nome.unique' => 'Já existe um item com este nome.',
            'unidade_medida.required' => 'A unidade de medida é obrigatória.',
            'custo_por_unidade.required' => 'O custo por unidade é obrigatório.',
            'custo_por_unidade.numeric' => 'O custo deve ser um valor numérico.',
            'custo_por_unidade.min' => 'O custo não pode ser negativo.',
            'categoria_id.required' => 'A categoria é obrigatória.',
            'categoria_id.exists' => 'Categoria selecionada não existe.'
        ]);

        try {
            DB::beginTransaction();

            $item->update([
                'nome' => $validated['nome'],
                'unidade_medida' => $validated['unidade_medida'],
                'custo_por_unidade' => $validated['custo_por_unidade'],
                'categoria_id' => $validated['categoria_id']
            ]);

            // Sincronizar opções de modo de preparo
            $modosPreparoOpcoes = $validated['modos_preparo_opcoes'] ?? [];
            $item->modosPreparoOpcoes()->sync($modosPreparoOpcoes);

            DB::commit();

            return redirect()->route('itens.show', ['item' => $item->id])
                ->with('success', 'Item atualizado com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Erro ao atualizar item. Tente novamente.');
        }
    }

    /**
     * Remove item do banco de dados
     * 
     * @param Item $item
     * @return RedirectResponse
     */
    public function destroy(Item $item): RedirectResponse
    {
        try {
            // Verificar se o item está sendo usado em coquetéis
            $coqueteisCount = $item->coqueteis()->count();
            if ($coqueteisCount > 0) {
                $coqueteisNomes = $item->coqueteis()->pluck('nome')->take(3)->implode(', ');
                $mensagemExtra = $coqueteisCount > 3 ? " e mais " . ($coqueteisCount - 3) . " outros" : "";
                
                return back()->with('error', 
                    "Não é possível excluir este item porque ele está sendo utilizado em {$coqueteisCount} coquetel(éis): {$coqueteisNomes}{$mensagemExtra}. " .
                    "Para excluir este item, primeiro remova-o dos coquetéis ou exclua os coquetéis que o utilizam."
                );
            }

            DB::beginTransaction();
            
            // Remover relacionamentos com opções de modo de preparo
            $item->modosPreparoOpcoes()->detach();
            
            // Excluir o item
            $item->delete();
            
            DB::commit();

            return redirect()->route('itens.index')
                ->with('success', 'Item excluído com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao excluir item. Tente novamente.');
        }
    }

    /**
     * Retorna itens de uma categoria específica para uso em APIs ou AJAX
     * 
     * @param int $categoriaId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getByCategory(int $categoriaId): \Illuminate\Http\JsonResponse
    {
        try {
            $itens = Item::where('categoria_id', $categoriaId)
                ->select('id', 'nome', 'unidade_medida', 'custo_por_unidade')
                ->orderBy('nome')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $itens
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar itens da categoria.'
            ], 500);
        }
    }
}