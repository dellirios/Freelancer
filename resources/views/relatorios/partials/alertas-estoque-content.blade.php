{{-- Cabeçalho do Relatório --}}
<div class="report-header">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Relatório de Alertas de Estoque</h2>
            <p class="text-gray-600 mt-1">{{ $evento->nome }} - {{ $evento->data_evento->format('d/m/Y') }}</p>
        </div>
        <div class="text-right">
            <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                @if($statusGeral === 'critico') bg-red-100 text-red-800
                @elseif($statusGeral === 'alerta') bg-yellow-100 text-yellow-800
                @else bg-green-100 text-green-800 @endif">
                <span class="w-2 h-2 rounded-full mr-2
                    @if($statusGeral === 'critico') bg-red-500
                    @elseif($statusGeral === 'alerta') bg-yellow-500
                    @else bg-green-500 @endif"></span>
                Status: {{ ucfirst($statusGeral) }}
            </div>
        </div>
    </div>
</div>

{{-- Resumo Geral --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-red-800">Itens Críticos</p>
                <p class="text-2xl font-bold text-red-900">{{ $contadores['criticos'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-yellow-800">Em Alerta</p>
                <p class="text-2xl font-bold text-yellow-900">{{ $contadores['alertas'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-green-800">Adequados</p>
                <p class="text-2xl font-bold text-green-900">{{ $contadores['adequados'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-blue-800">Total de Itens</p>
                <p class="text-2xl font-bold text-blue-900">{{ $contadores['total'] }}</p>
            </div>
        </div>
    </div>
</div>

{{-- Alertas Críticos em Destaque --}}
@if(count($alertasCriticos) > 0)
<div class="bg-red-50 border-l-4 border-red-400 p-4 mb-8">
    <div class="flex">
        <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
            </svg>
        </div>
        <div class="ml-3">
            <h3 class="text-sm font-medium text-red-800">Atenção: Itens Críticos Detectados</h3>
            <div class="mt-2 text-sm text-red-700">
                <p>Os seguintes itens estão com estoque crítico e precisam de ação imediata:</p>
                <ul class="list-disc list-inside mt-2 space-y-1">
                    @foreach($alertasCriticos as $alerta)
                    <li><strong>{{ $alerta['nome'] }}</strong> - {{ $alerta['acao_recomendada'] }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Lista Detalhada de Alertas --}}
<div class="space-y-6">
    @php
        $alertasPorNivel = collect($alertas)->groupBy('nivel_alerta');
        $niveis = ['critico' => 'Críticos', 'alerta' => 'Em Alerta', 'adequado' => 'Adequados'];
        $cores = [
            'critico' => ['bg' => 'bg-red-50', 'border' => 'border-red-200', 'text' => 'text-red-800', 'icon' => 'text-red-600'],
            'alerta' => ['bg' => 'bg-yellow-50', 'border' => 'border-yellow-200', 'text' => 'text-yellow-800', 'icon' => 'text-yellow-600'],
            'adequado' => ['bg' => 'bg-green-50', 'border' => 'border-green-200', 'text' => 'text-green-800', 'icon' => 'text-green-600']
        ];
    @endphp

    @foreach($niveis as $nivel => $titulo)
        @if($alertasPorNivel->has($nivel) && $alertasPorNivel[$nivel]->count() > 0)
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    @if($nivel === 'critico')
                        <svg class="h-5 w-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    @elseif($nivel === 'alerta')
                        <svg class="h-5 w-5 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    @else
                        <svg class="h-5 w-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    @endif
                    {{ $titulo }} ({{ $alertasPorNivel[$nivel]->count() }})
                </h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categoria</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estoque Atual</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Necessário</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ação Recomendada</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($alertasPorNivel[$nivel] as $alerta)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $alerta['nome'] }}</div>
                                    @if($alerta['descricao'])
                                    <div class="text-sm text-gray-500">{{ \Illuminate\Support\Str::limit($alerta['descricao'], 50) }}</div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $alerta['categoria'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ number_format($alerta['estoque_atual'], 0, ',', '.') }} {{ $alerta['unidade_medida'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ number_format($alerta['quantidade_necessaria'], 0, ',', '.') }} {{ $alerta['unidade_medida'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $cores[$nivel]['bg'] }} {{ $cores[$nivel]['text'] }}">
                                    @if($alerta['disponivel'])
                                        Disponível
                                    @else
                                        Indisponível
                                    @endif
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $alerta['acao_recomendada'] }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    @endforeach
</div>

{{-- Mensagem se não houver itens --}}
@if(count($alertas) === 0)
<div class="text-center py-12">
    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
    </svg>
    <h3 class="mt-2 text-sm font-medium text-gray-900">Nenhum item encontrado</h3>
    <p class="mt-1 text-sm text-gray-500">Este evento não possui itens cadastrados para análise de estoque.</p>
</div>
@endif

{{-- Rodapé do Relatório --}}
<div class="mt-8 pt-6 border-t border-gray-200 text-center text-sm text-gray-500">
    <p>Relatório gerado em {{ now()->format('d/m/Y H:i') }}</p>
    <p class="mt-1">Sistema de Gestão de Eventos</p>
</div>

{{-- Estilos específicos para impressão --}}
<style>
@media print {
    .no-print { display: none !important; }
    .report-header { page-break-inside: avoid; }
    .bg-red-50, .bg-yellow-50, .bg-green-50, .bg-blue-50 { 
        background-color: #f9f9f9 !important; 
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .border-red-200, .border-yellow-200, .border-green-200, .border-blue-200 { 
        border-color: #ccc !important; 
    }
    table { page-break-inside: auto; }
    tr { page-break-inside: avoid; page-break-after: auto; }
    thead { display: table-header-group; }
    tfoot { display: table-footer-group; }
}
</style>