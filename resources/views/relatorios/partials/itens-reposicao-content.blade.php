{{-- Cabeçalho do Relatório --}}
<div class="bg-white border-b border-gray-200 px-6 py-4 print:border-b-2 print:border-black">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 print:text-3xl">Lista de Compras - Itens para Reposição</h1>
            <p class="text-gray-600 mt-1">{{ $evento->nome }} • {{ $evento->data_formatada }} • {{ $evento->numero_pessoas ?? $evento->numero_participantes ?? 'N/A' }} participantes</p>
        </div>
        <div class="text-right print:hidden">
            <div class="text-sm text-gray-500">Gerado em</div>
            <div class="font-semibold">{{ now()->format('d/m/Y H:i') }}</div>
        </div>
    </div>
</div>

{{-- Resumo Geral --}}
<div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-6 print:bg-white print:border-b print:border-gray-300">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg p-4 shadow-sm print:shadow-none print:border print:border-gray-300">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg print:bg-gray-100">
                    <i class="fas fa-shopping-cart text-blue-600 print:text-gray-700"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Total de Itens</p>
                    <p class="text-2xl font-bold text-gray-900">{{ count($itensParaCompra) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg p-4 shadow-sm print:shadow-none print:border print:border-gray-300">
            <div class="flex items-center">
                <div class="p-2 bg-red-100 rounded-lg print:bg-gray-100">
                    <i class="fas fa-exclamation-triangle text-red-600 print:text-gray-700"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Itens Críticos</p>
                    <p class="text-2xl font-bold text-red-600 print:text-gray-900">{{ count($alertasCriticos) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg p-4 shadow-sm print:shadow-none print:border print:border-gray-300">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg print:bg-gray-100">
                    <i class="fas fa-clock text-yellow-600 print:text-gray-700"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Em Alerta</p>
                    <p class="text-2xl font-bold text-yellow-600 print:text-gray-900">
                        {{ collect($itensParaCompra)->where('criticidade', 'alto')->count() }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg p-4 shadow-sm print:shadow-none print:border print:border-gray-300">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg print:bg-gray-100">
                    <i class="fas fa-dollar-sign text-green-600 print:text-gray-700"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Custo Estimado</p>
                    <p class="text-2xl font-bold text-green-600 print:text-gray-900">R$ {{ number_format($custoTotalCompras, 2, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Lista de Itens por Prioridade --}}
<div class="px-6 py-6">
    @if(count($itensParaCompra) > 0)
        {{-- Itens Críticos --}}
        @php
            $itensCriticos = collect($itensParaCompra)->where('criticidade', 'critico');
        @endphp
        @if($itensCriticos->count() > 0)
            <div class="mb-8">
                <div class="flex items-center mb-4">
                    <div class="p-2 bg-red-100 rounded-lg mr-3 print:bg-gray-100">
                        <i class="fas fa-exclamation-triangle text-red-600 print:text-gray-700"></i>
                    </div>
                    <h2 class="text-xl font-bold text-red-600 print:text-gray-900">CRÍTICO - Compra Urgente</h2>
                    <span class="ml-2 bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded-full print:bg-gray-200 print:text-gray-800">
                        {{ $itensCriticos->count() }} itens
                    </span>
                </div>

                <div class="bg-red-50 border border-red-200 rounded-lg overflow-hidden print:bg-white print:border-gray-300">
                    <table class="min-w-full divide-y divide-red-200 print:divide-gray-300">
                        <thead class="bg-red-100 print:bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-red-800 uppercase tracking-wider print:text-gray-700">Item</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-red-800 uppercase tracking-wider print:text-gray-700">Descrição</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-red-800 uppercase tracking-wider print:text-gray-700">Necessário</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-red-800 uppercase tracking-wider print:text-gray-700">Disponível</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-red-800 uppercase tracking-wider print:text-gray-700">Comprar</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-red-800 uppercase tracking-wider print:text-gray-700">Custo</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-red-100 print:divide-gray-200">
                            @foreach($itensCriticos as $item)
                                <tr class="hover:bg-red-25 print:hover:bg-white">
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">{{ $item['item']->nome }}</div>
                                        <div class="text-sm text-gray-500">{{ $item['item']->categoria->nome ?? 'Sem categoria' }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-sm text-gray-900">{{ $item['item']->descricao ?? 'Sem descrição' }}</div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            Origem: {{ implode(', ', array_unique($item['origem'])) }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        <span class="text-sm font-medium text-gray-900">{{ number_format($item['quantidade_necessaria'], 2, ',', '.') }}</span>
                                        <div class="text-xs text-gray-500">{{ $item['item']->unidade_medida }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        <span class="text-sm font-medium text-red-600 print:text-gray-900">{{ number_format($item['quantidade_disponivel'], 2, ',', '.') }}</span>
                                        <div class="text-xs text-gray-500">{{ $item['item']->unidade_medida }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        <span class="text-sm font-bold text-red-700 print:text-gray-900">{{ number_format($item['quantidade_faltante'], 2, ',', '.') }}</span>
                                        <div class="text-xs text-gray-500">{{ $item['item']->unidade_medida }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium text-gray-900">
                                        R$ {{ number_format($item['custo_estimado'], 2, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- Itens de Alta Prioridade --}}
        @php
            $itensAlta = collect($itensParaCompra)->where('criticidade', 'alto');
        @endphp
        @if($itensAlta->count() > 0)
            <div class="mb-8">
                <div class="flex items-center mb-4">
                    <div class="p-2 bg-yellow-100 rounded-lg mr-3 print:bg-gray-100">
                        <i class="fas fa-exclamation text-yellow-600 print:text-gray-700"></i>
                    </div>
                    <h2 class="text-xl font-bold text-yellow-600 print:text-gray-900">ALTA PRIORIDADE</h2>
                    <span class="ml-2 bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full print:bg-gray-200 print:text-gray-800">
                        {{ $itensAlta->count() }} itens
                    </span>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg overflow-hidden print:bg-white print:border-gray-300">
                    <table class="min-w-full divide-y divide-yellow-200 print:divide-gray-300">
                        <thead class="bg-yellow-100 print:bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-yellow-800 uppercase tracking-wider print:text-gray-700">Item</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-yellow-800 uppercase tracking-wider print:text-gray-700">Descrição</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-yellow-800 uppercase tracking-wider print:text-gray-700">Necessário</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-yellow-800 uppercase tracking-wider print:text-gray-700">Disponível</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-yellow-800 uppercase tracking-wider print:text-gray-700">Comprar</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-yellow-800 uppercase tracking-wider print:text-gray-700">Custo</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-yellow-100 print:divide-gray-200">
                            @foreach($itensAlta as $item)
                                <tr class="hover:bg-yellow-25 print:hover:bg-white">
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">{{ $item['item']->nome }}</div>
                                        <div class="text-sm text-gray-500">{{ $item['item']->categoria->nome ?? 'Sem categoria' }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-sm text-gray-900">{{ $item['item']->descricao ?? 'Sem descrição' }}</div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            Origem: {{ implode(', ', array_unique($item['origem'])) }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        <span class="text-sm font-medium text-gray-900">{{ number_format($item['quantidade_necessaria'], 2, ',', '.') }}</span>
                                        <div class="text-xs text-gray-500">{{ $item['item']->unidade_medida }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        <span class="text-sm font-medium text-yellow-600 print:text-gray-900">{{ number_format($item['quantidade_disponivel'], 2, ',', '.') }}</span>
                                        <div class="text-xs text-gray-500">{{ $item['item']->unidade_medida }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        <span class="text-sm font-bold text-yellow-700 print:text-gray-900">{{ number_format($item['quantidade_faltante'], 2, ',', '.') }}</span>
                                        <div class="text-xs text-gray-500">{{ $item['item']->unidade_medida }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium text-gray-900">
                                        R$ {{ number_format($item['custo_estimado'], 2, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- Itens de Prioridade Normal --}}
        @php
            $itensNormais = collect($itensParaCompra)->whereIn('criticidade', ['medio', 'baixo']);
        @endphp
        @if($itensNormais->count() > 0)
            <div class="mb-8">
                <div class="flex items-center mb-4">
                    <div class="p-2 bg-blue-100 rounded-lg mr-3 print:bg-gray-100">
                        <i class="fas fa-info-circle text-blue-600 print:text-gray-700"></i>
                    </div>
                    <h2 class="text-xl font-bold text-blue-600 print:text-gray-900">PRIORIDADE NORMAL</h2>
                    <span class="ml-2 bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full print:bg-gray-200 print:text-gray-800">
                        {{ $itensNormais->count() }} itens
                    </span>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg overflow-hidden print:bg-white print:border-gray-300">
                    <table class="min-w-full divide-y divide-blue-200 print:divide-gray-300">
                        <thead class="bg-blue-100 print:bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-blue-800 uppercase tracking-wider print:text-gray-700">Item</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-blue-800 uppercase tracking-wider print:text-gray-700">Descrição</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-blue-800 uppercase tracking-wider print:text-gray-700">Necessário</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-blue-800 uppercase tracking-wider print:text-gray-700">Disponível</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-blue-800 uppercase tracking-wider print:text-gray-700">Comprar</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-blue-800 uppercase tracking-wider print:text-gray-700">Custo</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-blue-100 print:divide-gray-200">
                            @foreach($itensNormais as $item)
                                <tr class="hover:bg-blue-25 print:hover:bg-white">
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">{{ $item['item']->nome }}</div>
                                        <div class="text-sm text-gray-500">{{ $item['item']->categoria->nome ?? 'Sem categoria' }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-sm text-gray-900">{{ $item['item']->descricao ?? 'Sem descrição' }}</div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            Origem: {{ implode(', ', array_unique($item['origem'])) }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        <span class="text-sm font-medium text-gray-900">{{ number_format($item['quantidade_necessaria'], 2, ',', '.') }}</span>
                                        <div class="text-xs text-gray-500">{{ $item['item']->unidade_medida }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        <span class="text-sm font-medium text-blue-600 print:text-gray-900">{{ number_format($item['quantidade_disponivel'], 2, ',', '.') }}</span>
                                        <div class="text-xs text-gray-500">{{ $item['item']->unidade_medida }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        <span class="text-sm font-bold text-blue-700 print:text-gray-900">{{ number_format($item['quantidade_faltante'], 2, ',', '.') }}</span>
                                        <div class="text-xs text-gray-500">{{ $item['item']->unidade_medida }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium text-gray-900">
                                        R$ {{ number_format($item['custo_estimado'], 2, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- Total Geral --}}
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-6 rounded-lg print:bg-gray-100 print:text-gray-900 print:border print:border-gray-300">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-bold">Total Geral - Lista de Compras</h3>
                    <p class="text-blue-100 mt-1 print:text-gray-600">
                        {{ count($itensParaCompra) }} itens para reposição
                        @if(count($alertasCriticos) > 0)
                        | <span class="font-semibold text-red-200 print:text-red-600">{{ count($alertasCriticos) }} CRÍTICO(S)</span>
                        @endif
                    </p>
                </div>
                <div class="text-right">
                    <div class="text-3xl font-bold">
                        R$ {{ number_format($custoTotalCompras, 2, ',', '.') }}
                    </div>
                    <div class="text-sm text-blue-100 print:text-gray-600">Custo Estimado Total</div>
                </div>
            </div>
        </div>
    @else
        {{-- Mensagem quando não há itens para reposição --}}
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Estoque Adequado</h3>
            <p class="mt-1 text-sm text-gray-500">
                Todos os itens necessários para o evento estão disponíveis em estoque.
            </p>
        </div>
    @endif

    {{-- Rodapé --}}
    <div class="mt-8 pt-4 border-t border-gray-200 text-center text-sm text-gray-500 print:mt-6">
        <p>Lista de compras gerada em {{ now()->format('d/m/Y H:i') }} | Sistema de Gestão de Eventos</p>
    </div>
</div>

{{-- Estilos para impressão --}}
<style>
    @media print {
        body { font-size: 12px; }
        .print\:hidden { display: none !important; }
        .print\:bg-white { background-color: white !important; }
        .print\:bg-gray-100 { background-color: #f3f4f6 !important; }
        .print\:text-gray-900 { color: #111827 !important; }
        .print\:text-gray-700 { color: #374151 !important; }
        .print\:text-gray-600 { color: #4b5563 !important; }
        .print\:border { border: 1px solid #d1d5db !important; }
        .print\:border-gray-300 { border-color: #d1d5db !important; }
        .print\:border-b { border-bottom: 1px solid #d1d5db !important; }
        .print\:border-b-2 { border-bottom: 2px solid #000 !important; }
        .print\:border-black { border-color: #000 !important; }
        .print\:shadow-none { box-shadow: none !important; }
        .print\:divide-gray-200 > :not([hidden]) ~ :not([hidden]) { border-color: #e5e7eb !important; }
        .print\:divide-gray-300 > :not([hidden]) ~ :not([hidden]) { border-color: #d1d5db !important; }
        .print\:hover\:bg-white:hover { background-color: white !important; }
        .print\:text-red-600 { color: #dc2626 !important; }
        
        .page-break {
            page-break-before: always;
        }
        
        table {
            page-break-inside: avoid;
        }
        
        .border {
            border: 1px solid #e5e7eb !important;
        }
        
        .bg-red-50, .bg-yellow-50, .bg-blue-50 {
            background-color: #f9fafb !important;
        }
    }
</style>