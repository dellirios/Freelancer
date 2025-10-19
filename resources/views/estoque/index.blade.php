<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gestão de Estoque') }}
            </h2>
            <div class="flex space-x-3">
                <x-primary-button 
                    onclick="openEntradaGeralModal()"
                    variant="success"
                    size="md">
                    Entrada de Estoque
                </x-primary-button>
                <x-primary-button 
                    onclick="openSaidaGeralModal()"
                    variant="danger"
                    size="md">
                    Saída de Estoque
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

            @if(session('error'))
                <x-alert type="error" :message="session('error')" class="mb-4" />
            @endif

            <!-- Alertas de Estoque Crítico -->
            @if(isset($alertasCriticos) && $alertasCriticos->count() > 0)
                <x-alert 
                    type="error" 
                    title="Alerta de Estoque Crítico"
                    :message="$alertasCriticos->count() . ' item(ns) com estoque crítico'"
                    class="mb-6" />
            @endif

            <!-- Alertas de Estoque Baixo -->
            @if(isset($alertasBaixos) && $alertasBaixos->count() > 0)
                <x-premium-card variant="warning" padding="default" shadow="soft" class="mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <x-icons name="alert-triangle" class="h-5 w-5 text-yellow-500" />
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800">
                                Atenção: {{ $alertasBaixos->count() }} item(ns) com estoque baixo
                            </h3>
                            <div class="mt-2 text-sm text-yellow-700">
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach($alertasBaixos as $alerta)
                                        <li>{{ $alerta->item->nome }} - Estoque: {{ $alerta->quantidade }} {{ $alerta->item->unidade_medida }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </x-premium-card>
            @endif

            <x-premium-card variant="default" padding="default" shadow="medium">
                @if($estoques->count() > 0)
                    <!-- Tabela de Estoque -->
                    <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Item
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Categoria
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Quantidade Atual
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Estoque Mínimo
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Última Movimentação
                                        </th>
                                        <th scope="col" class="relative px-6 py-3">
                                            <span class="sr-only">Ações</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($estoques as $estoque)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $estoque->item->nome }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $estoque->item->unidade_medida }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    {{ $estoque->item->categoria->nome ?? 'N/A' }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ number_format($estoque->quantidade, 2, ',', '.') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    {{ number_format($estoque->estoque_minimo, 2, ',', '.') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @php
                                                    $status = 'normal';
                                                    $statusClass = 'bg-green-100 text-green-800';
                                                    $statusText = 'Normal';
                                                    
                                                    if ($estoque->quantidade <= 0) {
                                                        $status = 'critico';
                                                        $statusClass = 'bg-red-100 text-red-800';
                                                        $statusText = 'Crítico';
                                                    } elseif ($estoque->quantidade <= $estoque->estoque_minimo) {
                                                        $status = 'baixo';
                                                        $statusClass = 'bg-yellow-100 text-yellow-800';
                                                        $statusText = 'Baixo';
                                                    }
                                                @endphp
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClass }}">
                                                    {{ $statusText }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $estoque->updated_at->format('d/m/Y H:i') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <x-premium-button 
                                                        href="{{ route('movimentacoes.item.show', $estoque->item_id) }}"
                                                        variant="primary"
                                                        size="sm"
                                                        icon="document-text">
                                                        Histórico
                                                    </x-premium-button>
                                                    <x-premium-button 
                                                        onclick="openEntradaEspecificaModal({{ $estoque->item_id }}, {{ json_encode($estoque->item->nome) }}, {{ number_format($estoque->quantidade, 2, '.', '') }}, {{ number_format($estoque->estoque_minimo, 2, '.', '') }})"
                                                        variant="success"
                                                        size="sm"
                                                        icon="plus">
                                                        Entrada
                                                    </x-premium-button>
                                                    <x-premium-button 
                                                        onclick="openSaidaModal({{ $estoque->item_id }}, {{ json_encode($estoque->item->nome) }}, {{ number_format($estoque->quantidade, 2, '.', '') }}, {{ number_format($estoque->estoque_minimo, 2, '.', '') }})"
                                                        variant="danger"
                                                        size="sm"
                                                        icon="minus">
                                                        Saída
                                                    </x-premium-button>
                                                    <x-premium-button 
                                                        onclick="openEstoqueMinimoModal({{ $estoque->item_id }}, {{ json_encode($estoque->item->nome) }}, {{ number_format($estoque->quantidade, 2, '.', '') }}, {{ number_format($estoque->estoque_minimo, 2, '.', '') }})"
                                                        variant="secondary"
                                                        size="sm"
                                                        icon="pencil">
                                                        Editar Min.
                                                    </x-premium-button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    <!-- Paginação -->
                    <div class="mt-6">
                        {{ $estoques->links() }}
                    </div>
                @else
                    <!-- Estado Vazio -->
                    <div class="text-center py-12">
                        <x-icons name="cube" class="mx-auto h-12 w-12 text-gray-400" />
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Nenhum item no estoque</h3>
                        <p class="mt-1 text-sm text-gray-500">Comece adicionando itens ao estoque.</p>
                        <div class="mt-6">
                            <x-premium-button 
                                href="{{ route('estoque.entrada') }}"
                                variant="success"
                                size="md"
                                icon="plus">
                                Adicionar ao Estoque
                            </x-premium-button>
                        </div>
                    </div>
                @endif
            </x-premium-card>
        </div>
    </div>
    <!-- Modais -->
    <!-- Modal Entrada Específica -->
    <div id="entradaEspecificaModal" class="fixed inset-0 bg-black bg-opacity-60 overflow-y-auto h-full w-full hidden z-50 backdrop-blur-sm">
        <div class="relative top-10 mx-auto p-0 border-0 w-full max-w-lg shadow-2xl rounded-xl bg-white transform transition-all duration-300">
            <!-- Header do Modal -->
            <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4 rounded-t-xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white">Entrada de Estoque</h3>
                    </div>
                    <button onclick="closeModal('entradaEspecificaModal')" class="text-white hover:text-gray-200 transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Corpo do Modal -->
            <div class="px-6 py-6">
                <form id="entradaEspecificaForm" method="POST" action="{{ route('estoque.processarEntrada') }}">
                    @csrf
                    <input type="hidden" id="entrada_item_id" name="item_id">
                    
                    <!-- Informações do Item -->
                    <div class="bg-gray-50 rounded-lg p-4 mb-6">
                        <h4 class="text-sm font-medium text-gray-700 mb-3">Informações do Item</h4>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Item</label>
                                <input type="text" id="entrada_item_nome" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white" readonly>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Estoque Mínimo</label>
                                <div class="flex space-x-2">
                                    <input type="number" id="entrada_estoque_minimo_display" class="flex-1 px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white" readonly>
                                    <button type="button" onclick="openEstoqueMinimoModal()" class="px-3 py-2 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors duration-200">
                                        Editar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Dados da Entrada -->
                    <div class="space-y-4">
                        <div>
                            <label for="entrada_quantidade" class="block text-sm font-medium text-gray-700 mb-2">Quantidade a Adicionar</label>
                            <input type="number" id="entrada_quantidade" name="quantidade" step="0.01" min="0.01" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200" 
                                   placeholder="Digite a quantidade" required>
                        </div>
                        
                        <div>
                            <label for="entrada_observacoes" class="block text-sm font-medium text-gray-700 mb-2">Observações</label>
                            <textarea id="entrada_observacoes" name="observacoes" rows="3" 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200" 
                                      placeholder="Adicione observações sobre esta entrada (opcional)"></textarea>
                        </div>
                    </div>
                    
                    <!-- Botões de Ação -->
                    <div class="flex justify-end space-x-3 mt-8 pt-4 border-t border-gray-200">
                        <button type="button" onclick="closeModal('entradaEspecificaModal')" 
                                class="px-6 py-3 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                            Cancelar
                        </button>
                        <button type="submit" 
                                class="px-6 py-3 text-sm font-medium text-white bg-gradient-to-r from-green-500 to-green-600 rounded-lg hover:from-green-600 hover:to-green-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                            <span class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                <span>Confirmar Entrada</span>
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Entrada Geral -->
    <div id="entradaGeralModal" class="fixed inset-0 bg-black bg-opacity-60 overflow-y-auto h-full w-full hidden z-50 backdrop-blur-sm">
        <div class="relative top-10 mx-auto p-0 border-0 w-full max-w-lg shadow-2xl rounded-xl bg-white transform transition-all duration-300">
            <!-- Header do Modal -->
            <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4 rounded-t-xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white">Entrada Geral de Estoque</h3>
                    </div>
                    <button onclick="closeModal('entradaGeralModal')" class="text-white hover:text-gray-200 transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <!-- Corpo do Modal -->
            <div class="p-6">
                <form id="entradaGeralForm" method="POST" action="{{ route('estoque.processarEntrada') }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="geral_item_id" class="block text-sm font-medium text-gray-700 mb-2">Selecionar Item</label>
                        <select id="geral_item_id" name="item_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
                            <option value="">Selecione um item...</option>
                            @foreach(App\Models\Item::all() as $item)
                                <option value="{{ $item->id }}">{{ $item->nome }} ({{ $item->unidade_medida }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="geral_quantidade" class="block text-sm font-medium text-gray-700 mb-2">Quantidade</label>
                        <input type="number" id="geral_quantidade" name="quantidade" step="0.01" min="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="geral_observacoes" class="block text-sm font-medium text-gray-700 mb-2">Observações</label>
                        <textarea id="geral_observacoes" name="observacoes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeModal('entradaGeralModal')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-md hover:bg-green-700">
                            Confirmar Entrada
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Saída -->
    <div id="saidaModal" class="fixed inset-0 bg-black bg-opacity-60 overflow-y-auto h-full w-full hidden z-50 backdrop-blur-sm">
        <div class="relative top-10 mx-auto p-0 border-0 w-full max-w-lg shadow-2xl rounded-xl bg-white transform transition-all duration-300">
            <!-- Header do Modal -->
            <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4 rounded-t-xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white">Saída de Estoque</h3>
                    </div>
                    <button onclick="closeModal('saidaModal')" class="text-white hover:text-gray-200 transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <!-- Corpo do Modal -->
            <div class="p-6">
                <form id="saidaForm" method="POST" action="{{ route('estoque.processarSaida') }}">
                    @csrf
                    <input type="hidden" id="saida_item_id" name="item_id">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Item</label>
                        <input type="text" id="saida_item_nome" class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100" readonly>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Estoque Atual</label>
                        <input type="text" id="saida_estoque_atual" class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100" readonly>
                    </div>
                    
                    <div class="mb-4">
                        <label for="saida_quantidade" class="block text-sm font-medium text-gray-700 mb-2">Quantidade</label>
                        <input type="number" id="saida_quantidade" name="quantidade" step="0.01" min="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="saida_observacoes" class="block text-sm font-medium text-gray-700 mb-2">Observações</label>
                        <textarea id="saida_observacoes" name="observacoes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500"></textarea>
                    </div>
                    
                    <div class="flex justify-end space-x-3 mt-8 pt-4 border-t border-gray-200">
                        <button type="button" onclick="closeModal('saidaModal')" 
                                class="px-6 py-3 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                            Cancelar
                        </button>
                        <button type="submit" 
                                class="px-6 py-3 text-sm font-medium text-white bg-gradient-to-r from-red-500 to-red-600 rounded-lg hover:from-red-600 hover:to-red-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                            <span class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                </svg>
                                <span>Confirmar Saída</span>
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Saída Geral -->
    <div id="saidaGeralModal" class="fixed inset-0 bg-black bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-10 mx-auto p-0 border-0 w-full max-w-md shadow-2xl rounded-xl bg-white">
            <!-- Header com gradiente -->
            <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4 rounded-t-xl">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-white flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                        </svg>
                        Saída Geral de Estoque
                    </h3>
                    <button onclick="closeModal('saidaGeralModal')" class="text-white hover:text-red-200 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Corpo do modal -->
            <div class="px-6 py-6">
                <form id="saidaGeralForm" method="POST" action="{{ route('estoque.processarSaida') }}">
                    @csrf
                    
                    <!-- Seção de Seleção -->
                    <div class="mb-6">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-700 mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                Selecionar Item
                            </h4>
                            <select id="geral_saida_item_id" name="item_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all" required onchange="updateEstoqueAtual(this.value)">
                                <option value="">Selecione um item...</option>
                                @foreach(App\Models\Item::with('estoque')->get() as $item)
                                    <option value="{{ $item->id }}" data-estoque="{{ $item->estoque->quantidade ?? 0 }}">{{ $item->nome }} ({{ $item->unidade_medida }}) - Estoque: {{ $item->estoque->quantidade ?? 0 }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <!-- Seção de Informações -->
                    <div class="mb-6">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-700 mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Estoque Atual
                            </h4>
                            <input type="text" id="geral_saida_estoque_atual" class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-600 font-medium" readonly>
                        </div>
                    </div>
                    
                    <!-- Seção de Quantidade -->
                    <div class="mb-6">
                        <label for="geral_saida_quantidade" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                            </svg>
                            Quantidade a Retirar
                        </label>
                        <input type="number" id="geral_saida_quantidade" name="quantidade" step="0.01" min="0.01" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all" required>
                    </div>
                    
                    <!-- Seção de Observações -->
                    <div class="mb-6">
                        <label for="geral_saida_observacoes" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Observações (Opcional)
                        </label>
                        <textarea id="geral_saida_observacoes" name="observacoes" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all resize-none" placeholder="Descreva o motivo da saída..."></textarea>
                    </div>
                    
                    <!-- Botões de ação -->
                    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                        <button type="button" onclick="closeModal('saidaGeralModal')" class="px-6 py-3 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Cancelar
                        </button>
                        <button type="submit" class="px-6 py-3 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors flex items-center shadow-lg">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Confirmar Saída
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de Edição de Estoque Mínimo -->
    <div id="estoqueMinimo" class="fixed inset-0 bg-black bg-opacity-60 overflow-y-auto h-full w-full hidden z-50 backdrop-blur-sm">
        <div class="relative top-10 mx-auto p-0 border-0 w-full max-w-lg shadow-2xl rounded-xl bg-white transform transition-all duration-300">
            <!-- Header do Modal -->
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4 rounded-t-xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white">Editar Estoque Mínimo</h3>
                    </div>
                    <button onclick="closeModal('estoqueMinimo')" class="text-white hover:text-gray-200 transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Corpo do modal -->
            <div class="px-6 py-6">
                <form id="estoqueMinimo-form" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <!-- Seção de Informações do Item -->
                    <div class="mb-6">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-700 mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                Item Selecionado
                            </h4>
                            <input type="text" id="estoque_minimo_item_nome" class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-600 font-medium" readonly>
                            <input type="hidden" id="estoque_minimo_item_id" name="item_id">
                        </div>
                    </div>
                    
                    <!-- Seção de Estoque Atual -->
                    <div class="mb-6">
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-700 mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                Estoque Atual
                            </h4>
                            <input type="text" id="estoque_minimo_quantidade_atual" class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-600 font-medium" readonly>
                        </div>
                    </div>
                    
                    <!-- Seção de Estoque Mínimo -->
                    <div class="mb-6">
                        <label for="estoque_minimo_valor" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                            </svg>
                            Novo Estoque Mínimo
                        </label>
                        <input type="number" id="estoque_minimo_valor" name="estoque_minimo" step="0.01" min="0" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" required>
                        <p class="text-xs text-gray-500 mt-2">Define o limite mínimo para alertas de estoque baixo</p>
                    </div>
                    
                    <!-- Botões de ação -->
                    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                        <button type="button" onclick="closeModal('estoqueMinimo')" class="px-6 py-3 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Cancelar
                        </button>
                        <button type="submit" class="px-6 py-3 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors flex items-center shadow-lg">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Atualizar Estoque Mínimo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        /**
         * Abre o modal de entrada específica para um item
         * @param {number} itemId - ID do item
         * @param {string} itemNome - Nome do item
         * @param {number} quantidadeAtual - Quantidade atual em estoque
         * @param {number} estoqueMinimo - Estoque mínimo do item
         */
        function openEntradaEspecificaModal(itemId, itemNome, quantidadeAtual, estoqueMinimo) {
            document.getElementById('entrada_item_id').value = itemId;
            document.getElementById('entrada_item_nome').value = itemNome;
            document.getElementById('entrada_estoque_minimo_display').value = estoqueMinimo;
            document.getElementById('entradaEspecificaModal').classList.remove('hidden');
            document.getElementById('entrada_quantidade').focus();
        }

        /**
         * Abre o modal de entrada geral
         */
        function openEntradaGeralModal() {
            document.getElementById('entradaGeralModal').classList.remove('hidden');
            document.getElementById('geral_item_id').focus();
        }

        /**
         * Abre o modal de saída específica para um item
         * @param {number} itemId - ID do item
         * @param {string} itemNome - Nome do item
         * @param {number} quantidadeAtual - Quantidade atual em estoque
         * @param {number} estoqueMinimo - Estoque mínimo do item
         */
        function openSaidaModal(itemId, itemNome, quantidadeAtual, estoqueMinimo) {
            document.getElementById('saida_item_id').value = itemId;
            document.getElementById('saida_item_nome').value = itemNome;
            document.getElementById('saida_estoque_atual').value = quantidadeAtual;
            document.getElementById('saida_quantidade').max = quantidadeAtual;
            document.getElementById('saidaModal').classList.remove('hidden');
            document.getElementById('saida_quantidade').focus();
        }

        /**
         * Abre o modal de saída geral
         */
        function openSaidaGeralModal() {
            document.getElementById('saidaGeralModal').classList.remove('hidden');
            document.getElementById('geral_saida_item_id').focus();
        }

        /**
         * Fecha um modal específico
         * @param {string} modalId - ID do modal a ser fechado
         */
        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
            // Limpar formulários
            const form = document.getElementById(modalId).querySelector('form');
            if (form) {
                form.reset();
            }
        }

        /**
         * Atualiza o campo de estoque atual no modal de saída geral
         * @param {string} itemId - ID do item selecionado
         */
        function updateEstoqueAtual(itemId) {
            const select = document.getElementById('geral_saida_item_id');
            const selectedOption = select.options[select.selectedIndex];
            const estoque = selectedOption.getAttribute('data-estoque') || '0';
            
            document.getElementById('geral_saida_estoque_atual').value = estoque;
            document.getElementById('geral_saida_quantidade').max = estoque;
        }

        /**
         * Abre o modal de edição de estoque mínimo
         * @param {number} itemId - ID do item (opcional)
         * @param {string} itemNome - Nome do item (opcional)
         * @param {number} quantidadeAtual - Quantidade atual em estoque (opcional)
         * @param {number} estoqueMinimo - Estoque mínimo atual (opcional)
         */
        function openEstoqueMinimoModal(itemId = null, itemNome = '', quantidadeAtual = 0, estoqueMinimo = 0) {
            if (itemId !== null) {
                document.getElementById('estoque_minimo_item_id').value = itemId;
                document.getElementById('estoque_minimo_item_nome').value = itemNome;
                document.getElementById('estoque_minimo_quantidade_atual').value = quantidadeAtual;
                document.getElementById('estoque_minimo_valor').value = estoqueMinimo;
                
                // Definir a action do formulário
                const form = document.getElementById('estoqueMinimo-form');
                form.action = `/estoque/${itemId}/estoque-minimo`;
            }
            
            document.getElementById('estoqueMinimo').classList.remove('hidden');
            document.getElementById('estoque_minimo_valor').focus();
        }

        // Fechar modais ao clicar fora deles
        window.onclick = function(event) {
            const modals = ['entradaEspecificaModal', 'entradaGeralModal', 'saidaModal', 'saidaGeralModal', 'estoqueMinimo'];
            modals.forEach(modalId => {
                const modal = document.getElementById(modalId);
                if (event.target === modal) {
                    closeModal(modalId);
                }
            });
        }

        // Fechar modais com a tecla ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modals = ['entradaEspecificaModal', 'entradaGeralModal', 'saidaModal', 'saidaGeralModal', 'estoqueMinimo'];
                modals.forEach(modalId => {
                    const modal = document.getElementById(modalId);
                    if (!modal.classList.contains('hidden')) {
                        closeModal(modalId);
                    }
                });
            }
        });

        // Validação de quantidade máxima para saídas
        document.getElementById('saida_quantidade').addEventListener('input', function() {
            const max = parseFloat(this.max);
            const value = parseFloat(this.value);
            const submitBtn = document.querySelector('#saidaForm button[type="submit"]');
            
            if (value > max) {
                this.setCustomValidity('A quantidade não pode ser maior que o estoque atual.');
                this.classList.add('border-red-500', 'bg-red-50');
                this.classList.remove('border-gray-300');
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                
                // Mostrar mensagem de erro
                let errorMsg = document.getElementById('saida_quantidade_error');
                if (!errorMsg) {
                    errorMsg = document.createElement('p');
                    errorMsg.id = 'saida_quantidade_error';
                    errorMsg.className = 'text-red-500 text-xs mt-1';
                    this.parentNode.appendChild(errorMsg);
                }
                errorMsg.textContent = `Máximo disponível: ${max}`;
            } else {
                this.setCustomValidity('');
                this.classList.remove('border-red-500', 'bg-red-50');
                this.classList.add('border-gray-300');
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                
                // Remover mensagem de erro
                const errorMsg = document.getElementById('saida_quantidade_error');
                if (errorMsg) {
                    errorMsg.remove();
                }
            }
        });

        document.getElementById('geral_saida_quantidade').addEventListener('input', function() {
            const max = parseFloat(this.max);
            const value = parseFloat(this.value);
            const submitBtn = document.querySelector('#saidaGeralForm button[type="submit"]');
            
            if (value > max) {
                this.setCustomValidity('A quantidade não pode ser maior que o estoque atual.');
                this.classList.add('border-red-500', 'bg-red-50');
                this.classList.remove('border-gray-300');
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                
                // Mostrar mensagem de erro
                let errorMsg = document.getElementById('geral_saida_quantidade_error');
                if (!errorMsg) {
                    errorMsg = document.createElement('p');
                    errorMsg.id = 'geral_saida_quantidade_error';
                    errorMsg.className = 'text-red-500 text-xs mt-1';
                    this.parentNode.appendChild(errorMsg);
                }
                errorMsg.textContent = `Máximo disponível: ${max}`;
            } else {
                this.setCustomValidity('');
                this.classList.remove('border-red-500', 'bg-red-50');
                this.classList.add('border-gray-300');
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                
                // Remover mensagem de erro
                const errorMsg = document.getElementById('geral_saida_quantidade_error');
                if (errorMsg) {
                    errorMsg.remove();
                }
            }
        });

        // Atualização automática da página após submissão dos formulários
        document.getElementById('entradaEspecificaForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal('entradaEspecificaModal');
                    // Notificação SweetAlert2 para entrada registrada
                    Swal.fire({
                        icon: 'success',
                        title: 'Entrada Registrada!',
                        text: 'A entrada foi processada com sucesso.',
                        timer: 2000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                    setTimeout(() => location.reload(), 1500);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro!',
                        text: data.message || 'Erro ao processar entrada',
                        timer: 3000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Erro!',
                    text: 'Erro ao processar entrada',
                    timer: 3000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            });
        });

        document.getElementById('entradaGeralForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal('entradaGeralModal');
                    // Notificação SweetAlert2 para entrada registrada
                    Swal.fire({
                        icon: 'success',
                        title: 'Entrada Registrada!',
                        text: 'A entrada foi processada com sucesso.',
                        timer: 2000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                    setTimeout(() => location.reload(), 1500);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro!',
                        text: data.message || 'Erro ao processar entrada',
                        timer: 3000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Erro!',
                    text: 'Erro ao processar entrada',
                    timer: 3000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            });
        });

        document.getElementById('saidaForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal('saidaModal');
                    // Notificação SweetAlert2 para saída registrada
                    Swal.fire({
                        icon: 'success',
                        title: 'Saída Registrada!',
                        text: 'A saída foi processada com sucesso.',
                        timer: 2000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                    setTimeout(() => location.reload(), 1500);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro!',
                        text: data.message || 'Erro ao processar saída',
                        timer: 3000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Erro!',
                    text: 'Erro ao processar saída',
                    timer: 3000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            });
        });

        document.getElementById('saidaGeralForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal('saidaGeralModal');
                    // Notificação SweetAlert2 para saída registrada
                    Swal.fire({
                        icon: 'success',
                        title: 'Saída Registrada!',
                        text: 'A saída foi processada com sucesso.',
                        timer: 2000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                    setTimeout(() => location.reload(), 1500);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro!',
                        text: data.message || 'Erro ao processar saída',
                        timer: 3000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Erro!',
                    text: 'Erro ao processar saída',
                    timer: 3000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            });
        });

        // Handler para o formulário de estoque mínimo
        document.getElementById('estoqueMinimo-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal('estoqueMinimo');
                    // Notificação SweetAlert2 para estoque mínimo atualizado
                    Swal.fire({
                        icon: 'success',
                        title: 'Estoque Mínimo Atualizado!',
                        text: 'O valor do estoque mínimo foi atualizado com sucesso.',
                        timer: 2000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                    setTimeout(() => location.reload(), 1500);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro!',
                        text: data.message || 'Erro ao atualizar estoque mínimo',
                        timer: 3000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Erro!',
                    text: 'Erro ao atualizar estoque mínimo',
                    timer: 3000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            });
        });
    </script>
</x-app-layout>