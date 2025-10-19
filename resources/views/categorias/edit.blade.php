<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Categoria: ') . $categoria->nome }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('categorias.show', $categoria) }}" 
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Ver Detalhes
                </a>
                <a href="{{ route('categorias.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Voltar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <!-- Mensagens de Erro -->
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('categorias.update', $categoria) }}" method="POST" 
                          x-data="categoryForm()" 
                          @submit="validateForm">
                        @csrf
                        @method('PUT')

                        <!-- Nome da Categoria -->
                        <div class="mb-6">
                            <label for="nome" class="block text-sm font-medium text-gray-700 mb-2">
                                Nome da Categoria *
                            </label>
                            <input type="text" 
                                   id="nome" 
                                   name="nome" 
                                   value="{{ old('nome', $categoria->nome) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('nome') border-red-500 @enderror"
                                   placeholder="Ex: Bebidas Alcoólicas, Frutas, Complementos"
                                   maxlength="100"
                                   required>
                            @error('nome')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">Máximo 100 caracteres</p>
                        </div>

                        <!-- Descrição -->
                        <div class="mb-6">
                            <label for="descricao" class="block text-sm font-medium text-gray-700 mb-2">
                                Descrição (Opcional)
                            </label>
                            <textarea id="descricao" 
                                      name="descricao" 
                                      rows="4"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('descricao') border-red-500 @enderror"
                                      placeholder="Descreva o tipo de insumos que pertencem a esta categoria..."
                                      maxlength="500">{{ old('descricao', $categoria->descricao) }}</textarea>
                            @error('descricao')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">Máximo 500 caracteres</p>
                        </div>

                        <!-- Informações sobre Insumos Vinculados -->
                        @if($categoria->itens->count() > 0)
                            <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <h3 class="text-sm font-medium text-yellow-800 mb-2">⚠️ Atenção</h3>
                                <p class="text-sm text-yellow-700 mb-2">
                                    Esta categoria possui <strong>{{ $categoria->itens->count() }}</strong> 
                                    {{ $categoria->itens->count() == 1 ? 'insumo vinculado' : 'insumos vinculados' }}.
                                </p>
                                <p class="text-xs text-yellow-600">
                                    Alterações no nome da categoria serão refletidas em todos os insumos vinculados.
                                </p>
                            </div>
                        @endif

                        <!-- Informações de Auditoria -->
                        <div class="mb-6 bg-gray-50 rounded-lg p-4">
                            <h3 class="text-sm font-medium text-gray-700 mb-2">Informações do Sistema</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                                <div>
                                    <span class="font-medium">Criado em:</span> 
                                    {{ $categoria->created_at->format('d/m/Y H:i') }}
                                </div>
                                <div>
                                    <span class="font-medium">Última atualização:</span> 
                                    {{ $categoria->updated_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </div>

                        <!-- Botões de Ação -->
                        <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                            <a href="{{ route('categorias.show', $categoria) }}" 
                               class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                ← Ver Detalhes
                            </a>
                            
                            <div class="flex space-x-3">
                                <a href="{{ route('categorias.index') }}" 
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
        function categoryForm() {
            return {
                validateForm(event) {
                    // Validação básica no frontend
                    const nome = document.getElementById('nome').value.trim();

                    if (!nome) {
                        event.preventDefault();
                        alert('Por favor, informe o nome da categoria.');
                        return false;
                    }

                    if (nome.length < 2) {
                        event.preventDefault();
                        alert('O nome da categoria deve ter pelo menos 2 caracteres.');
                        return false;
                    }

                    return true;
                }
            }
        }
    </script>
</x-app-layout>