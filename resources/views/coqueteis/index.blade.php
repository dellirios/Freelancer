<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Coquetéis') }}
            </h2>
            <div class="flex space-x-3">
                <button onclick="openPrintModal()" 
                        class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    Imprimir receitas
                </button>
                <a href="{{ route('coqueteis.create') }}" 
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Novo Coquetel
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Mensagens de Sucesso/Erro -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($coqueteis->count() > 0)
                        <!-- Grid de Coquetéis Redesenhado -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8">
                            @foreach($coqueteis as $coquetel)
                                <div class="group bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden">
                                    <!-- Header do Card -->
                                    <div class="bg-gradient-to-r from-blue-50 to-purple-50 px-6 py-4 border-b border-gray-100">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <h3 class="text-xl font-bold text-gray-900 mb-1 group-hover:text-blue-600 transition-colors">
                                                    {{ $coquetel->nome }}
                                                </h3>
                                                @if($coquetel->descricao)
                                                    <p class="text-gray-600 text-sm leading-relaxed">
                                                        {{ \Illuminate\Support\Str::limit($coquetel->descricao, 100) }}
                                                    </p>
                                                @endif
                                            </div>
                                            <div class="ml-4 text-right">
                                                <div class="bg-white rounded-lg px-3 py-2 shadow-sm border">
                                                    <p class="text-xs text-gray-500 mb-1">Custo Total</p>
                                                    <p class="text-lg font-bold text-emerald-600">
                                                        R$ {{ number_format($coquetel->calcularCustoTotal(), 2, ',', '.') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Conteúdo Principal -->
                                    <div class="p-6 space-y-6">
                                        <!-- Seção de Ingredientes -->
                                        <div>
                                            <div class="flex items-center mb-3">
                                                <div class="w-2 h-2 bg-blue-500 rounded-full mr-2"></div>
                                                <h4 class="text-sm font-semibold text-gray-800 uppercase tracking-wide">Ingredientes</h4>
                                                <span class="ml-2 bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                                    {{ $coquetel->itens->count() }} {{ $coquetel->itens->count() === 1 ? 'item' : 'itens' }}
                                                </span>
                                            </div>
                                            <div class="space-y-2">
                                                @foreach($coquetel->itens as $item)
                                                    <div class="flex justify-between items-center py-2 px-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                                        <div class="flex-1">
                                                            <p class="text-sm font-medium text-gray-900">{{ $item->nome }}</p>
                                                            @if($item->categoria)
                                                                <p class="text-xs text-gray-500 italic">{{ $item->categoria->nome }}</p>
                                                            @endif
                                                        </div>
                                                        <div class="text-right">
                                                            <p class="text-sm font-semibold text-gray-700">
                                                                {{ number_format($item->pivot->quantidade, 1, ',', '.') }} {{ $item->unidade_medida }}
                                                            </p>
                                                            <p class="text-xs text-gray-500">
                                                                R$ {{ number_format($item->pivot->quantidade * $item->custo_por_unidade, 2, ',', '.') }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Instruções de Preparo -->
                                        @if($coquetel->instrucoes_preparo)
                                            <div>
                                                <div class="flex items-center mb-3">
                                                    <div class="w-2 h-2 bg-purple-500 rounded-full mr-2"></div>
                                                    <h4 class="text-sm font-semibold text-gray-800 uppercase tracking-wide">Instruções de Preparo</h4>
                                                </div>
                                                <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                                                    <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                                                        {{ \Illuminate\Support\Str::limit($coquetel->instrucoes_preparo, 200) }}
                                                    </p>
                                                    @if(strlen($coquetel->instrucoes_preparo) > 200)
                                                        <p class="text-xs text-purple-600 mt-2 font-medium">Ver instruções completas →</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        <!-- Modo de Preparo Principal -->
                                        @if($coquetel->modoPreparo)
                                            <div>
                                                <div class="flex items-center mb-3">
                                                    <div class="w-2 h-2 bg-amber-500 rounded-full mr-2"></div>
                                                    <h4 class="text-sm font-semibold text-gray-800 uppercase tracking-wide">Modo de Preparo</h4>
                                                </div>
                                                <div class="bg-amber-50 border border-amber-200 rounded-lg p-3">
                                                    <p class="text-sm font-medium text-amber-800">{{ $coquetel->modoPreparo->nome }}</p>
                                                    @if($coquetel->modoPreparo->descricao)
                                                        <p class="text-xs text-amber-700 mt-1">{{ $coquetel->modoPreparo->descricao }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        <!-- Preparo dos Insumos -->
                                        @php
                                            $hasPreparationMethods = $coquetel->itens->some(function($item) {
                                                return $item->modosPreparoOpcoes && $item->modosPreparoOpcoes->count() > 0;
                                            });
                                        @endphp
                                        @if($hasPreparationMethods)
                                            <div>
                                                <div class="flex items-center mb-3">
                                                    <div class="w-2 h-2 bg-emerald-500 rounded-full mr-2"></div>
                                                    <h4 class="text-sm font-semibold text-gray-800 uppercase tracking-wide">Preparo dos Insumos</h4>
                                                </div>
                                                <div class="space-y-2">
                                                    @foreach($coquetel->itens as $item)
                                                        @if($item->modosPreparoOpcoes && $item->modosPreparoOpcoes->count() > 0)
                                                            <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-3">
                                                                <p class="text-sm font-medium text-emerald-800 mb-1">{{ $item->nome }}</p>
                                                                @foreach($item->modosPreparoOpcoes->take(2) as $opcao)
                                                                    <p class="text-xs text-emerald-700">
                                                                        <span class="font-medium">{{ $opcao->modoPreparo->nome ?? 'Preparo' }}:</span> 
                                                                        {{ \Illuminate\Support\Str::limit($opcao->opcao, 60) }}
                                                                    </p>
                                                                @endforeach
                                                                @if($item->modosPreparoOpcoes->count() > 2)
                                                                    <p class="text-xs text-emerald-600 mt-1">+{{ $item->modosPreparoOpcoes->count() - 2 }} mais opções</p>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Footer com Ações -->
                                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-100">
                                        <div class="flex justify-between items-center">
                                            <div class="text-xs text-gray-500">
                                                Criado em {{ $coquetel->created_at->format('d/m/Y') }}
                                            </div>
                                            <div class="flex space-x-1">
                                                <a href="{{ route('coqueteis.show', $coquetel) }}" 
                                                   class="inline-flex items-center px-2 py-1 bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-700 text-xs font-medium rounded transition-colors">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                    </svg>
                                                    Ver
                                                </a>
                                                <a href="{{ route('coqueteis.edit', $coquetel) }}" 
                                                   class="inline-flex items-center px-2 py-1 bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-700 text-xs font-medium rounded transition-colors">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                    Editar
                                                </a>
                                                <form action="{{ route('coqueteis.destroy', $coquetel) }}" 
                                                      method="POST" 
                                                      class="inline"
                                                      onsubmit="return confirm('Tem certeza que deseja excluir este coquetel?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="inline-flex items-center px-2 py-1 bg-gray-100 hover:bg-red-50 text-gray-500 hover:text-red-600 text-xs font-medium rounded transition-colors">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7.5 7L4.5 3h15l-3 4v2c0 4.97-4.03 9-9 9s-9-4.03-9-9V7z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18v3M9 21h6"/>
                                                        </svg>
                                                        Excluir
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Paginação -->
                        <div class="mt-6">
                            {{ $coqueteis->links() }}
                        </div>
                    @else
                        <!-- Estado Vazio -->
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Nenhum coquetel cadastrado</h3>
                            <p class="mt-1 text-sm text-gray-500">Comece criando seu primeiro coquetel.</p>
                            <div class="mt-6">
                                <a href="{{ route('coqueteis.create') }}" 
                                   class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Criar Coquetel
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<!-- Modal de Impressão -->
<div id="printModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <!-- Cabeçalho do Modal -->
            <div class="flex justify-between items-center pb-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">Selecionar Receitas para Impressão</h3>
                <button onclick="closePrintModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Controles de Seleção -->
            <div class="py-4 border-b">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Selecionar:</span>
                    <div class="flex space-x-2">
                        <button onclick="selectAll()" class="text-sm text-blue-600 hover:text-blue-800">Todos</button>
                        <span class="text-gray-300">|</span>
                        <button onclick="selectNone()" class="text-sm text-blue-600 hover:text-blue-800">Nenhum</button>
                    </div>
                </div>
            </div>

            <!-- Lista de Coquetéis -->
            <div class="py-4 max-h-96 overflow-y-auto">
                <div class="space-y-3">
                    @foreach($coqueteis as $coquetel)
                        <div class="flex items-center justify-between p-3 border rounded-lg hover:bg-gray-50 coquetel-item" data-coquetel-id="{{ $coquetel->id }}">
                            <div class="flex items-center">
                                <input type="checkbox" 
                                       id="coquetel_{{ $coquetel->id }}" 
                                       name="coqueteis[]" 
                                       value="{{ $coquetel->id }}"
                                       class="coquetel-checkbox h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="coquetel_{{ $coquetel->id }}" class="ml-3 text-sm font-medium text-gray-900 cursor-pointer">
                                    {{ $coquetel->nome }}
                                </label>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="quantity-input-container" style="display: none;">
                                    <label class="text-sm text-gray-600 mr-2">Qtd:</label>
                                    <input type="number" 
                                           name="quantities[{{ $coquetel->id }}]" 
                                           min="1" 
                                           value="1" 
                                           class="w-16 px-2 py-1 text-sm border border-gray-300 rounded focus:ring-blue-500 focus:border-blue-500 quantity-input"
                                           data-coquetel-id="{{ $coquetel->id }}">
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $coquetel->itens->count() }} ingredientes
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Rodapé do Modal -->
            <div class="flex justify-between items-center pt-4 border-t">
                <span id="selectedCount" class="text-sm text-gray-600">0 receitas selecionadas</span>
                <div class="flex space-x-3">
                    <button onclick="closePrintModal()" 
                            class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 text-sm font-medium rounded-lg transition-colors">
                        Cancelar
                    </button>
                    <button onclick="printSelected()" 
                            id="printButton"
                            class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors disabled:bg-gray-300 disabled:cursor-not-allowed"
                            disabled>
                        <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Imprimir Selecionadas
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
/**
 * Abre o modal de impressão de receitas
 */
function openPrintModal() {
    document.getElementById('printModal').classList.remove('hidden');
    updateSelectedCount();
}

/**
 * Fecha o modal de impressão de receitas
 */
function closePrintModal() {
    document.getElementById('printModal').classList.add('hidden');
}

/**
 * Seleciona todos os coquetéis para impressão
 */
function selectAll() {
    const checkboxes = document.querySelectorAll('.coquetel-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = true;
    });
    updateSelectedCount();
}

/**
 * Desmarca todos os coquetéis
 */
function selectNone() {
    const checkboxes = document.querySelectorAll('.coquetel-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
    updateSelectedCount();
}

/**
 * Atualiza o contador de receitas selecionadas e habilita/desabilita o botão de impressão
 */
function updateSelectedCount() {
    const checkboxes = document.querySelectorAll('.coquetel-checkbox:checked');
    const count = checkboxes.length;
    const countElement = document.getElementById('selectedCount');
    const printButton = document.getElementById('printButton');
    
    countElement.textContent = `${count} receita${count !== 1 ? 's' : ''} selecionada${count !== 1 ? 's' : ''}`;
    printButton.disabled = count === 0;
}

/**
 * Mostrar/ocultar campos de quantidade
 */
function toggleQuantityInput(checkbox) {
    const coquetелId = checkbox.value;
    const container = checkbox.closest('.coquetel-item');
    const quantityContainer = container.querySelector('.quantity-input-container');
    
    if (checkbox.checked) {
        quantityContainer.style.display = 'flex';
        quantityContainer.style.alignItems = 'center';
    } else {
        quantityContainer.style.display = 'none';
        // Reset quantity to 1 when unchecked
        const quantityInput = quantityContainer.querySelector('.quantity-input');
        quantityInput.value = 1;
    }
}

/**
 * Imprime as receitas selecionadas
 */
function printSelected() {
    const checkboxes = document.querySelectorAll('.coquetel-checkbox:checked');
    const selectedIds = Array.from(checkboxes).map(cb => cb.value);
    
    if (selectedIds.length === 0) {
        alert('Selecione pelo menos uma receita para imprimir.');
        return;
    }
    
    // Validar quantidades
    let hasInvalidQuantity = false;
    const quantities = {};
    
    selectedIds.forEach(id => {
        const quantityInput = document.querySelector(`input[data-coquetel-id="${id}"].quantity-input`);
        const quantity = parseInt(quantityInput.value);
        
        if (isNaN(quantity) || quantity < 1) {
            hasInvalidQuantity = true;
            return;
        }
        
        quantities[id] = quantity;
    });
    
    if (hasInvalidQuantity) {
        alert('Por favor, informe quantidades válidas (números maiores que 0) para todos os coquetéis selecionados.');
        return;
    }
    
    // Criar formulário para enviar os IDs selecionados
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("coqueteis.print-multiple") }}';
    form.target = '_blank';
    
    // Adicionar token CSRF
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    form.appendChild(csrfToken);
    
    // Adicionar IDs selecionados
    selectedIds.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'coqueteis[]';
        input.value = id;
        form.appendChild(input);
    });
    
    // Adicionar quantidades
    Object.keys(quantities).forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = `quantities[${id}]`;
        input.value = quantities[id];
        form.appendChild(input);
    });
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
    
    closePrintModal();
}

// Adicionar event listeners para os checkboxes
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.coquetel-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectedCount();
            toggleQuantityInput(this);
        });
    });
});

// Fechar modal ao clicar fora dele
document.getElementById('printModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closePrintModal();
    }
});
</script>