{{-- Conteúdo do relatório de coquetéis detalhado --}}
<div class="report-content" id="report-content">
    {{-- Cabeçalho do Relatório --}}
    <div class="report-header mb-6 text-center">
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Relatório de Coquetéis Detalhado</h2>
        <div class="text-gray-600">
            <p class="text-lg font-semibold">{{ $evento->nome }}</p>
            <p>Data: {{ \Carbon\Carbon::parse($evento->data_evento)->format('d/m/Y') }} às {{ \Carbon\Carbon::parse($evento->hora_inicio)->format('H:i') }}</p>
            <p>Participantes: {{ $evento->numero_participantes }}</p>
        </div>
    </div>

    {{-- Resumo Geral --}}
    <div class="summary-section mb-8">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Resumo Geral</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                <div class="text-2xl font-bold text-blue-600">{{ count($coqueteisDetalhados) }}</div>
                <div class="text-sm text-blue-800">Coquetéis Diferentes</div>
            </div>
            <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                <div class="text-2xl font-bold text-green-600">
                    R$ {{ number_format(array_sum(array_column($coqueteisDetalhados, 'custo_total')), 2, ',', '.') }}
                </div>
                <div class="text-sm text-green-800">Custo Total</div>
            </div>
            <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                <div class="text-2xl font-bold text-purple-600">
                    {{ collect($coqueteisDetalhados)->pluck('ingredientes')->flatten(1)->pluck('nome')->unique()->count() }}
                </div>
                <div class="text-sm text-purple-800">Ingredientes Únicos</div>
            </div>
        </div>
    </div>

    {{-- Lista Detalhada de Coquetéis --}}
    <div class="cocktails-section">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Detalhamento por Coquetel</h3>
        
        @foreach($coqueteisDetalhados as $index => $coquetelData)
            <div class="cocktail-card mb-8 bg-white border border-gray-200 rounded-lg shadow-sm">
                {{-- Cabeçalho do Coquetel --}}
                <div class="cocktail-header bg-gray-50 px-6 py-4 border-b border-gray-200">
                    <div class="flex flex-wrap justify-between items-start">
                        <div class="flex-1 min-w-0">
                            <h4 class="text-lg font-semibold text-gray-800 mb-1">
                                {{ $coquetelData['coquetel']->nome }}
                            </h4>
                            @if($coquetelData['coquetel']->descricao)
                                <p class="text-sm text-gray-600 mb-2">{{ $coquetelData['coquetel']->descricao }}</p>
                            @endif
                            <div class="flex flex-wrap gap-4 text-sm text-gray-600">
                                <span><strong>Rendimento:</strong> {{ $coquetelData['rendimento'] }} porção(ões)</span>
                                <span><strong>Tempo de Preparo:</strong> {{ $coquetelData['tempo_preparo'] }}</span>
                            </div>
                        </div>
                        <div class="text-right mt-2 md:mt-0">
                            <div class="text-lg font-bold text-green-600">
                                R$ {{ number_format($coquetelData['custo_total'], 2, ',', '.') }}
                            </div>
                            <div class="text-xs text-gray-500">Custo Total</div>
                        </div>
                    </div>
                </div>

                {{-- Ingredientes --}}
                <div class="ingredients-section px-6 py-4">
                    <h5 class="font-semibold text-gray-800 mb-3">Ingredientes</h5>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-2 font-medium text-gray-700">Ingrediente</th>
                                    <th class="text-left py-2 font-medium text-gray-700">Categoria</th>
                                    <th class="text-right py-2 font-medium text-gray-700">Qtd. Unitária</th>
                                    <th class="text-right py-2 font-medium text-gray-700">Qtd. Total</th>
                                    <th class="text-right py-2 font-medium text-gray-700">Custo Unit.</th>
                                    <th class="text-right py-2 font-medium text-gray-700">Custo Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($coquetelData['ingredientes'] as $ingrediente)
                                    <tr class="border-b border-gray-100">
                                        <td class="py-2 text-gray-800">{{ $ingrediente['nome'] }}</td>
                                        <td class="py-2 text-gray-600">{{ $ingrediente['categoria'] }}</td>
                                        <td class="py-2 text-right text-gray-800">
                                            {{ $ingrediente['quantidade_unitaria'] }} {{ $ingrediente['unidade_medida'] }}
                                        </td>
                                        <td class="py-2 text-right text-gray-800">
                                            {{ $ingrediente['quantidade_total'] }} {{ $ingrediente['unidade_medida'] }}
                                        </td>
                                        <td class="py-2 text-right text-gray-600">
                                            R$ {{ number_format($ingrediente['custo_unitario'], 2, ',', '.') }}
                                        </td>
                                        <td class="py-2 text-right font-medium text-gray-800">
                                            R$ {{ number_format($ingrediente['custo_total'], 2, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Modo de Preparo --}}
                @if($coquetelData['modo_preparo'] && $coquetelData['modo_preparo'] !== 'Não especificado')
                    <div class="preparation-section px-6 py-4 border-t border-gray-200 bg-gray-50">
                        <h5 class="font-semibold text-gray-800 mb-2">Modo de Preparo</h5>
                        <p class="text-sm text-gray-700 leading-relaxed">{{ $coquetelData['modo_preparo'] }}</p>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    {{-- Rodapé do Relatório --}}
    <div class="report-footer mt-8 pt-4 border-t border-gray-200 text-center text-sm text-gray-500">
        <p>Relatório gerado em {{ now()->format('d/m/Y H:i') }}</p>
        <p>Sistema de Gestão de Eventos</p>
    </div>
</div>

{{-- Estilos específicos para impressão --}}
<style>
    @media print {
        .cocktail-card {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        
        .cocktail-header {
            page-break-after: avoid;
            break-after: avoid;
        }
        
        .ingredients-section {
            page-break-before: avoid;
            break-before: avoid;
        }
        
        table {
            page-break-inside: auto;
        }
        
        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
        
        .report-header {
            page-break-after: avoid;
        }
        
        .summary-section {
            page-break-after: avoid;
        }
    }
</style>