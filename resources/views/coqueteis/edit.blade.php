<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Editar Coquetel: {{ $coquetel->nome }}
            </h2>
            <div class="flex space-x-4">
                <a href="{{ route('coqueteis.show', $coquetel) }}" 
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Visualizar
                </a>
                <a href="{{ route('coqueteis.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Voltar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Mensagens de Erro -->
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('coqueteis.update', $coquetel) }}" method="POST" 
                          x-data="coqueteilEditForm({{ json_encode($ingredientsData, JSON_HEX_APOS | JSON_HEX_QUOT) }})" 
                          @submit="validateForm">
                        @csrf
                        @method('PUT')

                        <!-- Informações Básicas -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informações Básicas</h3>
                            
                            <div class="grid grid-cols-1 gap-6">
                                <!-- Nome -->
                                <div>
                                    <x-input-label for="nome" :value="__('Nome do Coquetel')" />
                                    <x-text-input id="nome" 
                                                  name="nome" 
                                                  type="text" 
                                                  class="mt-1 block w-full" 
                                                  :value="old('nome', $coquetel->nome)" 
                                                  required 
                                                  autofocus 
                                                  placeholder="Ex: Caipirinha de Limão" />
                                    <x-input-error class="mt-2" :messages="$errors->get('nome')" />
                                </div>

                                <!-- Descrição -->
                                <div>
                                    <x-input-label for="descricao" :value="__('Descrição (Opcional)')" />
                                    <textarea id="descricao" 
                                              name="descricao" 
                                              rows="3" 
                                              class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" 
                                              placeholder="Descreva o coquetel, seu sabor, ocasião ideal, etc.">{{ old('descricao', $coquetel->descricao) }}</textarea>
                                    <x-input-error class="mt-2" :messages="$errors->get('descricao')" />
                                </div>

                                <!-- Instruções de Preparo -->
                                <div>
                                    <x-input-label for="instrucoes_preparo" :value="__('Instruções de Preparo (Opcional)')" />
                                    <textarea id="instrucoes_preparo" 
                                              name="instrucoes_preparo" 
                                              rows="4" 
                                              class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" 
                                              placeholder="Passo a passo para preparar o coquetel...">{{ old('instrucoes_preparo', $coquetel->instrucoes_preparo) }}</textarea>
                                    <x-input-error class="mt-2" :messages="$errors->get('instrucoes_preparo')" />
                                </div>
                            </div>
                        </div>

                        <!-- Ingredientes -->
                        <div class="mb-8">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold text-gray-800">Ingredientes</h3>
                                <button type="button" 
                                        @click="addIngredient()" 
                                        class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm transition duration-200">
                                    + Adicionar Ingrediente
                                </button>
                            </div>

                            <!-- Lista de Ingredientes -->
                            <div class="space-y-4">
                                <template x-for="(ingredient, index) in ingredients" :key="index">
                                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                                        <div class="flex justify-between items-start mb-3">
                                            <h4 class="font-medium text-gray-700" x-text="`Ingrediente ${index + 1}`"></h4>
                                            <button type="button" 
                                                    @click="removeIngredient(index)" 
                                                    class="text-red-600 hover:text-red-800 text-sm"
                                                    x-show="ingredients.length>1">
                                                Remover
                                            </button>
                                        </div>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                            <!-- Seleção do Item -->
                                            <div class="md:col-span-2">
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Item</label>
                                                <select :name="`itens[${index}][id]`" 
                                                        x-model="ingredient.id" 
                                                        @change="updateIngredientInfo(index)"
                                                        class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" 
                                                        required>
                                                    <option value="">Selecione um ingrediente...</option>
                                                    @foreach($categorias as $categoria)
                                                        <optgroup label="{{ $categoria->nome }}">
                                                            @foreach($categoria->itens as $item)
                                                                <option value="{{ $item->id }}" 
                                                                        data-nome="{{ $item->nome }}"
                                                                        data-unidade="{{ $item->unidade_medida }}"
                                                                        data-custo="{{ $item->custo_por_unidade }}">
                                                                    {{ $item->nome }} ({{ $item->unidade_medida }})
                                                                </option>
                                                            @endforeach
                                                        </optgroup>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Quantidade -->
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Quantidade</label>
                                                <div class="flex">
                                                    <input type="number" 
                                                           :name="`itens[${index}][quantidade]`" 
                                                           x-model="ingredient.quantidade" 
                                                           @input="calculateTotal()"
                                                           step="0.01" 
                                                           min="0.01" 
                                                           class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-l-md shadow-sm" 
                                                           placeholder="0.00" 
                                                           required>
                                                    <span class="inline-flex items-center px-3 rounded-r-md border border-l-0 border-gray-300 bg-gray-50 text-gray-500 text-sm" 
                                                          x-text="ingredient.unidade || 'un'"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Informações do Ingrediente -->
                                        <div class="mt-3 text-sm text-gray-600" x-show="ingredient.id">
                                            <div class="flex justify-between items-center">
                                                <span>Custo unitário: R$ <span x-text="ingredient.custo ? parseFloat(ingredient.custo).toFixed(2).replace('.', ',') : '0,00'"></span></span>
                                                <span class="font-medium">Subtotal: R$ <span x-text="ingredient.subtotal ? ingredient.subtotal.toFixed(2).replace('.', ',') : '0,00'"></span></span>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <!-- Custo Total -->
                            <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-semibold text-green-800">Custo Total Estimado:</span>
                                    <span class="text-2xl font-bold text-green-600" x-text="`R$ ${totalCost.toFixed(2).replace('.', ',')}`"></span>
                                </div>
                            </div>

                            <!-- Erros de Validação dos Ingredientes -->
                            @if($errors->has('itens'))
                                <div class="mt-2 text-sm text-red-600">
                                    {{ $errors->first('itens') }}
                                </div>
                            @endif
                        </div>

                        <!-- Botões de Ação -->
                        <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                            <a href="{{ route('coqueteis.show', $coquetel) }}" 
                               class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Cancelar
                            </a>
                            
                            <x-primary-button class="ml-4">
                                {{ __('Atualizar Coquetel') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js Script -->
    <script>
        function coqueteilEditForm(existingIngredients) {
            return {
                ingredients: existingIngredients.length > 0 ? existingIngredients : [{
                    id: '',
                    nome: '',
                    unidade: '',
                    custo: 0,
                    quantidade: '',
                    subtotal: 0
                }],
                totalCost: 0,

                init() {
                    this.calculateTotal();
                },

                addIngredient() {
                    this.ingredients.push({
                        id: '',
                        nome: '',
                        unidade: '',
                        custo: 0,
                        quantidade: '',
                        subtotal: 0
                    });
                },

                removeIngredient(index) {
                    if (this.ingredients.length > 1) {
                        this.ingredients.splice(index, 1);
                        this.calculateTotal();
                    }
                },

                updateIngredientInfo(index) {
                    const select = document.querySelector(`select[name="itens[${index}][id]"]`);
                    const option = select.selectedOptions[0];
                    
                    if (option && option.value) {
                        this.ingredients[index].nome = option.dataset.nome;
                        this.ingredients[index].unidade = option.dataset.unidade;
                        this.ingredients[index].custo = parseFloat(option.dataset.custo) || 0;
                    } else {
                        this.ingredients[index].nome = '';
                        this.ingredients[index].unidade = '';
                        this.ingredients[index].custo = 0;
                    }
                    
                    this.calculateTotal();
                },

                calculateTotal() {
                    this.totalCost = 0;
                    
                    this.ingredients.forEach(ingredient => {
                        const quantidade = parseFloat(ingredient.quantidade) || 0;
                        const custo = parseFloat(ingredient.custo) || 0;
                        ingredient.subtotal = quantidade * custo;
                        this.totalCost += ingredient.subtotal;
                    });
                },

                validateForm(event) {
                    let hasValidIngredients = false;
                    
                    for (let ingredient of this.ingredients) {
                        if (ingredient.id && ingredient.quantidade > 0) {
                            hasValidIngredients = true;
                            break;
                        }
                    }
                    
                    if (!hasValidIngredients) {
                        event.preventDefault();
                        alert('É necessário adicionar pelo menos um ingrediente com quantidade válida.');
                        return false;
                    }
                }
            };
        }
    </script>

</x-app-layout>