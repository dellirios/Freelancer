<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Saída de Estoque') }}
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
                    <form action="{{ route('estoque.processarSaida') }}" method="POST" x-data="saidaEstoque()">
                        @csrf

                        <!-- Informações Básicas -->
                        <div class="mb-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Informações da Saída</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="item_id" :value="__('Item')" />
                                    <select id="item_id" name="item_id" 
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                            x-model="selectedItem" @change="updateItemInfo()" required>
                                        <option value="">Selecione um item</option>
                                        @foreach($estoques as $estoque)
                                            <option value="{{ $estoque->item_id }}" 
                                                    data-unidade="{{ $estoque->item->unidade_medida }}"
                                                    data-disponivel="{{ $estoque->quantidade }}"
                                                    data-nome="{{ $estoque->item->nome }}"
                                                    {{ old('item_id', request('item_id')) == $estoque->item_id ? 'selected' : '' }}>
                                                {{ $estoque->item->nome }} - Disponível: {{ number_format($estoque->quantidade, 2, ',', '.') }} {{ $estoque->item->unidade_medida }}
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
                                                      x-model="quantidade" 
                                                      :max="quantidadeDisponivel" 
                                                      @input="validateQuantidade()" required />
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm" x-text="unidadeMedida"></span>
                                        </div>
                                    </div>
                                    <div class="mt-1 text-sm text-gray-600" x-show="quantidadeDisponivel > 0">
                                        Disponível: <span x-text="quantidadeDisponivel + ' ' + unidadeMedida"></span>
                                    </div>
                                    <div class="mt-1 text-sm text-red-600" x-show="quantidade > quantidadeDisponivel && quantidadeDisponivel > 0">
                                        Quantidade não pode ser maior que o disponível!
                                    </div>
                                    <x-input-error :messages="$errors->get('quantidade')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="motivo" :value="__('Motivo da Saída')" />
                                    <select id="motivo" name="motivo" 
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        <option value="">Selecione o motivo</option>
                                        <option value="evento" {{ old('motivo') == 'evento' ? 'selected' : '' }}>Uso em Evento</option>
                                        <option value="producao" {{ old('motivo') == 'producao' ? 'selected' : '' }}>Produção</option>
                                        <option value="vencimento" {{ old('motivo') == 'vencimento' ? 'selected' : '' }}>Vencimento</option>
                                        <option value="perda" {{ old('motivo') == 'perda' ? 'selected' : '' }}>Perda/Quebra</option>
                                        <option value="transferencia" {{ old('motivo') == 'transferencia' ? 'selected' : '' }}>Transferência</option>
                                        <option value="outros" {{ old('motivo') == 'outros' ? 'selected' : '' }}>Outros</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('motivo')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="evento_id" :value="__('Evento (opcional)')" />
                                    <select id="evento_id" name="evento_id" 
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Selecione um evento</option>
                                        @foreach($eventos as $evento)
                                            <option value="{{ $evento->id }}" {{ old('evento_id') == $evento->id ? 'selected' : '' }}>
                                                {{ $evento->nome }} - {{ $evento->data_evento->format('d/m/Y') }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('evento_id')" class="mt-2" />
                                </div>

                                <div class="md:col-span-2">
                                    <x-input-label for="observacoes" :value="__('Observações')" />
                                    <textarea id="observacoes" name="observacoes" rows="3" 
                                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                              placeholder="Informações adicionais sobre a saída...">{{ old('observacoes') }}</textarea>
                                    <x-input-error :messages="$errors->get('observacoes')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Resumo da Saída -->
                        <div class="mb-8 p-4 bg-gray-50 rounded-lg" x-show="selectedItem">
                            <h4 class="text-md font-medium text-gray-900 mb-3">Resumo da Saída</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                <div>
                                    <span class="text-gray-600">Item:</span>
                                    <span class="font-medium ml-2" x-text="nomeItem"></span>
                                </div>
                                <div>
                                    <span class="text-gray-600">Quantidade a Retirar:</span>
                                    <span class="font-medium ml-2" x-text="quantidade + ' ' + unidadeMedida"></span>
                                </div>
                                <div>
                                    <span class="text-gray-600">Restará no Estoque:</span>
                                    <span class="font-medium ml-2" 
                                          :class="quantidadeRestante < 0 ? 'text-red-600' : 'text-green-600'"
                                          x-text="quantidadeRestante.toFixed(2) + ' ' + unidadeMedida"></span>
                                </div>
                            </div>
                            
                            <!-- Alerta de Estoque Baixo -->
                            <div class="mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded" 
                                 x-show="quantidadeRestante >= 0 && quantidadeRestante <= estoqueMinimo">
                                <div class="flex">
                                    <svg class="h-5 w-5 text-yellow-400 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-yellow-800">Atenção: Esta saída deixará o estoque abaixo do mínimo recomendado.</span>
                                </div>
                            </div>

                            <!-- Alerta de Estoque Negativo -->
                            <div class="mt-3 p-3 bg-red-50 border border-red-200 rounded" 
                                 x-show="quantidadeRestante < 0">
                                <div class="flex">
                                    <svg class="h-5 w-5 text-red-400 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm text-red-800">Erro: Quantidade solicitada excede o estoque disponível!</span>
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
                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition duration-200"
                                    :disabled="quantidade > quantidadeDisponivel || quantidade <= 0">
                                Registrar Saída
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function saidaEstoque() {
            return {
                selectedItem: '{{ old("item_id", request("item_id")) }}',
                quantidade: parseFloat('{{ old("quantidade") }}') || 0,
                quantidadeDisponivel: 0,
                unidadeMedida: '',
                nomeItem: '',
                estoqueMinimo: 0,

                get quantidadeRestante() {
                    return this.quantidadeDisponivel - this.quantidade;
                },

                init() {
                    this.updateItemInfo();
                },

                updateItemInfo() {
                    if (this.selectedItem) {
                        const option = document.querySelector(`option[value="${this.selectedItem}"]`);
                        if (option) {
                            this.unidadeMedida = option.dataset.unidade || '';
                            this.quantidadeDisponivel = parseFloat(option.dataset.disponivel) || 0;
                            this.nomeItem = option.dataset.nome || '';
                        }
                    } else {
                        this.unidadeMedida = '';
                        this.quantidadeDisponivel = 0;
                        this.nomeItem = '';
                    }
                },

                validateQuantidade() {
                    if (this.quantidade > this.quantidadeDisponivel) {
                        // Opcional: limitar automaticamente a quantidade
                        // this.quantidade = this.quantidadeDisponivel;
                    }
                }
            }
        }
    </script>
</x-app-layout>