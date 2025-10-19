@php use Illuminate\Support\Str; @endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Histórico de Movimentações') }}
                </h2>
                <p class="text-sm text-gray-600 mt-1">
                    {{ $item->nome }} ({{ $item->categoria->nome ?? 'Sem categoria' }})
                </p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('estoque.entrada', ['item_id' => $item->id]) }}" 
                   class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Nova Entrada
                </a>
                <a href="{{ route('estoque.saida', ['item_id' => $item->id]) }}" 
                   class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Nova Saída
                </a>
                <a href="{{ route('estoque.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Voltar ao Estoque
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Resumo do Estoque Atual -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Situação Atual do Estoque</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-sm text-blue-600 font-medium">Quantidade Atual</div>
                            <div class="text-2xl font-bold text-blue-900">
                                {{ number_format($estoque->quantidade ?? 0, 2, ',', '.') }}
                            </div>
                            <div class="text-sm text-blue-600">{{ $item->unidade_medida }}</div>
                        </div>
                        
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="text-sm text-yellow-600 font-medium">Estoque Mínimo</div>
                            <div class="text-2xl font-bold text-yellow-900">
                                {{ number_format($estoque->estoque_minimo ?? 0, 2, ',', '.') }}
                            </div>
                            <div class="text-sm text-yellow-600">{{ $item->unidade_medida }}</div>
                        </div>

                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-sm text-green-600 font-medium">Total de Entradas</div>
                            <div class="text-2xl font-bold text-green-900">
                                {{ number_format($totalEntradas, 2, ',', '.') }}
                            </div>
                            <div class="text-sm text-green-600">{{ $item->unidade_medida }}</div>
                        </div>

                        <div class="bg-red-50 p-4 rounded-lg">
                            <div class="text-sm text-red-600 font-medium">Total de Saídas</div>
                            <div class="text-2xl font-bold text-red-900">
                                {{ number_format($totalSaidas, 2, ',', '.') }}
                            </div>
                            <div class="text-sm text-red-600">{{ $item->unidade_medida }}</div>
                        </div>
                    </div>

                    <!-- Status do Estoque -->
                    <div class="mt-4">
                        @php
                            $quantidadeAtual = $estoque->quantidade ?? 0;
                            $estoqueMinimo = $estoque->estoque_minimo ?? 0;
                            
                            if ($quantidadeAtual <= 0) {
                                $statusClass = 'bg-red-100 text-red-800 border-red-200';
                                $statusText = 'Estoque Esgotado';
                                $statusIcon = 'text-red-500';
                            } elseif ($quantidadeAtual <= $estoqueMinimo) {
                                $statusClass = 'bg-yellow-100 text-yellow-800 border-yellow-200';
                                $statusText = 'Estoque Baixo';
                                $statusIcon = 'text-yellow-500';
                            } else {
                                $statusClass = 'bg-green-100 text-green-800 border-green-200';
                                $statusText = 'Estoque Normal';
                                $statusIcon = 'text-green-500';
                            }
                        @endphp
                        
                        <div class="inline-flex items-center px-3 py-1 rounded-full border {{ $statusClass }}">
                            <svg class="w-4 h-4 mr-2 {{ $statusIcon }}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $statusText }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtros -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('movimentacoes.show', $item->id) }}" class="flex flex-wrap gap-4 items-end">
                        <div>
                            <label for="tipo" class="block text-sm font-medium text-gray-700">Tipo</label>
                            <select name="tipo" id="tipo" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Todos</option>
                                <option value="entrada" {{ request('tipo') == 'entrada' ? 'selected' : '' }}>Entradas</option>
                                <option value="saida" {{ request('tipo') == 'saida' ? 'selected' : '' }}>Saídas</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="data_inicio" class="block text-sm font-medium text-gray-700">Data Início</label>
                            <input type="date" name="data_inicio" id="data_inicio" value="{{ request('data_inicio') }}" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        
                        <div>
                            <label for="data_fim" class="block text-sm font-medium text-gray-700">Data Fim</label>
                            <input type="date" name="data_fim" id="data_fim" value="{{ request('data_fim') }}" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        
                        <div>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                Filtrar
                            </button>
                            <a href="{{ route('movimentacoes.show', $item->id) }}" 
                               class="ml-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition duration-200">
                                Limpar
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Histórico de Movimentações -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($movimentacoes->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Data/Hora
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Tipo
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Quantidade
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Motivo/Fornecedor
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Evento
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Observações
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Saldo Após
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($movimentacoes as $movimentacao)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $movimentacao->created_at ? $movimentacao->created_at->format('d/m/Y H:i') : 'Data não disponível' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($movimentacao->tipo == 'entrada')
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Entrada
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Saída
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <span class="{{ $movimentacao->tipo == 'entrada' ? 'text-green-600' : 'text-red-600' }}">
                                                    {{ $movimentacao->tipo == 'entrada' ? '+' : '-' }}{{ number_format($movimentacao->quantidade, 2, ',', '.') }} {{ $item->unidade_medida }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-900">
                                                @if($movimentacao->tipo == 'entrada')
                                                    {{ $movimentacao->fornecedor ?? 'Não informado' }}
                                                @else
                                                    {{ ucfirst($movimentacao->motivo ?? 'Não informado') }}
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-900">
                                                @if($movimentacao->evento)
                                                    <a href="{{ route('eventos.show', $movimentacao->evento) }}" 
                                                       class="text-blue-600 hover:text-blue-900">
                                                        {{ $movimentacao->evento->nome }}
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-500">
                                                {{ $movimentacao->observacoes ? Str::limit($movimentacao->observacoes, 50) : '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ number_format($movimentacao->quantidade, 2, ',', '.') }} {{ $item->unidade_medida }}
                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Paginação -->
                        <div class="mt-6">
                            {{ $movimentacoes->appends(request()->query())->links() }}
                        </div>
                    @else
                        <!-- Estado Vazio -->
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Nenhuma movimentação encontrada</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                @if(request()->hasAny(['tipo', 'data_inicio', 'data_fim']))
                                    Tente ajustar os filtros para ver mais resultados.
                                @else
                                    Este item ainda não possui movimentações registradas.
                                @endif
                            </p>
                            <div class="mt-6 flex justify-center space-x-3">
                                <a href="{{ route('estoque.entrada', ['item_id' => $item->id]) }}" 
                                   class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                                    Primeira Entrada
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>