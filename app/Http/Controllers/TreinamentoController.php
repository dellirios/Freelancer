<?php

namespace App\Http\Controllers;

use App\Models\Treinamento;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Controller para gerenciamento de treinamentos
 * 
 * Responsável por operações CRUD de treinamentos, incluindo:
 * - Cadastro rápido via modal AJAX
 * - Validação de dados de entrada
 * - Tratamento de erros e transações
 * 
 * @package App\Http\Controllers
 * @author Sistema de Gestão
 */
class TreinamentoController extends Controller
{
    /**
     * Armazena um novo treinamento via AJAX
     * 
     * @param Request $request Dados do formulário
     * @return JsonResponse Resposta JSON com status da operação
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'nome' => 'required|string|max:255|unique:treinamentos,nome',
                'descricao' => 'nullable|string|max:1000',
                'categoria' => 'required|string|max:100',
                'carga_horaria' => 'required|integer|min:1|max:9999',
                'instrutor' => 'nullable|string|max:255',
                'obrigatorio' => 'nullable|boolean'
            ], [
                'nome.required' => 'O nome do treinamento é obrigatório.',
                'nome.unique' => 'Já existe um treinamento com este nome.',
                'nome.max' => 'O nome não pode ter mais de 255 caracteres.',
                'categoria.required' => 'A categoria é obrigatória.',
                'categoria.max' => 'A categoria não pode ter mais de 100 caracteres.',
                'carga_horaria.required' => 'A carga horária é obrigatória.',
                'carga_horaria.integer' => 'A carga horária deve ser um número inteiro.',
                'carga_horaria.min' => 'A carga horária deve ser de pelo menos 1 hora.',
                'carga_horaria.max' => 'A carga horária não pode exceder 9999 horas.',
                'instrutor.max' => 'O nome do instrutor não pode ter mais de 255 caracteres.',
                'descricao.max' => 'A descrição não pode ter mais de 1000 caracteres.'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dados inválidos.',
                    'errors' => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();

            $treinamento = Treinamento::create([
                'nome' => $request->nome,
                'descricao' => $request->descricao,
                'categoria' => $request->categoria,
                'carga_horaria' => $request->carga_horaria,
                'instrutor' => $request->instrutor,
                'obrigatorio' => (bool) $request->obrigatorio,
                'ativo' => true
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Treinamento cadastrado com sucesso!',
                'data' => [
                    'id' => $treinamento->id,
                    'nome' => $treinamento->nome,
                    'categoria' => $treinamento->categoria,
                    'carga_horaria' => $treinamento->carga_horaria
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