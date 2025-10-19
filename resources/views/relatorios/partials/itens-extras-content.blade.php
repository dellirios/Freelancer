{{-- Cabeçalho do Relatório --}}
<div class="bg-white border-b border-gray-200 px-6 py-4 mb-6">
    <div class="flex justify-between items-start">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Relatório de Itens Extras</h1>
            <div class="mt-2 text-sm text-gray-600">
                <div class="flex flex-wrap gap-4">
                    <span><i class="fas fa-calendar mr-1"></i>{{ \Carbon\Carbon::parse($evento->data_evento)->format('d/m/Y') }}</span>
                    <span><i class="fas fa-users mr-1"></i>{{ $evento->numero_pessoas ?? $evento->numero_participantes ?? 'N/A' }} participantes</span>
                    <span><i class="fas fa-map-marker-alt mr-1"></i>{{ $evento->local }}</span>
                </div>
            </div>
        </div>
        <div class="text-right">
            <div class="text-sm text-gray-500">Gerado em</div>
            <div class="text-sm font-medium">{{ now()->format('d/m/Y H:i') }}</div>
        </div>
    </div>
</div>

{{-- Resumo Geral --}}
<div class="bg-gray-50 p-6 rounded-lg mb-8 print:mb-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Resumo Geral</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="text-center bg-white p-4 rounded-lg shadow-sm">
            <div class="text-3xl font-bold text-blue-600 mb-1">{{ count($itensExtrasDetalhados) }}</div>
            <div class="text-sm text-gray-600">Itens Extras</div>
        </div>
        <div class="text-center bg-white p-4 rounded-lg shadow-sm">
            <div class="text-3xl font-bold text-green-600 mb-1">
                R$ {{ number_format($custoTotalItensExtras, 2, ',', '.') }}
            </div>
            <div class="text-sm text-gray-600">Custo Total</div>
        </div>
        <div class="text-center bg-white p-4 rounded-lg shadow-sm">
            <div class="text-3xl font-bold text-purple-600 mb-1">{{ count($itensPorCategoria) }}</div>
            <div class="text-sm text-gray-600">Categorias</div>
        </div>
    </div>
</div>

@if(count($itensExtrasDetalhados) > 0)
    {{-- Itens por Categoria --}}
    @foreach($itensPorCategoria as $categoria => $itens)
    <div class="mb-8 print:mb-6">
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 text-white p-4 rounded-t-lg">
            <h3 class="text-xl font-bold flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                {{ $categoria }}
            </h3>
            <p class="text-indigo-100 mt-1">{{ count($itens) }} item(ns) nesta categoria</p>
        </div>

        <div class="border border-gray-200 rounded-b-lg overflow-hidden bg-white">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Item
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Descrição
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Fornecedor
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Quantidade
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Custo Unit.
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Custo Total
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($itens as $itemData)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                      d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $itemData['item']->nome }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            Código: {{ $itemData['item']->id }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 max-w-xs">
                                    {{ $itemData['descricao_completa'] }}
                                </div>
                                @if($itemData['observacoes'])
                                <div class="text-xs text-gray-500 mt-1">
                                    <strong>Obs:</strong> {{ $itemData['observacoes'] }}
                                </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ $itemData['fornecedor'] }}</div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ number_format($itemData['quantidade_utilizada'], 2, ',', '.') }}
                                </div>
                                <div class="text-xs text-gray-500">{{ $itemData['unidade_medida'] }}</div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="text-sm text-gray-900">
                                    R$ {{ number_format($itemData['custo_unitario'], 2, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="text-sm font-medium text-gray-900">
                                    R$ {{ number_format($itemData['custo_total'], 2, ',', '.') }}
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="5" class="px-6 py-3 text-right text-sm font-medium text-gray-900">
                                Subtotal {{ $categoria }}:
                            </td>
                            <td class="px-6 py-3 text-right text-sm font-bold text-gray-900">
                                R$ {{ number_format($itens->sum('custo_total'), 2, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    @endforeach

    {{-- Total Geral --}}
    <div class="bg-gradient-to-r from-green-600 to-green-700 text-white p-6 rounded-lg mt-8">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="text-xl font-bold">Total Geral do Evento</h3>
                <p class="text-green-100 mt-1">Custo total de todos os itens extras</p>
            </div>
            <div class="text-right">
                <div class="text-3xl font-bold">
                    R$ {{ number_format($custoTotalItensExtras, 2, ',', '.') }}
                </div>
            </div>
        </div>
    </div>
@else
    {{-- Mensagem quando não há itens --}}
    <div class="text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m13-8l-4 4m0 0l-4-4m4 4V3"/>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Nenhum item extra encontrado</h3>
        <p class="mt-1 text-sm text-gray-500">Este evento não possui itens extras cadastrados.</p>
    </div>
@endif

{{-- Rodapé --}}
<div class="mt-12 pt-6 border-t border-gray-200 text-center text-sm text-gray-500">
    <p>Relatório gerado automaticamente pelo Sistema de Gestão de Eventos</p>
    <p class="mt-1">{{ now()->format('d/m/Y \à\s H:i') }}</p>
</div>

{{-- Estilos específicos para impressão --}}
<style>
    @media print {
        .no-print { display: none !important; }
        
        body { 
            print-color-adjust: exact; 
            -webkit-print-color-adjust: exact;
        }
        
        .page-break { 
            page-break-before: always; 
        }
        
        table { 
            page-break-inside: avoid; 
        }
        
        tr { 
            page-break-inside: avoid; 
        }
        
        .border, .border-gray-200 {
            border-color: #000 !important;
        }
    }
</style>