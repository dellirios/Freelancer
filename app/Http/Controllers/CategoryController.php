<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

/**
 * Controller para gerenciamento de categorias de insumos
 * 
 * Implementa CRUD completo com validações e verificações de integridade
 */
class CategoryController extends Controller
{
    /**
     * Exibe listagem de categorias com contagem de itens
     * 
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        try {
            $query = Category::withCount('itens')
                ->select('id', 'nome', 'descricao', 'created_at');

            // Aplicar filtro de busca se fornecido
            if ($request->filled('search')) {
                $search = $request->get('search');
                $query->where('nome', 'like', '%' . $search . '%');
            }

            $categorias = $query->orderBy('nome')->paginate(15);

            return view('categorias.index', compact('categorias'));
        } catch (\Exception $e) {
            return view('categorias.index', [
                'categorias' => collect(),
                'error' => 'Erro ao carregar categorias: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Exibe formulário para criar nova categoria
     * 
     * @return View
     */
    public function create(): View
    {
        return view('categorias.create');
    }

    /**
     * Armazena nova categoria no banco de dados
     * 
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255|unique:categorias,nome',
            'descricao' => 'nullable|string|max:500'
        ], [
            'nome.required' => 'O nome da categoria é obrigatório.',
            'nome.unique' => 'Já existe uma categoria com este nome.',
            'nome.max' => 'O nome não pode ter mais de 255 caracteres.',
            'descricao.max' => 'A descrição não pode ter mais de 500 caracteres.'
        ]);

        try {
            $categoria = Category::create([
                'nome' => $validated['nome'],
                'descricao' => $validated['descricao'] ?? null
            ]);

            return redirect()->route('categorias.show', $categoria)
                ->with('success', 'Categoria criada com sucesso!');

        } catch (\Exception $e) {
            return redirect()->back()->withInput()
                ->with('error', 'Erro ao criar categoria. Tente novamente.');
        }
    }

    /**
     * Exibe detalhes de uma categoria específica
     * 
     * @param Category $categoria
     * @return View|RedirectResponse
     */
    public function show(Category $categoria): View|RedirectResponse
    {
        try {
            if (!$categoria->exists) {
                return redirect()->route('categorias.index')
                ->with('error', 'Categoria não encontrada.');
            }

            $categoria->load([
                'itens:id,nome,unidade_medida,custo_por_unidade,categoria_id,created_at'
            ]);

            return view('categorias.show', compact('categoria'));
        } catch (\Exception $e) {
            return redirect()->route('categorias.index')
                ->with('error', 'Erro ao carregar categoria: ' . $e->getMessage());
        }
    }

    /**
     * Exibe formulário para editar categoria
     * 
     * @param Category $categoria
     * @return View|RedirectResponse
     */
    public function edit(Category $categoria): View|RedirectResponse
    {
        try {
            if (!$categoria->exists) {
                return redirect()->route('categorias.index')
                    ->with('error', 'Categoria não encontrada.');
            }

            return view('categorias.edit', compact('categoria'));
        } catch (\Exception $e) {
            return redirect()->route('categorias.index')
                ->with('error', 'Erro ao carregar formulário de edição: ' . $e->getMessage());
        }
    }

    /**
     * Atualiza categoria no banco de dados
     * 
     * @param Request $request
     * @param Category $categoria
     * @return RedirectResponse
     */
    public function update(Request $request, Category $categoria): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255', Rule::unique('categorias', 'nome')->ignore($categoria->id)],
            'descricao' => 'nullable|string|max:500'
        ], [
            'nome.required' => 'O nome da categoria é obrigatório.',
            'nome.unique' => 'Já existe uma categoria com este nome.',
            'nome.max' => 'O nome não pode ter mais de 255 caracteres.',
            'descricao.max' => 'A descrição não pode ter mais de 500 caracteres.'
        ]);

        try {
            $categoria->update([
                'nome' => $validated['nome'],
                'descricao' => $validated['descricao'] ?? null
            ]);

            return redirect()->route('categorias.show', $categoria)
                ->with('success', 'Categoria atualizada com sucesso!');

        } catch (\Exception $e) {
            return redirect()->back()->withInput()
                ->with('error', 'Erro ao atualizar categoria. Tente novamente.');
        }
    }

    /**
     * Remove categoria do banco de dados
     * 
     * @param Category $categoria
     * @return RedirectResponse
     */
    public function destroy(Category $categoria): RedirectResponse
    {
        try {
            // Verificar se a categoria possui itens associados
            if ($categoria->itens()->count() > 0) {
                return redirect()->back()->with('error', 'Não é possível excluir esta categoria pois ela possui itens associados.');
            }

            $categoria->delete();

            return redirect()->route('categorias.index')
                ->with('success', 'Categoria excluída com sucesso!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao excluir categoria. Tente novamente.');
        }
    }

    /**
     * Retorna lista de categorias para uso em APIs ou AJAX
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function api(): \Illuminate\Http\JsonResponse
    {
        try {
            $categorias = Category::select('id', 'nome')
                ->orderBy('nome')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $categorias
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar categorias.'
            ], 500);
        }
    }
}