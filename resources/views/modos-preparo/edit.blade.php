<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Modo de Preparo: ') . $modoPreparo->nome }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('modos-preparo.show', $modoPreparo) }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Ver Detalhes
                </a>
                <a href="{{ route('modos-preparo.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Voltar à Lista
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('modos-preparo.update', $modoPreparo) }}" method="POST" id="modoPreparoForm">
                        @csrf
                        @method('PUT')

                        <!-- Informações Básicas -->
                        <div class="mb-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Informações Básicas</h3>
                            
                            <div class="grid grid-cols-1 gap-6">
                                <!-- Nome -->
                                <div>
                                    <label for="nome" class="block text-sm font-medium text-gray-700 mb-2">
                                        Nome do Modo de Preparo *
                                    </label>
                                    <input type="text" 
                                           name="nome" 
                                           id="nome"
                                           value="{{ old('nome', $modoPreparo->nome) }}"
                                           required
                                           maxlength="100"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('nome') border-red-500 @enderror"
                                           placeholder="Ex: Grelhado, Refogado, Cru">
                                    @error('nome')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500">Nome único para identificar o modo de preparo</p>
                                </div>

                                <!-- Descrição -->
                                <div>
                                    <label for="descricao" class="block text-sm font-medium text-gray-700 mb-2">
                                        Descrição
                                    </label>
                                    <textarea name="descricao" 
                                              id="descricao"
                                              rows="3"
                                              maxlength="500"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('descricao') border-red-500 @enderror"
                                              placeholder="Descreva este modo de preparo...">{{ old('descricao', $modoPreparo->descricao) }}</textarea>
                                    @error('descricao')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500">Opcional - Explique como este modo de preparo será usado</p>
                                </div>
                            </div>
                        </div>

                        <!-- Opções Existentes -->
                        @if($modoPreparo->opcoes->count() > 0)
                            <div class="mb-8">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">
                                    Opções Existentes ({{ $modoPreparo->opcoes->count() }})
                                </h3>
                                
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                        @foreach($modoPreparo->opcoes as $opcao)
                                            <div class="flex items-center justify-between bg-white p-3 rounded border">
                                                <div class="flex-1">
                                                    <span class="font-medium text-gray-900">{{ $opcao->nome }}</span>
                                                    @if($opcao->descricao)
                                                        <p class="text-xs text-gray-500 mt-1">{{ $opcao->descricao }}</p>
                                                    @endif
                                                    @if($opcao->itens->count() > 0)
                                                        <p class="text-xs text-blue-600 mt-1">
                                                            {{ $opcao->itens->count() }} {{ $opcao->itens->count() == 1 ? 'item' : 'itens' }}
                                                        </p>
                                                    @endif
                                                </div>
                                                @if($opcao->itens->count() == 0)
                                                    <form action="{{ route('modo-preparo-opcoes.destroy', [$modoPreparo, $opcao]) }}" 
                                                          method="POST" 
                                                          class="inline ml-2"
                                                          onsubmit="return confirm('Tem certeza que deseja excluir esta opção?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="text-red-600 hover:text-red-900 text-xs"
                                                                title="Excluir opção">
                                                            ×
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                    <div class="mt-4 text-xs text-gray-600">
                                        <p>💡 Para editar opções existentes ou adicionar novas, acesse a página de detalhes do modo de preparo.</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Configurações -->
                        <div class="mb-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Configurações</h3>
                            
                            <div class="space-y-4">
                                <!-- Ativo -->
                                <div class="flex items-center">
                                    <input type="checkbox" 
                                           name="ativo" 
                                           id="ativo"
                                           value="1"
                                           {{ old('ativo', $modoPreparo->ativo) ? 'checked' : '' }}
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <label for="ativo" class="ml-2 block text-sm text-gray-700">
                                        Modo de preparo ativo
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Estatísticas de Uso -->
                        <div class="mb-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Estatísticas de Uso</h3>
                            
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-blue-600">{{ $modoPreparo->opcoes->count() }}</div>
                                        <div class="text-sm text-gray-600">{{ $modoPreparo->opcoes->count() == 1 ? 'Opção' : 'Opções' }}</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-green-600">
                                            {{ $modoPreparo->opcoes->sum(function($opcao) { return $opcao->itens->count(); }) }}
                                        </div>
                                        <div class="text-sm text-gray-600">Itens Usando</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-purple-600">
                                            {{ $modoPreparo->opcoes->where('itens_count', '>', 0)->count() }}
                                        </div>
                                        <div class="text-sm text-gray-600">Opções em Uso</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informações de Auditoria -->
                        <div class="mb-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Informações de Auditoria</h3>
                            
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <span class="font-medium text-gray-700">Criado em:</span>
                                        <span class="text-gray-600">{{ $modoPreparo->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Última atualização:</span>
                                        <span class="text-gray-600">{{ $modoPreparo->updated_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Botões de Ação -->
                        <div class="flex justify-between pt-6 border-t border-gray-200">
                            <div>
                                @if($modoPreparo->opcoes->sum(function($opcao) { return $opcao->itens->count(); }) == 0)
                                    <form action="{{ route('modos-preparo.destroy', $modoPreparo) }}" 
                                          method="POST" 
                                          class="inline"
                                          onsubmit="return confirm('Tem certeza que deseja excluir este modo de preparo? Esta ação não pode ser desfeita.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                            Excluir Modo de Preparo
                                        </button>
                                    </form>
                                @else
                                    <p class="text-sm text-gray-500 italic">
                                        Este modo de preparo não pode ser excluído pois está sendo usado por itens.
                                    </p>
                                @endif
                            </div>
                            
                            <div class="flex space-x-4">
                                <a href="{{ route('modos-preparo.show', $modoPreparo) }}" 
                                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                    Cancelar
                                </a>
                                <button type="submit" 
                                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                    Salvar Alterações
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Avisos Importantes -->
            @if($modoPreparo->opcoes->sum(function($opcao) { return $opcao->itens->count(); }) > 0)
                <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-yellow-800 mb-2">⚠️ Atenção</h3>
                    <div class="text-sm text-yellow-700">
                        <p class="mb-2">
                            Este modo de preparo está sendo usado por 
                            <strong>{{ $modoPreparo->opcoes->sum(function($opcao) { return $opcao->itens->count(); }) }}</strong> 
                            {{ $modoPreparo->opcoes->sum(function($opcao) { return $opcao->itens->count(); }) == 1 ? 'item' : 'itens' }}.
                        </p>
                        <p>
                            Alterações nas configurações podem afetar a exibição e funcionamento dos itens existentes.
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- JavaScript para Validação -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            /**
             * Validação do formulário antes do envio
             */
            document.getElementById('modoPreparoForm').addEventListener('submit', function(e) {
                const nome = document.getElementById('nome').value.trim();
                
                if (!nome) {
                    e.preventDefault();
                    alert('O nome do modo de preparo é obrigatório.');
                    document.getElementById('nome').focus();
                    return false;
                }

                if (nome.length < 2) {
                    e.preventDefault();
                    alert('O nome do modo de preparo deve ter pelo menos 2 caracteres.');
                    document.getElementById('nome').focus();
                    return false;
                }
            });
        });
    </script>
</x-app-layout>