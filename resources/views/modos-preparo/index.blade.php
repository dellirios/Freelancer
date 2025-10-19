<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Modos de Preparo') }}
            </h2>
            <a href="{{ route('modos-preparo.create') }}" 
               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                Novo Modo de Preparo
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Mensagens de Status -->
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
                <div class="p-6">
                    <!-- Filtros e Busca -->
                    <div class="mb-6">
                        <form method="GET" action="{{ route('modos-preparo.index') }}" class="flex flex-col md:flex-row gap-4">
                            <div class="flex-1">
                                <input type="text" 
                                       name="search" 
                                       value="{{ request('search') }}"
                                       placeholder="Buscar por nome do modo de preparo..."
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" 
                                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    Buscar
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('modos-preparo.index') }}" 
                                       class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500">
                                        Limpar
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>

                    @if($modosPreparos->count() > 0)
                        <!-- Grid de Modos de Preparo -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($modosPreparos as $modoPreparo)
                                <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                                    <!-- Cabeçalho do Modo de Preparo -->
                                    <div class="flex justify-between items-start mb-4">
                                        <h3 class="text-lg font-semibold text-gray-900">
                                            <a href="{{ route('modos-preparo.show', $modoPreparo) }}" 
                                               class="text-blue-600 hover:text-blue-800 hover:underline">
                                                {{ $modoPreparo->nome }}
                                            </a>
                                        </h3>
                                        <div class="flex space-x-1">
                                            <a href="{{ route('modos-preparo.edit', $modoPreparo) }}" 
                                               class="text-indigo-600 hover:text-indigo-900 text-sm font-medium"
                                               title="Editar modo de preparo">
                                                Editar
                                            </a>
                                            @if($modoPreparo->opcoes->count() == 0)
                                                <form action="{{ route('modos-preparo.destroy', $modoPreparo) }}" 
                                                      method="POST" 
                                                      class="inline"
                                                      onsubmit="return confirm('Tem certeza que deseja excluir este modo de preparo?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="text-red-600 hover:text-red-900 text-sm font-medium ml-2"
                                                            title="Excluir modo de preparo">
                                                        Excluir
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Descrição -->
                                    @if($modoPreparo->descricao)
                                        <p class="text-sm text-gray-600 mb-4">{{ \Illuminate\Support\Str::limit($modoPreparo->descricao, 100) }}</p>
                                    @endif

                                    <!-- Opções do Modo de Preparo -->
                                    <div class="mb-4">
                                        <h4 class="text-sm font-medium text-gray-700 mb-2">
                                            Opções ({{ $modoPreparo->opcoes->count() }})
                                        </h4>
                                        @if($modoPreparo->opcoes->count() > 0)
                                            <div class="flex flex-wrap gap-1">
                                                @foreach($modoPreparo->opcoes->take(6) as $opcao)
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        {{ $opcao->nome }}
                                                    </span>
                                                @endforeach
                                                @if($modoPreparo->opcoes->count() > 6)
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                                        +{{ $modoPreparo->opcoes->count() - 6 }} mais
                                                    </span>
                                                @endif
                                            </div>
                                        @else
                                            <p class="text-xs text-gray-500 italic">Nenhuma opção cadastrada</p>
                                        @endif
                                    </div>

                                    <!-- Estatísticas -->
                                    <div class="border-t border-gray-200 pt-4">
                                        <div class="flex justify-between items-center text-sm">
                                            <span class="text-gray-600">Insumos usando:</span>
                                            <span class="font-medium text-gray-900">
                                                {{ $modoPreparo->opcoes->sum(function($opcao) { return $opcao->itens->count(); }) }}
                                            </span>
                                        </div>
                                        <div class="flex justify-between items-center text-sm mt-1">
                                            <span class="text-gray-600">Criado em:</span>
                                            <span class="text-gray-500">{{ $modoPreparo->created_at->format('d/m/Y') }}</span>
                                        </div>
                                    </div>

                                    <!-- Botão de Ação -->
                                    <div class="mt-4">
                                        <a href="{{ route('modos-preparo.show', $modoPreparo) }}" 
                                           class="w-full inline-flex justify-center items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            Ver Detalhes
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Paginação -->
                        @if($modosPreparos->hasPages())
                            <div class="mt-8">
                                {{ $modosPreparos->appends(request()->query())->links() }}
                            </div>
                        @endif

                        <!-- Resumo -->
                        <div class="mt-6 text-sm text-gray-600">
                            Mostrando {{ $modosPreparos->firstItem() }} a {{ $modosPreparos->lastItem() }} 
                            de {{ $modosPreparos->total() }} {{ $modosPreparos->total() == 1 ? 'modo de preparo' : 'modos de preparo' }}
                        </div>
                    @else
                        <!-- Estado Vazio -->
                        <div class="text-center py-12">
                            <div class="text-gray-400 mb-4">
                                <svg class="mx-auto h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                            </div>
                            
                            @if(request('search'))
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Nenhum modo de preparo encontrado</h3>
                                <p class="text-gray-500 mb-4">Não encontramos modos de preparo que correspondam à sua busca por "{{ request('search') }}".</p>
                                <div class="flex justify-center space-x-4">
                                    <a href="{{ route('modos-preparo.index') }}" 
                                       class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                        Ver Todos
                                    </a>
                                    <a href="{{ route('modos-preparo.create') }}" 
                                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                        Novo Modo de Preparo
                                    </a>
                                </div>
                            @else
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Nenhum modo de preparo cadastrado</h3>
                                <p class="text-gray-500 mb-4">Comece criando seu primeiro modo de preparo para classificar os insumos.</p>
                                <a href="{{ route('modos-preparo.create') }}" 
                                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                    Criar Primeiro Modo de Preparo
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- Informações Adicionais -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="text-sm font-medium text-blue-800 mb-2">💡 Sobre os Modos de Preparo</h3>
                <div class="text-sm text-blue-700">
                    <p class="mb-2">
                        Os modos de preparo permitem classificar como os insumos devem ser utilizados nos coqueteis. 
                        Exemplos: <strong>Temperatura</strong> (Gelado, Temperatura Ambiente, Aquecido), <strong>Preparo</strong> (Batido, Mexido, Direto), 
                        <strong>Guarnição</strong> (Com Limão, Com Cereja, Sem Guarnição).
                    </p>
                    <p>
                        Cada modo de preparo pode ter múltiplas opções, e um insumo pode ter vários modos de preparo diferentes.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>