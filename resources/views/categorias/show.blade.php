<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Categoria: ') . $categoria->nome }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('categorias.edit', $categoria) }}" 
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Editar
                </a>
                <a href="{{ route('categorias.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Voltar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <!-- Mensagens de Sucesso -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Informações da Categoria -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-6">Informações da Categoria</h3>
                            
                            <!-- Nome -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nome
                                </label>
                                <p class="text-lg font-semibold text-gray-900">{{ $categoria->nome }}</p>
                            </div>

                            <!-- Descrição -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Descrição
                                </label>
                                @if($categoria->descricao)
                                    <p class="text-gray-900">{{ $categoria->descricao }}</p>
                                @else
                                    <p class="text-gray-500 italic">Nenhuma descrição fornecida</p>
                                @endif
                            </div>

                            <!-- Estatísticas -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Estatísticas
                                </label>
                                <div class="space-y-2">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Total de insumos:</span>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $categoria->itens->count() }}
                                        </span>
                                    </div>
                                    @if($categoria->itens->count() > 0)
                                        <div class="flex justify-between items-center">
                                            <span class="text-sm text-gray-600">Custo médio:</span>
                                            <span class="text-sm font-medium text-green-600">
                                                R$ {{ number_format($categoria->itens->avg('custo_por_unidade'), 2, ',', '.') }}
                                            </span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-sm text-gray-600">Custo total:</span>
                                            <span class="text-sm font-medium text-green-600">
                                                R$ {{ number_format($categoria->itens->sum('custo_por_unidade'), 2, ',', '.') }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Informações de Auditoria -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-sm font-medium text-gray-700 mb-3">Informações do Sistema</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <div>
                                        <span class="font-medium">ID:</span> #{{ $categoria->id }}
                                    </div>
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

                            <!-- Ações -->
                            <div class="mt-6 flex flex-col space-y-3">
                                <a href="{{ route('categorias.edit', $categoria) }}" 
                                   class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Editar Categoria
                                </a>
                                
                                @if($categoria->itens->count() == 0)
                                    <form action="{{ route('categorias.destroy', $categoria) }}" 
                                          method="POST" 
                                          class="w-full"
                                          onsubmit="return confirm('Tem certeza que deseja excluir esta categoria? Esta ação não pode ser desfeita.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                            Excluir Categoria
                                        </button>
                                    </form>
                                @else
                                    <div class="text-center">
                                        <span class="text-xs text-gray-500">
                                            Não é possível excluir categoria com insumos vinculados
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista de Insumos -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-lg font-semibold text-gray-800">
                                    Insumos desta Categoria ({{ $categoria->itens->count() }})
                                </h3>
                                <a href="{{ route('itens.create', ['categoria' => $categoria->id]) }}" 
                                   class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                    Novo Insumo
                                </a>
                            </div>

                            @if($categoria->itens->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    Nome
                                                </th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    Unidade
                                                </th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    Custo
                                                </th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    Coquetéis
                                                </th>
                                                <th scope="col" class="relative px-6 py-3">
                                                    <span class="sr-only">Ações</span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($categoria->itens as $item)
                                                <tr class="hover:bg-gray-50">
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <div class="text-sm font-medium text-gray-900">
                                                            <a href="{{ route('itens.show', $item) }}" 
                                                               class="text-blue-600 hover:text-blue-900 hover:underline">
                                                                {{ $item->nome }}
                                                            </a>
                                                        </div>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        {{ $item->unidade_medida }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-600">
                                                        R$ {{ number_format($item->custo_por_unidade, 2, ',', '.') }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                            {{ $item->coqueteis->count() }}
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                        <div class="flex justify-end space-x-2">
                                                            <a href="{{ route('itens.show', $item) }}" 
                                                               class="text-blue-600 hover:text-blue-900 font-medium">
                                                                Ver
                                                            </a>
                                                            <a href="{{ route('itens.edit', $item) }}" 
                                                               class="text-indigo-600 hover:text-indigo-900 font-medium">
                                                                Editar
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <!-- Estado Vazio -->
                                <div class="text-center py-12">
                                    <div class="text-gray-400 mb-4">
                                        <svg class="mx-auto h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                    </div>
                                    <h4 class="text-lg font-medium text-gray-900 mb-2">Nenhum insumo cadastrado</h4>
                                    <p class="text-gray-500 mb-4">Esta categoria ainda não possui insumos vinculados.</p>
                                    <a href="{{ route('itens.create', ['categoria' => $categoria->id]) }}" 
                                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                                        Criar Primeiro Insumo
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>