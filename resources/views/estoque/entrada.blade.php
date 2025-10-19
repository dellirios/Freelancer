<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Entrada de Estoque') }}
            </h2>
            <a href="{{ route('estoque.index') }}" 
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                Voltar ao Estoque
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Mensagens de Erro -->
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                    <strong>Ops! Algo deu errado.</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('estoque.processarEntrada') }}" method="POST" x-data="entradaEstoque()">
                        @csrf

                        <!-- Informações Básicas -->
                        <div class="mb-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Informações da Entrada</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="item_id" :value="__('Item')" />
                                    <select id="item_id" name="item_id" 
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                            x-model="selectedItem" @change="updateItemInfo()" required>
                                        <option value="">Selecione um item</option>
                                        @foreach($itens as $item)
                                            <option value="{{ $item->id }}" 
                                                    data-unidade="{{ $item->unidade_medida }}"
                                                    data-custo="{{ $item->custo_por_unidade }}"
                                                    {{ old('item_id', request('item_id')) == $item->id ? 'selected' : '' }}>
                                                {{ $item->nome }} ({{ $item->categoria->nome ?? 'Sem categoria' }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('item_id')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="quantidade" :value="__('Quantidade')" />
                                    <div class="mt-1 relative rounded-md shadow-sm">
                                        <x-text-input id="quantidade" name="quantidade" type="number" 
                                                      step="0.01" min="0.01" 
                                                      class="block w-full pr-20" 
                                                      :value="old('quantidade')" 
                                                      x-model="quantidade" @input="calculateTotal()" required />
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm" x-text="unidadeMedida"></span>
                                        </div>
                                    </div>
                                    <x-input-error :messages="$errors->get('quantidade')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="custo_unitario" :value="__('Custo Unitário (R$)')" />
                                    <x-text-input id="custo_unitario" name="custo_unitario" type="number" 
                                                  step="0.01" min="0" 
                                                  class="mt-1 block w-full" 
                                                  :value="old('custo_unitario')" 
                                                  x-model="custoUnitario" @input="calculateTotal()" required />
                                    <x-input-error :messages="$errors->get('custo_unitario')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="fornecedor" :value="__('Fornecedor')" />
                                    <x-text-input id="fornecedor" name="fornecedor" type="text" 
                                                  class="mt-1 block w-full" 
                                                  :value="old('fornecedor')" />
                                    <x-input-error :messages="$errors->get('fornecedor')" class="mt-2" />
                                </div>

                                <div class="md:col-span-2">
                                    <x-input-label for="observacoes" :value="__('Observações')" />
                                    <textarea id="observacoes" name="observacoes" rows="3" 
                                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                              placeholder="Informações adicionais sobre a entrada...">{{ old('observacoes') }}</textarea>
                                    <x-input-error :messages="$errors->get('observacoes')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Resumo da Entrada -->
                        <div class="mb-8 p-4 bg-gray-50 rounded-lg" x-show="selectedItem">
                            <h4 class="text-md font-medium text-gray-900 mb-3">Resumo da Entrada</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                <div>
                                    <span class="text-gray-600">Quantidade:</span>
                                    <span class="font-medium ml-2" x-text="quantidade + ' ' + unidadeMedida"></span>
                                </div>
                                <div>
                                    <span class="text-gray-600">Custo Unitário:</span>
                                    <span class="font-medium ml-2" x-text="'R$ ' + parseFloat(custoUnitario || 0).toFixed(2).replace('.', ',')"></span>
                                </div>
                                <div>
                                    <span class="text-gray-600">Custo Total:</span>
                                    <span class="font-medium ml-2 text-green-600" x-text="'R$ ' + custoTotal.toFixed(2).replace('.', ',')"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Botões de Ação -->
                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('estoque.index') }}" 
                               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition duration-200">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                Registrar Entrada
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function entradaEstoque() {
            return {
                selectedItem: '{{ old("item_id", request("item_id")) }}',
                quantidade: '{{ old("quantidade") }}',
                custoUnitario: '{{ old("custo_unitario") }}',
                unidadeMedida: '',
                custoTotal: 0,

                init() {
                    this.updateItemInfo();
                    this.calculateTotal();
                },

                updateItemInfo() {
                    if (this.selectedItem) {
                        const option = document.querySelector(`option[value="${this.selectedItem}"]`);
                        if (option) {
                            this.unidadeMedida = option.dataset.unidade || '';
                            if (!this.custoUnitario) {
                                this.custoUnitario = option.dataset.custo || '';
                            }
                        }
                    } else {
                        this.unidadeMedida = '';
                    }
                    this.calculateTotal();
                },

                calculateTotal() {
                    const quantidade = parseFloat(this.quantidade) || 0;
                    const custo = parseFloat(this.custoUnitario) || 0;
                    this.custoTotal = quantidade * custo;
                }
            }
        }
    </script>
</x-app-layout>