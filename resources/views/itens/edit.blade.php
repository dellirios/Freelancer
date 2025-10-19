<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Insumo: ') . $item->nome }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('itens.show', $item) }}" 
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Ver Detalhes
                </a>
                <a href="{{ route('itens.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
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
                    <form action="{{ route('itens.update', $item) }}" method="POST" 
                          x-data="itemForm()" 
                          @submit="validateForm">
                        @csrf
                        @method('PUT')

                        <!-- Informações Básicas -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informações Básicas</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Nome -->
                                <div>
                                    <label for="nome" class="block text-sm font-medium text-gray-700 mb-2">
                                        Nome do Insumo *
                                    </label>
                                    <input type="text" 
                                           id="nome" 
                                           name="nome" 
                                           value="{{ old('nome', $item->nome) }}"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('nome') border-red-500 @enderror"
                                           placeholder="Ex: Vodka Premium"
                                           required>
                                    @error('nome')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Categoria -->
                                <div>
                                    <label for="categoria_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        Categoria *
                                    </label>
                                    <select id="categoria_id" 
                                            name="categoria_id" 
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('categoria_id') border-red-500 @enderror"
                                            required>
                                        <option value="">Selecione uma categoria</option>
                                        @foreach($categorias as $categoria)
                                            <option value="{{ $categoria->id }}" 
                                                    {{ old('categoria_id', $item->categoria_id) == $categoria->id ? 'selected' : '' }}>
                                                {{ $categoria->nome }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('categoria_id')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Unidade de Medida -->
                                <div>
                                    <label for="unidade_medida" class="block text-sm font-medium text-gray-700 mb-2">
                                        Unidade de Medida *
                                    </label>
                                    <select id="unidade_medida" 
                                            name="unidade_medida" 
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('unidade_medida') border-red-500 @enderror"
                                            required>
                                        <option value="">Selecione uma unidade</option>
                                        <option value="ml" {{ old('unidade_medida', $item->unidade_medida) == 'ml' ? 'selected' : '' }}>ml (mililitros)</option>
                                        <option value="g" {{ old('unidade_medida', $item->unidade_medida) == 'g' ? 'selected' : '' }}>g (gramas)</option>
                                        <option value="unidade" {{ old('unidade_medida', $item->unidade_medida) == 'unidade' ? 'selected' : '' }}>unidade</option>
                                        <option value="kg" {{ old('unidade_medida', $item->unidade_medida) == 'kg' ? 'selected' : '' }}>kg (quilogramas)</option>
                                        <option value="l" {{ old('unidade_medida', $item->unidade_medida) == 'l' ? 'selected' : '' }}>l (litros)</option>
                                        <option value="fatia" {{ old('unidade_medida', $item->unidade_medida) == 'fatia' ? 'selected' : '' }}>fatia</option>
                                        <option value="folha" {{ old('unidade_medida', $item->unidade_medida) == 'folha' ? 'selected' : '' }}>folha</option>
                                        <option value="pitada" {{ old('unidade_medida', $item->unidade_medida) == 'pitada' ? 'selected' : '' }}>pitada</option>
                                    </select>
                                    @error('unidade_medida')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Custo por Unidade -->
                                <div>
                                    <label for="custo_por_unidade" class="block text-sm font-medium text-gray-700 mb-2">
                                        Custo por Unidade (R$) *
                                    </label>
                                    <input type="number" 
                                           id="custo_por_unidade" 
                                           name="custo_por_unidade" 
                                           value="{{ old('custo_por_unidade', $item->custo_por_unidade) }}"
                                           step="0.01"
                                           min="0"
                                           max="999999.99"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('custo_por_unidade') border-red-500 @enderror"
                                           placeholder="0,00"
                                           required>
                                    @error('custo_por_unidade')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Modos de Preparo -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Modos de Preparo (Opcional)</h3>
                            <p class="text-sm text-gray-600 mb-4">Selecione os modos de preparo que se aplicam a este item.</p>
                            
                            @if($modosPreparos->count() > 0)
                                <div class="space-y-4">
                                    @foreach($modosPreparos as $modoPreparo)
                                        <div class="border border-gray-200 rounded-lg p-4">
                                            <h4 class="font-medium text-gray-900 mb-3">{{ $modoPreparo->nome }}</h4>
                                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2">
                                                @foreach($modoPreparo->opcoes as $opcao)
                                                    <label class="flex items-center">
                                                        <input type="checkbox" 
                                                               name="modos_preparo_opcoes[]" 
                                                               value="{{ $opcao->id }}"
                                                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                                               {{ in_array($opcao->id, old('modos_preparo_opcoes', $item->modosPreparoOpcoes ? $item->modosPreparoOpcoes->pluck('id')->toArray() : [])) ? 'checked' : '' }}>
                                                        <span class="ml-2 text-sm text-gray-700">{{ $opcao->opcao }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 bg-gray-50 rounded-lg">
                                    <p class="text-gray-500">Nenhum modo de preparo cadastrado.</p>
                                    <a href="{{ route('modos-preparo.create') }}" 
                                       class="text-blue-600 hover:text-blue-800 font-medium">
                                        Criar primeiro modo de preparo
                                    </a>
                                </div>
                            @endif
                            
                            @error('modos_preparo_opcoes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Informações de Auditoria -->
                        <div class="mb-8 bg-gray-50 rounded-lg p-4">
                            <h3 class="text-sm font-medium text-gray-700 mb-2">Informações do Sistema</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                                <div>
                                    <span class="font-medium">Criado em:</span> 
                                    {{ $item->created_at->format('d/m/Y H:i') }}
                                </div>
                                <div>
                                    <span class="font-medium">Última atualização:</span> 
                                    {{ $item->updated_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </div>

                        <!-- Botões de Ação -->
                        <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                            <a href="{{ route('itens.show', $item) }}" 
                               class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                ← Ver Detalhes
                            </a>
                            
                            <div class="flex space-x-3">
                                <a href="{{ route('itens.index') }}" 
                                   class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Cancelar
                                </a>
                                
                                <button type="submit" 
                                        class="inline-flex items-center px-6 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Salvar Alterações
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function itemForm() {
            return {
                validateForm(event) {
                    // Validação básica no frontend
                    const nome = document.getElementById('nome').value.trim();
                    const categoria = document.getElementById('categoria_id').value;
                    const unidade = document.getElementById('unidade_medida').value;
                    const custo = document.getElementById('custo_por_unidade').value;

                    if (!nome || !categoria || !unidade || !custo) {
                        event.preventDefault();
                        alert('Por favor, preencha todos os campos obrigatórios.');
                        return false;
                    }

                    if (parseFloat(custo) < 0) {
                        event.preventDefault();
                        alert('O custo não pode ser negativo.');
                        return false;
                    }

                    return true;
                }
            }
        }
    </script>
</x-app-layout>