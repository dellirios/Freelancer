<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Novo Modo de Preparo') }}
            </h2>
            <a href="{{ route('modos-preparo.index') }}" 
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                Voltar à Lista
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('modos-preparo.store') }}" method="POST" id="modoPreparoForm">
                        @csrf

                        <!-- Informações Básicas -->
                        <div class="mb-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Informações Básicas</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Nome -->
                                <div>
                                    <label for="nome" class="block text-sm font-medium text-gray-700 mb-2">
                                        Nome do Modo de Preparo *
                                    </label>
                                    <input type="text" 
                                           name="nome" 
                                           id="nome"
                                           value="{{ old('nome') }}"
                                           required
                                           maxlength="100"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('nome') border-red-500 @enderror"
                                           placeholder="Ex: Temperatura, Preparo, Guarnição">
                                    @error('nome')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500">Nome único para identificar o modo de preparo</p>
                                </div>

                            </div>

                            <!-- Descrição -->
                            <div class="mt-6">
                                <label for="descricao" class="block text-sm font-medium text-gray-700 mb-2">
                                    Descrição
                                </label>
                                <textarea name="descricao" 
                                          id="descricao"
                                          rows="3"
                                          maxlength="500"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('descricao') border-red-500 @enderror"
                                          placeholder="Descreva o propósito deste modo de preparo...">{{ old('descricao') }}</textarea>
                                @error('descricao')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">Opcional - Explique como este modo de preparo será usado</p>
                            </div>
                        </div>

                        <!-- Opções Iniciais -->
                        <div class="mb-8">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-medium text-gray-900">Opções Iniciais</h3>
                                <button type="button" 
                                        id="addOpcao" 
                                        class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-sm transition duration-200">
                                    + Adicionar Opção
                                </button>
                            </div>
                            
                            <div id="opcoesContainer" class="space-y-3">
                                <!-- Opções serão adicionadas dinamicamente aqui -->
                            </div>
                            
                            <p class="mt-2 text-xs text-gray-500">
                                Opcional - Você pode adicionar opções agora ou depois de criar o modo de preparo
                            </p>
                        </div>

                        <!-- Configurações -->
                        <div class="mb-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Configurações</h3>
                            
                            <div class="space-y-4">
                                <!-- Ativo -->
                                <div class="flex items-center">
                                    <input type="hidden" name="ativo" value="0">
                                    <input type="checkbox" 
                                           name="ativo" 
                                           id="ativo"
                                           value="1"
                                           {{ old('ativo', true) ? 'checked' : '' }}
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <label for="ativo" class="ml-2 block text-sm text-gray-700">
                                        Modo de preparo ativo
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Botões de Ação -->
                        <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                            <a href="{{ route('modos-preparo.index') }}" 
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                Criar Modo de Preparo
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Exemplos e Dicas -->
            <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <h3 class="text-sm font-medium text-yellow-800 mb-2">💡 Exemplos de Modos de Preparo</h3>
                <div class="text-sm text-yellow-700">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="font-medium mb-1">Para Carnes:</p>
                            <ul class="list-disc list-inside space-y-1 text-xs">
                                <li><strong>Grelhado:</strong> Mal Passado, Ao Ponto, Bem Passado</li>
                                <li><strong>Assado:</strong> Baixa Temperatura, Alta Temperatura</li>
                                <li><strong>Refogado:</strong> Selado, Dourado</li>
                            </ul>
                        </div>
                        <div>
                            <p class="font-medium mb-1">Para Vegetais:</p>
                            <ul class="list-disc list-inside space-y-1 text-xs">
                                <li><strong>Cozido:</strong> Al Dente, Macio</li>
                                <li><strong>Cru:</strong> Natural, Marinado</li>
                                <li><strong>Salteado:</strong> Crocante, Macio</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript para Gerenciar Opções -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const addOpcaoBtn = document.getElementById('addOpcao');
            const opcoesContainer = document.getElementById('opcoesContainer');
            let opcaoIndex = 0;

            /**
             * Adiciona um novo campo de opção ao modo de preparo
             */
            function addOpcaoField() {
                const opcaoDiv = document.createElement('div');
                opcaoDiv.className = 'flex items-center space-x-2';
                opcaoDiv.innerHTML = `
                    <input type="text" 
                           name="opcoes[${opcaoIndex}][nome]" 
                           placeholder="Nome da opção..."
                           maxlength="100"
                           class="flex-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <input type="text" 
                           name="opcoes[${opcaoIndex}][descricao]" 
                           placeholder="Descrição (opcional)"
                           maxlength="255"
                           class="flex-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <button type="button" 
                            class="remove-opcao bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-3 rounded text-sm transition duration-200">
                        ×
                    </button>
                `;
                opcoesContainer.appendChild(opcaoDiv);
                opcaoIndex++;
            }

            /**
             * Remove um campo de opção
             * @param {Event} e - Evento do clique
             */
            function removeOpcaoField(e) {
                if (e.target.classList.contains('remove-opcao')) {
                    e.target.closest('.flex').remove();
                }
            }

            // Event listener para adicionar opções
            addOpcaoBtn.addEventListener('click', addOpcaoField);

            // Event listener para remover opções (delegação de eventos)
            opcoesContainer.addEventListener('click', removeOpcaoField);

            /**
             * Validação do formulário antes do envio
             */
            document.getElementById('modoPreparoForm').addEventListener('submit', function(e) {
                const nome = document.getElementById('nome').value.trim();
                
                if (!nome) {
                    e.preventDefault();
                    showErrorAlert('Campo obrigatório', 'O nome do modo de preparo é obrigatório.');
                    document.getElementById('nome').focus();
                    return false;
                }

                if (nome.length < 2) {
                    e.preventDefault();
                    showErrorAlert('Campo inválido', 'O nome do modo de preparo deve ter pelo menos 2 caracteres.');
                    document.getElementById('nome').focus();
                    return false;
                }
            });
        });
    </script>
</x-app-layout>