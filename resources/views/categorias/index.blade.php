<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Categorias de Insumos') }}
            </h2>
            <a href="{{ route('categorias.create') }}" 
               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                Nova Categoria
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
                        <form method="GET" action="{{ route('categorias.index') }}" class="flex flex-col md:flex-row gap-4">
                            <div class="flex-1">
                                <input type="text" 
                                       name="search" 
                                       value="{{ request('search') }}"
                                       placeholder="Buscar por nome da categoria..."
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" 
                                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    Buscar
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('categorias.index') }}" 
                                       class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500">
                                        Limpar
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>

                    @if($categorias->count() > 0)
                        <!-- Tabela de Categorias -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Nome
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Descrição
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Insumos
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Criado em
                                        </th>
                                        <th scope="col" class="relative px-6 py-3">
                                            <span class="sr-only">Ações</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($categorias as $categoria)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    <a href="{{ route('categorias.show', $categoria) }}" 
                                                       class="text-blue-600 hover:text-blue-900 hover:underline">
                                                        {{ $categoria->nome }}
                                                    </a>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-900">
                                                    {{ \Illuminate\Support\Str::limit($categoria->descricao ?? 'Sem descrição', 50) }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        {{ $categoria->itens_count }} {{ $categoria->itens_count == 1 ? 'insumo' : 'insumos' }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $categoria->created_at->format('d/m/Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <div class="flex justify-end space-x-2">
                                                    <a href="{{ route('categorias.show', $categoria) }}" 
                                                       class="text-blue-600 hover:text-blue-900 font-medium"
                                                       title="Ver detalhes">
                                                        Ver
                                                    </a>
                                                    <a href="{{ route('categorias.edit', $categoria) }}" 
                                                       class="text-indigo-600 hover:text-indigo-900 font-medium"
                                                       title="Editar categoria">
                                                        Editar
                                                    </a>
                                                    @if($categoria->itens_count == 0)
                                                        <form action="{{ route('categorias.destroy', $categoria) }}" 
                                                              method="POST" 
                                                              class="inline"
                                                              onsubmit="return confirm('Tem certeza que deseja excluir esta categoria?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    class="text-red-600 hover:text-red-900 font-medium"
                                                                    title="Excluir categoria">
                                                                Excluir
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="text-gray-400 font-medium" 
                                                              title="Não é possível excluir categoria com insumos">
                                                            Excluir
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Paginação -->
                        @if($categorias->hasPages())
                            <div class="mt-6">
                                {{ $categorias->appends(request()->query())->links() }}
                            </div>
                        @endif

                        <!-- Resumo -->
                        <div class="mt-6 text-sm text-gray-600">
                            Mostrando {{ $categorias->firstItem() }} a {{ $categorias->lastItem() }} 
                            de {{ $categorias->total() }} {{ $categorias->total() == 1 ? 'categoria' : 'categorias' }}
                        </div>
                    @else
                        <!-- Estado Vazio -->
                        <div class="text-center py-12">
                            <div class="text-gray-400 mb-4">
                                <svg class="mx-auto h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                            </div>
                            
                            @if(request('search'))
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Nenhuma categoria encontrada</h3>
                                <p class="text-gray-500 mb-4">Não encontramos categorias que correspondam à sua busca por "{{ request('search') }}".</p>
                                <div class="flex justify-center space-x-4">
                                    <a href="{{ route('categorias.index') }}" 
                                       class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                        Ver Todas
                                    </a>
                                    <a href="{{ route('categorias.create') }}" 
                                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                        Nova Categoria
                                    </a>
                                </div>
                            @else
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Nenhuma categoria cadastrada</h3>
                                <p class="text-gray-500 mb-4">Comece criando sua primeira categoria de insumos.</p>
                                <a href="{{ route('categorias.create') }}" 
                                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                    Criar Primeira Categoria
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>