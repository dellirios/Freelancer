<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Modo de Preparo: ') . $modoPreparo->nome }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('modos-preparo.edit', $modoPreparo) }}" 
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Editar
                </a>
                <a href="{{ route('modos-preparo.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Voltar à Lista
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Mensagens de Status -->
            @if(session('success'))
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        showSuccessToast('{{ session('success') }}');
                    });
                </script>
            @endif

            @if(session('error'))
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        showErrorToast('{{ session('error') }}');
                    });
                </script>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Informações Principais -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Informações Básicas</h3>
                            
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome</label>
                                    <p class="text-lg font-semibold text-gray-900">{{ $modoPreparo->nome }}</p>
                                </div>
                            </div>

                            @if($modoPreparo->descricao)
                                <div class="mt-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
                                    <p class="text-gray-900">{{ $modoPreparo->descricao }}</p>
                                </div>
                            @endif

                            <!-- Configurações -->
                            <div class="mt-6">
                                <label class="block text-sm font-medium text-gray-700 mb-3">Configurações</label>
                                <div class="flex flex-wrap gap-2">
                                    @if($modoPreparo->ativo)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Ativo
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            Inativo
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gerenciar Opções -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-medium text-gray-900">
                                    Opções do Modo de Preparo ({{ $modoPreparo->opcoes->count() }})
                                </h3>
                                <button type="button" 
                                        id="addOpcaoBtn"
                                        class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                    + Adicionar Opção
                                </button>
                            </div>

                            <!-- Formulário para Adicionar Opção -->
                            <div id="addOpcaoForm" class="hidden mb-6 p-4 bg-gray-50 rounded-lg">
                                <form action="{{ route('modo-preparo-opcoes.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="modo_preparo_id" value="{{ $modoPreparo->id }}">
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label for="opcao" class="block text-sm font-medium text-gray-700 mb-1">Opção *</label>
                                            <input type="text" 
                                                   name="opcao" 
                                                   id="opcao"
                                                   required
                                                   maxlength="255"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                                   placeholder="Digite a opção...">
                                        </div>
                                        <div>
                                            <label for="descricao_opcao" class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
                                            <input type="text" 
                                                   name="descricao" 
                                                   id="descricao_opcao"
                                                   maxlength="500"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                                   placeholder="Descrição opcional...">
                                        </div>
                                    </div>
                                    
                                    <div class="flex justify-end space-x-2 mt-4">
                                        <button type="button" 
                                                id="cancelAddOpcao"
                                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                            Cancelar
                                        </button>
                                        <button type="submit" 
                                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                            Adicionar
                                        </button>
                                    </div>
                                </form>
                            </div>

                            @if($modoPreparo->opcoes->count() > 0)
                                <!-- Lista de Opções -->
                                <div class="space-y-3">
                                    @foreach($modoPreparo->opcoes as $opcao)
                                        <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                                            <div class="flex-1">
                                                <div class="flex items-center space-x-3">
                                                    <span class="font-medium text-gray-900">{{ $opcao->opcao }}</span>
                                                    @if($opcao->itens->count() > 0)
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                            {{ $opcao->itens->count() }} {{ $opcao->itens->count() == 1 ? 'item' : 'itens' }}
                                                        </span>
                                                    @endif
                                                </div>
                                                @if($opcao->descricao)
                                                    <p class="text-sm text-gray-600 mt-1">{{ $opcao->descricao }}</p>
                                                @endif
                                                <p class="text-xs text-gray-500 mt-1">
                                                    Criado em {{ $opcao->created_at->format('d/m/Y H:i') }}
                                                </p>
                                            </div>
                                            
                                            <div class="flex items-center space-x-2">
                                                @if($opcao->itens->count() > 0)
                                                    <a href="{{ route('itens.index', ['modo_preparo' => $modoPreparo->id, 'opcao' => $opcao->id]) }}" 
                                                       class="text-blue-600 hover:text-blue-900 text-sm font-medium"
                                                       title="Ver itens com esta opção">
                                                        Ver Itens
                                                    </a>
                                                @endif
                                                
                                                @if($opcao->itens->count() == 0)
                                                    <form action="{{ route('modo-preparo-opcoes.destroy', [$modoPreparo, $opcao]) }}" 
                                                          method="POST" 
                                                          class="inline"
                                                          onsubmit="return confirm('Tem certeza que deseja excluir esta opção?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="text-red-600 hover:text-red-900 text-sm font-medium"
                                                                title="Excluir opção">
                                                            Excluir
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-xs text-gray-500">Em uso</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <!-- Estado Vazio -->
                                <div class="text-center py-8">
                                    <div class="text-gray-400 mb-4">
                                        <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">Nenhuma opção cadastrada</h3>
                                    <p class="text-gray-500 mb-4">Adicione opções para que este modo de preparo possa ser usado nos itens.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar com Estatísticas -->
                <div class="lg:col-span-1">
                    <!-- Estatísticas -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Estatísticas</h3>
                            
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Total de Opções:</span>
                                    <span class="text-lg font-semibold text-blue-600">{{ $modoPreparo->opcoes->count() }}</span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Itens Usando:</span>
                                    <span class="text-lg font-semibold text-green-600">
                                        {{ $modoPreparo->opcoes->sum(function($opcao) { return $opcao->itens->count(); }) }}
                                    </span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Opções em Uso:</span>
                                    <span class="text-lg font-semibold text-purple-600">
                                        {{ $modoPreparo->opcoes->filter(function($opcao) { return $opcao->itens->count() > 0; })->count() }}
                                    </span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Opções Não Usadas:</span>
                                    <span class="text-lg font-semibold text-gray-600">
                                        {{ $modoPreparo->opcoes->filter(function($opcao) { return $opcao->itens->count() == 0; })->count() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Opções Mais Usadas -->
                    @if($modoPreparo->opcoes->sum(function($opcao) { return $opcao->itens->count(); }) > 0)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                            <div class="p-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Opções Mais Usadas</h3>
                                
                                <div class="space-y-3">
                                    @foreach($modoPreparo->opcoes->sortByDesc(function($opcao) { return $opcao->itens->count(); })->take(5) as $opcao)
                                        @if($opcao->itens->count() > 0)
                                            <div class="flex justify-between items-center">
                                                <span class="text-sm text-gray-900 truncate">{{ $opcao->opcao }}</span>
                                                <span class="text-sm font-medium text-blue-600">{{ $opcao->itens->count() }}</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Informações de Auditoria -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Auditoria</h3>
                            
                            <div class="space-y-3 text-sm">
                                <div>
                                    <span class="font-medium text-gray-700">Criado em:</span>
                                    <p class="text-gray-600">{{ $modoPreparo->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                
                                <div>
                                    <span class="font-medium text-gray-700">Última atualização:</span>
                                    <p class="text-gray-600">{{ $modoPreparo->updated_at->format('d/m/Y H:i') }}</p>
                                </div>
                                
                                @if($modoPreparo->updated_at != $modoPreparo->created_at)
                                    <div>
                                        <span class="font-medium text-gray-700">Tempo desde última edição:</span>
                                        <p class="text-gray-600">{{ $modoPreparo->updated_at->diffForHumans() }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Ações Rápidas -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Ações</h3>
                            
                            <div class="space-y-3">
                                <a href="{{ route('modos-preparo.edit', $modoPreparo) }}" 
                                   class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Editar Modo de Preparo
                                </a>
                                
                                <a href="{{ route('itens.index', ['modo_preparo' => $modoPreparo->id]) }}" 
                                   class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Ver Itens Relacionados
                                </a>
                                
                                @if($modoPreparo->opcoes->sum(function($opcao) { return $opcao->itens->count(); }) == 0)
                                    <form action="{{ route('modos-preparo.destroy', $modoPreparo) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Tem certeza que deseja excluir este modo de preparo? Esta ação não pode ser desfeita.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                            Excluir Modo de Preparo
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript para Gerenciar Valores -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const addOpcaoBtn = document.getElementById('addOpcaoBtn');
            const addOpcaoForm = document.getElementById('addOpcaoForm');
            const cancelAddOpcao = document.getElementById('cancelAddOpcao');

            /**
             * Mostra o formulário de adicionar opção
             */
            addOpcaoBtn.addEventListener('click', function() {
                addOpcaoForm.classList.remove('hidden');
                document.getElementById('opcao').focus();
                addOpcaoBtn.style.display = 'none';
            });

            /**
             * Esconde o formulário de adicionar opção
             */
            cancelAddOpcao.addEventListener('click', function() {
                addOpcaoForm.classList.add('hidden');
                addOpcaoBtn.style.display = 'block';
                // Limpar campos
                document.getElementById('opcao').value = '';
                document.getElementById('descricao_opcao').value = '';
            });
            
            /**
             * Confirma a exclusão de uma opção
             * @param {string} opcaoNome - Nome da opção a ser excluída
             * @param {HTMLFormElement} form - Formulário de exclusão
             */
            window.confirmDelete = function(opcaoNome, form) {
                return showDeleteConfirmation(
                    `Tem certeza que deseja excluir a opção "${opcaoNome}"?`,
                    'Esta ação não pode ser desfeita.',
                    []
                ).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            };
            
            /**
             * Mostra mensagem de sucesso
             * @param {string} message - Mensagem a ser exibida
             */
            window.showSuccess = function(message) {
                showSuccessAlert('Sucesso!', message);
            };
            
            /**
             * Mostra mensagem de erro
             * @param {string} message - Mensagem a ser exibida
             */
            window.showError = function(message) {
                showErrorAlert('Erro!', message);
            };
        });
    </script>
</x-app-layout>