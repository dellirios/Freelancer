<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Controller de API para gerenciamento de itens/ingredientes
 * 
 * Implementa endpoints RESTful com autenticação Sanctum
 * e respostas padronizadas em JSON
 */
class ItemApiController extends Controller
{
    /**
     * Lista todos os itens com paginação
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 15);
            $search = $request->get('search');
            $categoriaId = $request->get('categoria_id');
            
            $query = Item::with([
                'categoria:id,nome',
                'modosPreparoOpcoes.modoPreparo:id,nome'
            ])->select('id', 'nome', 'unidade_medida', 'custo_por_unidade', 'categoria_id', 'created_at');
            
            if ($search) {
                $query->where('nome', 'like', '%' . $search . '%');
            }
            
            if ($categoriaId) {
                $query->where('categoria_id', $categoriaId);
            }
            
            $itens = $query->orderBy('nome')->paginate($perPage);
            
            return response()->json([
                'success' => true,
                'data' => $itens->items(),
                'meta' => [
                    'current_page' => $itens->currentPage(),
                    'last_page' => $itens->lastPage(),
                    'per_page' => $itens->perPage(),
                    'total' => $itens->total()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar itens.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Cria um novo item
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        try {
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

            // Carregar o item com relacionamentos para retorno
            $item->load([
                'categoria:id,nome',
                'modosPreparoOpcoes.modoPreparo:id,nome'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Item criado com sucesso!',
                'data' => $item
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dados inválidos.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar item.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Exibe um item específico
     * 
     * @param Item $item
     * @return JsonResponse
     */
    public function show(Item $item): JsonResponse
    {
        try {
            $item->load([
                'categoria:id,nome',
                'modosPreparoOpcoes.modoPreparo:id,nome',
                'coqueteis:id,nome'
            ]);

            return response()->json([
                'success' => true,
                'data' => $item
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar item.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Atualiza um item existente
     * 
     * @param Request $request
     * @param Item $item
     * @return JsonResponse
     */
    public function update(Request $request, Item $item): JsonResponse
    {
        try {
            $validated = $request->validate([
                'nome' => 'required|string|max:255|unique:itens,nome,' . $item->id,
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

            DB::beginTransaction();

            $item->update([
                'nome' => $validated['nome'],
                'unidade_medida' => $validated['unidade_medida'],
                'custo_por_unidade' => $validated['custo_por_unidade'],
                'categoria_id' => $validated['categoria_id']
            ]);

            // Atualizar opções de modo de preparo
            $item->modosPreparoOpcoes()->detach();
            if (!empty($validated['modos_preparo_opcoes'])) {
                $item->modosPreparoOpcoes()->attach($validated['modos_preparo_opcoes']);
            }

            DB::commit();

            // Carregar o item atualizado com relacionamentos
            $item->load([
                'categoria:id,nome',
                'modosPreparoOpcoes.modoPreparo:id,nome'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Item atualizado com sucesso!',
                'data' => $item
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dados inválidos.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar item.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Remove um item
     * 
     * @param Item $item
     * @return JsonResponse
     */
    public function destroy(Item $item): JsonResponse
    {
        try {
            // Verificar se o item está sendo usado em coquetéis
            $coqueteisCount = $item->coqueteis()->count();
            if ($coqueteisCount > 0) {
                $coqueteisNomes = $item->coqueteis()->pluck('nome')->take(3)->implode(', ');
                $mensagemExtra = $coqueteisCount > 3 ? " e mais " . ($coqueteisCount - 3) . " outros" : "";
                
                return response()->json([
                    'success' => false,
                    'message' => "Não é possível excluir este item porque ele está sendo utilizado em {$coqueteisCount} coquetel(éis): {$coqueteisNomes}{$mensagemExtra}. " .
                                "Para excluir este item, primeiro remova-o dos coquetéis ou exclua os coquetéis que o utilizam.",
                    'coqueteis_vinculados' => $item->coqueteis()->select('id', 'nome')->get()
                ], 409);
            }

            DB::beginTransaction();
            
            // Remover relacionamentos com opções de modo de preparo
            $item->modosPreparoOpcoes()->detach();
            
            // Excluir o item
            $item->delete();
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Item excluído com sucesso!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir item.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Retorna itens de uma categoria específica
     * 
     * @param int $categoriaId
     * @return JsonResponse
     */
    public function getByCategory(int $categoriaId): JsonResponse
    {
        try {
            // Verificar se a categoria existe
            $categoria = Category::find($categoriaId);
            if (!$categoria) {
                return response()->json([
                    'success' => false,
                    'message' => 'Categoria não encontrada.'
                ], 404);
            }

            $itens = Item::where('categoria_id', $categoriaId)
                ->select('id', 'nome', 'unidade_medida', 'custo_por_unidade')
                ->orderBy('nome')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'categoria' => $categoria->only(['id', 'nome']),
                    'itens' => $itens
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar itens da categoria.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}