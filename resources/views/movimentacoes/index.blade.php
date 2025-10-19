@php use Illuminate\Support\Str; @endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Movimentações de Estoque') }}
            </h2>
            <div class="flex space-x-3">
                <x-primary-button 
                    onclick="window.location.href='{{ route('estoque.entrada') }}'"
                    variant="success"
                    size="md">
                    Nova Entrada
                </x-primary-button>
                <x-primary-button 
                    onclick="window.location.href='{{ route('estoque.saida') }}'"
                    variant="danger"
                    size="md">
                    Nova Saída
                </x-primary-button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Mensagens de Sucesso/Erro -->
            @if(session('success'))
                <x-alert type="success" :message="session('success')" class="mb-4" />
            @endif

            @if(session('error') || isset($error))
                <x-alert type="error" :message="session('error') ?? $error" class="mb-4" />
            @endif

            <!-- Estatísticas -->
            @if(isset($estatisticas) && !empty($estatisticas))
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    @if(isset($estatisticas['total_movimentacoes']))
                        <x-premium-card variant="primary" padding="default" shadow="soft">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-blue-600">{{ $estatisticas['total_movimentacoes'] }}</div>
                                <div class="text-sm text-gray-600">Total de Movimentações</div>
                            </div>
                        </x-premium-card>
                    @endif

                    @if(isset($estatisticas['entradas_hoje']))
                        <x-premium-card variant="success" padding="default" shadow="soft">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-green-600">{{ $estatisticas['entradas_hoje'] }}</div>
                                <div class="text-sm text-gray-600">Entradas Hoje</div>
                            </div>
                        </x-premium-card>
                    @endif

                    @if(isset($estatisticas['saidas_hoje']))
                        <x-premium-card variant="danger" padding="default" shadow="soft">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-red-600">{{ $estatisticas['saidas_hoje'] }}</div>
                                <div class="text-sm text-gray-600">Saídas Hoje</div>
                            </div>
                        </x-premium-card>
                    @endif

                    @if(isset($estatisticas['valor_total']))
                        <x-premium-card variant="warning" padding="default" shadow="soft">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-yellow-600">R$ {{ number_format($estatisticas['valor_total'], 2, ',', '.') }}</div>
                                <div class="text-sm text-gray-600">Valor Total</div>
                            </div>
                        </x-premium-card>
                    @endif
                </div>
            @endif

            <!-- Filtros -->
            <x-premium-card variant="default" padding="default" shadow="soft" class="mb-6">
                <form method="GET" action="{{ route('movimentacoes.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <x-input-label for="item_id" value="Item" />
                        <select id="item_id" name="item_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">Todos os itens</option>
                            @if(isset($itens))
                                @foreach($itens as $item)
                                    <option value="{{ $item->id }}" {{ request('item_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nome }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div>
                        <x-input-label for="evento_id" value="Evento" />
                        <select id="evento_id" name="evento_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">Todos os eventos</option>
                            @if(isset($eventos))
                                @foreach($eventos as $evento)
                                    <option value="{{ $evento->id }}" {{ request('evento_id') == $evento->id ? 'selected' : '' }}>
                                        {{ $evento->nome }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div>
                        <x-input-label for="tipo" value="Tipo" />
                        <select id="tipo" name="tipo" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">Todos os tipos</option>
                            <option value="entrada" {{ request('tipo') == 'entrada' ? 'selected' : '' }}>Entrada</option>
                            <option value="saida" {{ request('tipo') == 'saida' ? 'selected' : '' }}>Saída</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <x-primary-button type="submit" variant="primary" size="md" class="w-full">
                            Filtrar
                        </x-primary-button>
                    </div>
                </form>
            </x-premium-card>

            <!-- Lista de Movimentações -->
            <x-premium-card variant="default" padding="none" shadow="soft">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Data/Hora
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Item
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tipo
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Quantidade
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Evento
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Observações
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Ações
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @if(isset($movimentacoes) && $movimentacoes->count() > 0)
                                @foreach($movimentacoes as $movimentacao)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $movimentacao->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $movimentacao->item->nome ?? 'Item não encontrado' }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $movimentacao->item->categoria->nome ?? '' }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($movimentacao->tipo == 'entrada')
                                                <x-badge variant="success">Entrada</x-badge>
                                            @else
                                                <x-badge variant="danger">Saída</x-badge>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $movimentacao->quantidade }} {{ $movimentacao->item->unidade_medida ?? '' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $movimentacao->evento->nome ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-900">
                                            {{ \Illuminate\Support\Str::limit($movimentacao->observacoes ?? '-', 50) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="{{ route('movimentacoes.show', $movimentacao->id) }}" 
                                               class="text-blue-600 hover:text-blue-900">
                                                Ver detalhes
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                        Nenhuma movimentação encontrada.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- Paginação -->
                @if(isset($movimentacoes) && method_exists($movimentacoes, 'links'))
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $movimentacoes->links() }}
                    </div>
                @endif
            </x-premium-card>
        </div>
    </div>
</x-app-layout>