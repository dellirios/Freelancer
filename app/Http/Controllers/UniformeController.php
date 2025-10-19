<?php

namespace App\Http\Controllers;

use App\Models\Uniforme;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Controller para gerenciamento de uniformes
 * 
 * Responsável por operações CRUD de uniformes, incluindo:
 * - Cadastro rápido via modal AJAX
 * - Validação de dados de entrada
 * - Tratamento de erros e transações
 * 
 * @package App\Http\Controllers
 * @author Sistema de Gestão
 */
class UniformeController extends Controller
{
    /**
     * Armazena um novo uniforme via AJAX
     * 
     * @param Request $request Dados do formulário
     * @return JsonResponse Resposta JSON com status da operação
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'nome' => 'required|string|max:255|unique:uniformes,nome',
                'descricao' => 'nullable|string|max:1000',
                'categoria' => 'required|string|max:100',
                'preco_unitario' => 'nullable|numeric|min:0|max:999999.99',
                'tamanhos_disponiveis' => 'nullable|string|max:500'
            ], [
                'nome.required' => 'O nome do uniforme é obrigatório.',
                'nome.unique' => 'Já existe um uniforme com este nome.',
                'nome.max' => 'O nome não pode ter mais de 255 caracteres.',
                'categoria.required' => 'A categoria é obrigatória.',
                'categoria.max' => 'A categoria não pode ter mais de 100 caracteres.',
                'preco_unitario.numeric' => 'O preço deve ser um valor numérico.',
                'preco_unitario.min' => 'O preço não pode ser negativo.',
                'preco_unitario.max' => 'O preço não pode exceder R$ 999.999,99.',
                'descricao.max' => 'A descrição não pode ter mais de 1000 caracteres.',
                'tamanhos_disponiveis.max' => 'Os tamanhos não podem ter mais de 500 caracteres.'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dados inválidos.',
                    'errors' => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();

            $uniforme = Uniforme::create([
                'nome' => $request->nome,
                'descricao' => $request->descricao,
                'categoria' => $request->categoria,
                'preco_unitario' => $request->preco_unitario,
                'tamanhos_disponiveis' => $request->tamanhos_disponiveis ?? 'P,M,G,GG',
                'ativo' => true
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Uniforme cadastrado com sucesso!',
                'data' => [
                    'id' => $uniforme->id,
                    'nome' => $uniforme->nome,
                    'categoria' => $uniforme->categoria
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor. Tente novamente.'
            ], 500);
        }
    }
}