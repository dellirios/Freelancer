<?php

namespace App\Http\Controllers;

use App\Models\Coquetel;
use App\Models\Item;
use App\Models\Category;
use App\Http\Requests\CoqueteiRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

/**
 * Controller para gerenciamento de coquetéis
 * 
 * Implementa CRUD completo com validações e otimizações
 * 
 * Propriedades mágicas utilizadas:
 * @property \Illuminate\Database\Eloquent\Relations\Pivot $pivot - Propriedade pivot dos relacionamentos many-to-many
 * @property int|float $quantidade - Quantidade na tabela pivot coquetel_item
 * @property float $subtotal - Subtotal calculado (quantidade * custo_por_unidade)
 * @property float $custo_por_unidade - Custo por unidade do item
 * @property float $custo_total - Custo total calculado do coquetel (accessor)
 */
class CoqueteiController extends Controller
{
    /**
     * Exibe listagem de coquetéis com eager loading
     * 
     * @return View
     */
    public function index(): View
    {
        try {
            $coqueteis = Coquetel::with([
                'itens:id,nome,unidade_medida,custo_por_unidade',
                'itens.categoria:id,nome'
            ])
                ->select('id', 'nome', 'descricao', 'created_at')
                ->orderBy('nome')
                ->paginate(12);

            return view('coqueteis.index', compact('coqueteis'));
        } catch (\Exception $e) {
            return view('coqueteis.index', [
                'coqueteis' => collect(),
                'error' => 'Erro ao carregar coquetéis: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Exibe formulário para criar novo coquetel
     * 
     * @return View|RedirectResponse
     */
    public function create(): View|RedirectResponse
    {
        try {
            $categorias = Category::with([
                'itens:id,categoria_id,nome,unidade_medida,custo_por_unidade'
            ])
                ->select('id', 'nome')
                ->orderBy('nome')
                ->get();

            return view('coqueteis.create', compact('categorias'));
        } catch (\Exception $e) {
            return redirect()->route('coqueteis.index')
                ->with('error', 'Erro ao carregar formulário: ' . $e->getMessage());
        }
    }

    /**
     * Armazena novo coquetel no banco de dados
     * 
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(CoqueteiRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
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

            return redirect()->route('coqueteis.show', $coquetel)
                ->with('success', 'Coquetel criado com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Erro ao criar coquetel. Tente novamente.');
        }
    }

    /**
     * Exibe detalhes de um coquetel específico
     * 
     * @param Coquetel $coquetel
     * @return View|RedirectResponse
     */
    public function show(Coquetel $coquetel): View|RedirectResponse
    {
        try {
            // Validação adicional para garantir que o coquetel existe
            if (!$coquetel->exists) {
                return redirect()->route('coqueteis.index')
                    ->with('error', 'Coquetel não encontrado.');
            }

            $coquetel->load([
                'itens' => function($query) {
                    $query->select('itens.id', 'itens.nome', 'itens.unidade_medida', 'itens.custo_por_unidade', 'itens.categoria_id')
                          ->with('categoria:id,nome')
                          ->withPivot('quantidade');
                }
            ]);
            $custoTotal = $coquetel->calcularCustoTotal();

            return view('coqueteis.show', compact('coquetel', 'custoTotal'));
        } catch (\Exception $e) {
            return redirect()->route('coqueteis.index')
                ->with('error', 'Erro ao carregar coquetel: ' . $e->getMessage());
        }
    }

    /**
     * Exibe formulário para editar coquetel
     * 
     * @param Coquetel $coquetel
     * @return View|RedirectResponse
     */
    public function edit(Coquetel $coquetel): View|RedirectResponse
    {
        try {
            // Validação adicional para garantir que o coquetel existe
            if (!$coquetel->exists) {
                return redirect()->route('coqueteis.index')
                    ->with('error', 'Coquetel não encontrado.');
            }

            $coquetel->load([
                'itens' => function($query) {
                    $query->select('id', 'nome', 'unidade_medida', 'custo_por_unidade')
                          ->withPivot('quantidade');
                }
            ]);
            
            $categorias = Category::with([
                'itens:id,categoria_id,nome,unidade_medida,custo_por_unidade'
            ])
                ->select('id', 'nome')
                ->orderBy('nome')
                ->get();

            // Preparar dados dos ingredientes para o JavaScript
            $ingredientsData = $coquetel->itens->map(function($item) {
                return [
                    'id' => (string) $item->id,
                    'nome' => (string) $item->nome,
                    'unidade' => (string) $item->unidade_medida,
                    'custo' => (float) $item->custo_por_unidade,
                    'quantidade' => (float) $item->pivot->quantidade,
                    'subtotal' => (float) ($item->pivot->quantidade * $item->custo_por_unidade)
                ];
            })->values()->toArray();

            return view('coqueteis.edit', compact('coquetel', 'categorias', 'ingredientsData'));
        } catch (\Exception $e) {
            return redirect()->route('coqueteis.index')
                ->with('error', 'Erro ao carregar formulário de edição: ' . $e->getMessage());
        }
    }

    /**
     * Atualiza coquetel no banco de dados
     * 
     * @param Request $request
     * @param Coquetel $coquetel
     * @return RedirectResponse
     */
    public function update(CoqueteiRequest $request, Coquetel $coquetel): RedirectResponse
    {
        $validated = $request->validated();

        try {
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

            return redirect()->route('coqueteis.show', $coquetel)
                ->with('success', 'Coquetel atualizado com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Erro ao atualizar coquetel. Tente novamente.');
        }
    }

    /**
     * Remove coquetel do banco de dados
     * 
     * @param Coquetel $coquetel
     * @return RedirectResponse
     */
    public function destroy(Coquetel $coquetel): RedirectResponse
    {
        try {
            DB::beginTransaction();

            // Remover relacionamentos primeiro
            $coquetel->itens()->detach();
            
            // Remover o coquetel
            $coquetel->delete();

            DB::commit();

            return redirect()->route('coqueteis.index')
                ->with('success', 'Coquetel removido com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao remover coquetel. Tente novamente.');
        }
    }

    /**
     * Exibe receita formatada para impressão
     * 
     * @param Coquetel $coquetel
     * @return View|RedirectResponse
     */
    public function printReceita(Coquetel $coquetel): View|RedirectResponse
    {
        try {
            // Validação adicional para garantir que o coquetel existe
            if (!$coquetel->exists) {
                return redirect()->route('coqueteis.index')
                    ->with('error', 'Coquetel não encontrado.');
            }

            // Carregar coquetel com todos os relacionamentos necessários
            $coquetel->load([
                'modoPreparo:id,nome,descricao',
                'itens' => function($query) {
                    $query->select('itens.id', 'itens.nome', 'itens.unidade_medida', 'itens.custo_por_unidade', 'itens.categoria_id')
                          ->with([
                              'categoria:id,nome',
                              'modosPreparoOpcoes' => function($subQuery) {
                                  $subQuery->select('modo_preparo_opcoes.id', 'modo_preparo_opcoes.opcao', 'modo_preparo_opcoes.descricao', 'modo_preparo_opcoes.modo_preparo_id')
                                           ->with('modoPreparo:id,nome,descricao');
                              }
                          ]);
                }
            ]);

            $custoTotal = $coquetel->calcularCustoTotal();

            return view('coqueteis.print-receita', compact('coquetel', 'custoTotal'));
        } catch (\Exception $e) {
            return redirect()->route('coqueteis.index')
                ->with('error', 'Erro ao carregar receita: ' . $e->getMessage());
        }
    }

    /**
     * Imprime múltiplas receitas selecionadas com quantidades personalizadas
     * 
     * @param Request $request
     * @return View|RedirectResponse
     */
    public function printMultiple(Request $request): View|RedirectResponse
    {
        try {
            // Validar os dados recebidos
            $validated = $request->validate([
                'coqueteis' => 'required|array|min:1',
                'coqueteis.*' => 'required|integer|exists:coqueteis,id',
                'quantities' => 'required|array',
                'quantities.*' => 'integer|min:1'
            ]);

            // Carregar coquetéis selecionados com todos os relacionamentos necessários
            $coqueteis = Coquetel::whereIn('id', $validated['coqueteis'])
                ->with([
                    'modoPreparo:id,nome,descricao',
                    'itens' => function($query) {
                        $query->select('itens.id', 'itens.nome', 'itens.unidade_medida', 'itens.custo_por_unidade', 'itens.categoria_id')
                              ->with([
                                  'categoria:id,nome',
                                  'modosPreparoOpcoes' => function($subQuery) {
                                      $subQuery->select('modo_preparo_opcoes.id', 'modo_preparo_opcoes.opcao', 'modo_preparo_opcoes.descricao', 'modo_preparo_opcoes.modo_preparo_id')
                                               ->with('modoPreparo:id,nome,descricao');
                                  }
                              ])
                              ->withPivot('quantidade');
                    }
                ])
                ->orderBy('nome')
                ->get();

            // Verificar se encontrou os coquetéis
            if ($coqueteis->isEmpty()) {
                return redirect()->route('coqueteis.index')
                    ->with('error', 'Nenhum coquetel encontrado para impressão.');
            }

            // Processar quantidades e calcular ingredientes multiplicados
            $coqueteisComQuantidades = $coqueteis->map(function ($coquetel) use ($validated) {
                $quantidade = $validated['quantities'][$coquetel->id] ?? 1;
                
                // Calcular custo total para a quantidade especificada
                $custoTotal = 0;
                
                // Multiplicar quantidades dos ingredientes
                $itensCalculados = $coquetel->itens->map(function ($item) use ($quantidade, &$custoTotal) {
                    $quantidadeOriginal = $item->pivot->quantidade;
                    $quantidadeCalculada = $quantidadeOriginal * $quantidade;
                    
                    // Calcular custo do item multiplicado
                    $custoItem = ($item->custo_por_unidade ?? 0) * $quantidadeCalculada;
                    $custoTotal += $custoItem;
                    
                    // Adicionar propriedades calculadas ao item
                    $item->quantidade_original = $quantidadeOriginal;
                    $item->quantidade_calculada = $quantidadeCalculada;
                    $item->custo_calculado = $custoItem;
                    
                    return $item;
                });
                
                // Adicionar propriedades ao coquetel
                $coquetel->quantidade_solicitada = $quantidade;
                $coquetel->itens_calculados = $itensCalculados;
                $coquetel->custo_total_calculado = $custoTotal;
                
                return $coquetel;
            });

            return view('coqueteis.print-multiple', [
                'coqueteis' => $coqueteisComQuantidades,
                'quantities' => $validated['quantities']
            ]);
            
        } catch (\Exception $e) {
            return redirect()->route('coqueteis.index')
                ->with('error', 'Erro ao carregar receitas para impressão: ' . $e->getMessage());
        }
    }
}
