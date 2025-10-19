<?php

namespace App\Http\Controllers;

use App\Models\ListaCompra;
use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

/**
 * Controller para gerenciar listas de compras automáticas
 * Geradas quando eventos são criados e precisam de ingredientes
 */
class ListaCompraController extends Controller
{
    /**
     * Exibe todas as listas de compras com filtros
     * 
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $query = ListaCompra::with(['evento', 'item'])
            ->orderBy('created_at', 'desc');
        
        // Filtro por status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filtro por evento
        if ($request->filled('evento_id')) {
            $query->where('evento_id', $request->evento_id);
        }
        
        $listaCompras = $query->paginate(15);
        $eventos = Evento::select('id', 'nome')->orderBy('nome')->get();
        
        return view('lista-compras.index', compact('listaCompras', 'eventos'));
    }

    /**
     * Exibe lista de compras de um evento específico
     * 
     * @param Evento $evento
     * @return View
     */
    public function show(Evento $evento): View
    {
        $evento->load([
            'listaCompras.item',
            'coqueteis'
        ]);
        
        $custoTotalCompras = $evento->listaCompras->sum('custo_total_compra');
        
        return view('lista-compras.show', compact('evento', 'custoTotalCompras'));
    }

    /**
     * Marca item da lista como comprado
     * 
     * @param ListaCompra $listaCompra
     * @param Request $request
     * @return RedirectResponse
     */
    public function marcarComprado(ListaCompra $listaCompra, Request $request): RedirectResponse
    {
        $request->validate([
            'data_compra' => 'required|date',
            'observacoes' => 'nullable|string|max:500'
        ]);
        
        try {
            DB::beginTransaction();
            
            $listaCompra->update([
                'status' => 'comprado',
                'data_compra' => $request->data_compra,
                'observacoes' => $request->observacoes
            ]);
            
            // Criar movimentação de entrada no estoque
            \App\Models\MovimentacaoEstoque::create([
                'item_id' => $listaCompra->item_id,
                'tipo' => 'entrada',
                'quantidade' => $listaCompra->quantidade_necessaria,
                'data_movimentacao' => $request->data_compra,
                'referencia_evento_id' => $listaCompra->evento_id,
                'observacoes' => "Compra para evento: {$listaCompra->evento->nome}"
            ]);
            
            DB::commit();
            
            return back()->with('success', 'Item marcado como comprado e estoque atualizado!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao marcar item como comprado: ' . $e->getMessage());
        }
    }
    
    /**
     * Cancela item da lista de compras
     * 
     * @param ListaCompra $listaCompra
     * @return RedirectResponse
     */
    public function cancelar(ListaCompra $listaCompra): RedirectResponse
    {
        try {
            $listaCompra->update(['status' => 'cancelado']);
            
            return back()->with('success', 'Item cancelado da lista de compras!');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao cancelar item: ' . $e->getMessage());
        }
    }
    
    /**
     * Gera relatório de compras para impressão
     * 
     * @param Evento $evento
     * @return View
     */
    public function relatorioCompras(Evento $evento): View
    {
        $evento->load([
            'listaCompras.item' => function($query) {
                $query->orderBy('nome');
            }
        ]);
        
        $custoTotalCompras = $evento->listaCompras->sum('custo_total_compra');
        $itensAgrupados = $evento->listaCompras->groupBy('item.categoria_id');
        
        return view('lista-compras.relatorio', compact('evento', 'custoTotalCompras', 'itensAgrupados'));
    }
}
