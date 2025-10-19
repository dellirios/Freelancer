<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coquetel;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Controller de API para gerenciamento de coquetéis
 * 
 * Implementa endpoints RESTful com autenticação Sanctum
 * e respostas padronizadas em JSON
 */
class CoqueteiApiController extends Controller
{
    /**
     * Lista todos os coquetéis com paginação
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 15);
            $search = $request->get('search');
            
            $query = Coquetel::with([
                'itens:id,nome,unidade_medida,custo_por_unidade',
                'itens.categoria:id,nome'
            ])->select('id', 'nome', 'descricao', 'created_at');
            
            if ($search) {
                $query->where('nome', 'like', '%' . $search . '%')
                      ->orWhere('descricao', 'like', '%' . $search . '%');
            }
            
            $coqueteis = $query->orderBy('nome')->paginate($perPage);
            
            return response()->json([
                'success' => true,
                'data' => $coqueteis->items(),
                'meta' => [
                    'current_page' => $coqueteis->currentPage(),
                    'last_page' => $coqueteis->lastPage(),
                    'per_page' => $coqueteis->perPage(),
                    'total' => $coqueteis->total()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar coquetéis.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Lista pública de coquetéis (sem autenticação)
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function publicIndex(Request $request): JsonResponse
    {
        try {
            $perPage = min($request->get('per_page', 10), 50); // Máximo 50 por página
            
            $coqueteis = Coquetel::select('id', 'nome', 'descricao')
                ->orderBy('nome')
                ->paginate($perPage);
            
            return response()->json([
                'success' => true,
                'data' => $coqueteis->items(),
                'meta' => [
                    'current_page' => $coqueteis->currentPage(),
                    'last_page' => $coqueteis->lastPage(),
                    'per_page' => $coqueteis->perPage(),
                    'total' => $coqueteis->total()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar coquetéis.'
            ], 500);
        }
    }

    /**
     * Cria um novo coquetel
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'nome' => 'required|string|max:255|unique:coqueteis,nome',
                'descricao' => 'nullable|string|max:1000',
                'instrucoes_preparo' => 'nullable|string|max:2000',
                'itens' => 'required|array|min:1',
                'itens.*.id' => 'required|exists:itens,id',
                'itens.*.quantidade' => 'required|numeric|min:0.01|max:9999.99'
            ], [
                'nome.required' => 'O nome do coquetel é obrigatório.',
                'nome.unique' => 'Já existe um coquetel com este nome.',
                'itens.required' => 'É necessário adicionar pelo menos um ingrediente.',
                'itens.*.id.exists' => 'Um ou mais ingredientes selecionados não existem.',
                'itens.*.quantidade.required' => 'A quantidade é obrigatória para todos os ingredientes.',
                'itens.*.quantidade.min' => 'A quantidade deve ser maior que zero.'
            ]);

            DB::beginTransaction();

            $coquetel = Coquetel::create([
                'nome' => $validated['nome'],
                'descricao' => $validated['descricao'],
                'instrucoes_preparo' => $validated['instrucoes_preparo']
            ]);

            // Anexar ingredientes com quantidades
            foreach ($validated['itens'] as $item) {
                $coquetel->itens()->attach($item['id'], [
                    'quantidade' => $item['quantidade']
                ]);
            }

            DB::commit();

            // Carregar o coquetel com relacionamentos para retorno
            $coquetel->load([
                'itens:id,nome,unidade_medida,custo_por_unidade',
                'itens.categoria:id,nome'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Coquetel criado com sucesso!',
                'data' => $coquetel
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
                'message' => 'Erro ao criar coquetel.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Exibe um coquetel específico
     * 
     * @param Coquetel $coquetel
     * @return JsonResponse
     */
    public function show(Coquetel $coquetel): JsonResponse
    {
        try {
            $coquetel->load([
                'itens' => function($query) {
                    $query->select('itens.id', 'itens.nome', 'itens.unidade_medida', 'itens.custo_por_unidade', 'itens.categoria_id')
                          ->with('categoria:id,nome')
                          ->withPivot('quantidade');
                }
            ]);
            
            $custoTotal = $coquetel->calcularCustoTotal();

            return response()->json([
                'success' => true,
                'data' => [
                    'coquetel' => $coquetel,
                    'custo_total' => $custoTotal
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar coquetel.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Atualiza um coquetel existente
     * 
     * @param Request $request
     * @param Coquetel $coquetel
     * @return JsonResponse
     */
    public function update(Request $request, Coquetel $coquetel): JsonResponse
    {
        try {
            $validated = $request->validate([
                'nome' => 'required|string|max:255|unique:coqueteis,nome,' . $coquetel->id,
                'descricao' => 'nullable|string|max:1000',
                'instrucoes_preparo' => 'nullable|string|max:2000',
                'itens' => 'required|array|min:1',
                'itens.*.id' => 'required|exists:itens,id',
                'itens.*.quantidade' => 'required|numeric|min:0.01|max:9999.99'
            ], [
                'nome.required' => 'O nome do coquetel é obrigatório.',
                'nome.unique' => 'Já existe um coquetel com este nome.',
                'itens.required' => 'É necessário adicionar pelo menos um ingrediente.',
                'itens.*.id.exists' => 'Um ou mais ingredientes selecionados não existem.',
                'itens.*.quantidade.required' => 'A quantidade é obrigatória para todos os ingredientes.',
                'itens.*.quantidade.min' => 'A quantidade deve ser maior que zero.'
            ]);

            DB::beginTransaction();

            $coquetel->update([
                'nome' => $validated['nome'],
                'descricao' => $validated['descricao'],
                'instrucoes_preparo' => $validated['instrucoes_preparo']
            ]);

            // Remover ingredientes existentes e adicionar os novos
            $coquetel->itens()->detach();
            
            foreach ($validated['itens'] as $item) {
                $coquetel->itens()->attach($item['id'], [
                    'quantidade' => $item['quantidade']
                ]);
            }

            DB::commit();

            // Carregar o coquetel atualizado com relacionamentos
            $coquetel->load([
                'itens:id,nome,unidade_medida,custo_por_unidade',
                'itens.categoria:id,nome'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Coquetel atualizado com sucesso!',
                'data' => $coquetel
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
                'message' => 'Erro ao atualizar coquetel.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Remove um coquetel
     * 
     * @param Coquetel $coquetel
     * @return JsonResponse
     */
    public function destroy(Coquetel $coquetel): JsonResponse
    {
        try {
            DB::beginTransaction();

            // Remover relacionamentos primeiro
            $coquetel->itens()->detach();
            
            // Remover o coquetel
            $coquetel->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Coquetel removido com sucesso!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao remover coquetel.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Retorna dados formatados para impressão de receita
     * 
     * @param Coquetel $coquetel
     * @return JsonResponse
     */
    public function printReceita(Coquetel $coquetel): JsonResponse
    {
        try {
            $coquetel->load([
                'itens' => function($query) {
                    $query->select('itens.id', 'itens.nome', 'itens.unidade_medida', 'itens.custo_por_unidade', 'itens.categoria_id')
                          ->with('categoria:id,nome')
                          ->withPivot('quantidade');
                }
            ]);
            
            $custoTotal = $coquetel->calcularCustoTotal();
            
            // Agrupar ingredientes por categoria para melhor apresentação
            $ingredientesPorCategoria = $coquetel->itens->groupBy('categoria.nome');

            return response()->json([
                'success' => true,
                'data' => [
                    'coquetel' => [
                        'id' => $coquetel->id,
                        'nome' => $coquetel->nome,
                        'descricao' => $coquetel->descricao,
                        'instrucoes_preparo' => $coquetel->instrucoes_preparo,
                        'created_at' => $coquetel->created_at
                    ],
                    'ingredientes_por_categoria' => $ingredientesPorCategoria,
                    'custo_total' => $custoTotal,
                    'data_impressao' => now()->format('d/m/Y H:i:s')
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao gerar dados para impressão.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}