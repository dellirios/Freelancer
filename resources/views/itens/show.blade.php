<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detalhes do Insumo: ') . $item->nome }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('itens.edit', $item) }}" 
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Editar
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
            <!-- Mensagens de Sucesso -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Informações Básicas -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-6">Informações Básicas</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nome -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nome do Insumo
                                </label>
                                <p class="text-lg font-semibold text-gray-900">{{ $item->nome }}</p>
                            </div>

                            <!-- Categoria -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Categoria
                                </label>
                                <p class="text-lg font-semibold text-gray-900">
                                    <a href="{{ route('categorias.show', $item->categoria) }}" 
                                       class="text-blue-600 hover:text-blue-800 hover:underline">
                                        {{ $item->categoria->nome }}
                                    </a>
                                </p>
                            </div>

                            <!-- Unidade de Medida -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Unidade de Medida
                                </label>
                                <p class="text-lg font-semibold text-gray-900">
                                    {{ $item->unidade_medida }}
                                    @switch($item->unidade_medida)
                                        @case('ml')
                                            (mililitros)
                                            @break
                                        @case('g')
                                            (gramas)
                                            @break
                                        @case('kg')
                                            (quilogramas)
                                            @break
                                        @case('l')
                                            (litros)
                                            @break
                                        @default
                                            
                                    @endswitch
                                </p>
                            </div>

                            <!-- Custo por Unidade -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Custo por Unidade
                                </label>
                                <p class="text-lg font-semibold text-green-600">
                                    R$ {{ number_format($item->custo_por_unidade, 2, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Modos de Preparo -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-6">Modos de Preparo</h3>
                        
                        @if($item->modosPreparoOpcoes && $item->modosPreparoOpcoes->count() > 0)
                            <div class="space-y-4">
                                @php
                                    $modosPreparoAgrupados = $item->modosPreparoOpcoes->groupBy('modoPreparo.nome');
                                @endphp
                                
                                @foreach($modosPreparoAgrupados as $nomeModoPreparo => $opcoes)
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <h4 class="font-medium text-gray-900 mb-3">{{ $nomeModoPreparo }}</h4>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($opcoes as $opcao)
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                                    {{ $opcao->opcao }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 bg-gray-50 rounded-lg">
                                <div class="text-gray-400 mb-2">
                                    <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                </div>
                                <p class="text-gray-500 mb-2">Nenhum modo de preparo definido para este item.</p>
                                <a href="{{ route('itens.edit', $item) }}" 
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    Adicionar modos de preparo
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Uso em Coquetéis -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-6">Uso em Coquetéis</h3>
                        
                        @if($item->coqueteis->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($item->coqueteis as $coquetel)
                                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                        <h4 class="font-medium text-gray-900 mb-2">
                                            <a href="{{ route('coqueteis.show', $coquetel) }}" 
                                               class="text-blue-600 hover:text-blue-800 hover:underline">
                                                {{ $coquetel->nome }}
                                            </a>
                                        </h4>
                                        <p class="text-sm text-gray-600 mb-2">{{ $coquetel->descricao }}</p>
                                        <div class="text-xs text-gray-500">
                                            <span class="font-medium">Quantidade:</span> 
                                            {{ $coquetel->pivot->quantidade }} {{ $item->unidade_medida }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 bg-gray-50 rounded-lg">
                                <div class="text-gray-400 mb-2">
                                    <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                </div>
                                <p class="text-gray-500 mb-2">Este insumo ainda não é utilizado em nenhum coquetel.</p>
                                <a href="{{ route('coqueteis.create') }}" 
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    Criar novo coquetel
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Informações de Auditoria -->
                    <div class="mb-8 bg-gray-50 rounded-lg p-4">
                        <h3 class="text-sm font-medium text-gray-700 mb-4">Informações do Sistema</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600">
                            <div>
                                <span class="font-medium">ID:</span> 
                                #{{ $item->id }}
                            </div>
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

                    <!-- Ações -->
                    <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                        <a href="{{ route('itens.index') }}" 
                           class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            ← Voltar à Lista
                        </a>
                        
                        <div class="flex space-x-3">
                            <a href="{{ route('itens.edit', $item) }}" 
                               class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Editar Insumo
                            </a>
                            
                            <form action="{{ route('itens.destroy', $item) }}" 
                                  method="POST" 
                                  class="inline"
                                  onsubmit="return confirmarExclusao('{{ $item->nome }}', {{ $item->coqueteis->count() }}, '{{ $item->coqueteis->take(3)->pluck('nome')->implode(', ') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                    Excluir
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmarExclusao(nomeItem, quantidadeCoqueteis, nomesCoqueteis) {
            const coqueteisArray = nomesCoqueteis ? nomesCoqueteis.split(', ') : [];
            
            return showDeleteConfirmation(nomeItem, coqueteisArray, quantidadeCoqueteis)
                .then((result) => {
                    return result.isConfirmed;
                });
        }
    </script>
</x-app-layout>