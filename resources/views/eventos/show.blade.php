<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $evento->nome }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('eventos.edit', $evento) }}" 
                   class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Editar
                </a>
                <a href="{{ route('eventos.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Voltar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Mensagens de Sucesso/Erro -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Informações Principais -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Coluna Esquerda -->
                        <div class="space-y-4">
                            <!-- Data e Hora -->
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Data e Hora</h3>
                                <div class="mt-1 flex items-center text-lg text-gray-900">
                                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $evento->data_evento->format('d/m/Y \\à\\s H:i') }}
                                </div>
                            </div>

                            <!-- Local -->
                            @if($evento->local)
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Local</h3>
                                    <div class="mt-1 flex items-center text-lg text-gray-900">
                                        <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        {{ $evento->local }}
                                    </div>
                                </div>
                            @endif

                            <!-- Número de Participantes -->
                            @if($evento->numero_participantes)
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Participantes</h3>
                                    <div class="mt-1 flex items-center text-lg text-gray-900">
                                        <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                        </svg>
                                        {{ number_format($evento->numero_participantes, 0, ',', '.') }} pessoas
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Coluna Direita -->
                        <div class="space-y-4">
                            <!-- Status -->
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Status</h3>
                                <div class="mt-1">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        @if($evento->status === 'planejado') bg-yellow-100 text-yellow-800
                                        @elseif($evento->status === 'em_andamento') bg-blue-100 text-blue-800
                                        @elseif($evento->status === 'concluido') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <circle cx="10" cy="10" r="3"/>
                                        </svg>
                                        {{ ucfirst(str_replace('_', ' ', $evento->status)) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Orçamento -->
                            @if($evento->orcamento)
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Orçamento</h3>
                                    <div class="mt-1 flex items-center text-lg text-green-600 font-semibold">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                        </svg>
                                        R$ {{ number_format($evento->orcamento, 2, ',', '.') }}
                                    </div>
                                </div>
                            @endif

                            <!-- Data de Criação -->
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Criado em</h3>
                                <div class="mt-1 text-lg text-gray-900">
                                    {{ $evento->created_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Descrição -->
                    @if($evento->descricao)
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-2">Descrição</h3>
                            <div class="text-gray-900 whitespace-pre-line">
                                {{ $evento->descricao }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Coquetéis do Evento -->
            @if($evento->coqueteis->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-semibold text-gray-900">Coquetéis do Evento</h3>
                            <span class="text-sm text-gray-500">{{ $evento->coqueteis->count() }} {{ $evento->coqueteis->count() === 1 ? 'coquetel' : 'coquetéis' }}</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($evento->coqueteis as $coquetel)
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                    <div class="flex justify-between items-start mb-2">
                                        <h4 class="font-medium text-gray-900">{{ $coquetel->nome }}</h4>
                                        <span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded-full">
                                            {{ $coquetel->pivot->quantidade_coquetel }}x
                                        </span>
                                    </div>
                                    
                                    @if($coquetel->descricao)
                                        <p class="text-sm text-gray-600 mb-2">
                                            {{ \Illuminate\Support\Str::limit($coquetel->descricao, 80) }}
                                        </p>
                                    @endif
                                    
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm font-medium text-green-600">
                                            R$ {{ number_format($coquetel->calcularCustoTotal(), 2, ',', '.') }}
                                        </span>
                                        <a href="{{ route('coqueteis.show', $coquetel) }}" 
                                           class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                                            Ver Detalhes
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Custo Total Estimado -->
                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-medium text-gray-900">Custo Total Estimado dos Coquetéis:</span>
                                <span class="text-xl font-bold text-green-600">
                                    R$ {{ number_format($evento->coqueteis->sum(function($coquetel) {
                                        return $coquetel->calcularCustoTotal() * $coquetel->pivot->quantidade_coquetel;
                                    }), 2, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Nenhum coquetel selecionado</h3>
                        <p class="mt-1 text-sm text-gray-500">Adicione coquetéis a este evento editando-o.</p>
                        <div class="mt-6">
                            <a href="{{ route('eventos.edit', $evento) }}" 
                               class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                Editar Evento
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Ações do Evento -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Ações</h3>
                    
                    <div class="flex flex-wrap gap-3">
                        <!-- Editar Evento -->
                        <a href="{{ route('eventos.edit', $evento) }}" 
                           class="inline-flex items-center px-4 py-2 bg-yellow-500 hover:bg-yellow-700 text-white text-sm font-medium rounded-md transition duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Editar Evento
                        </a>

                        <!-- Baixar Estoque (apenas para eventos planejados) -->
                        @if($evento->status === 'planejado' && $evento->coqueteis->count() > 0)
                            <form action="{{ route('eventos.baixar-estoque', $evento) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" 
                                        class="inline-flex items-center px-4 py-2 bg-orange-500 hover:bg-orange-700 text-white text-sm font-medium rounded-md transition duration-200"
                                        onclick="return confirm('Tem certeza que deseja baixar o estoque para este evento? Esta ação não pode ser desfeita.')">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                    </svg>
                                    Baixar Estoque
                                </button>
                            </form>
                        @endif

                        <!-- Excluir Evento -->
                        <form action="{{ route('eventos.destroy', $evento) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="inline-flex items-center px-4 py-2 bg-red-500 hover:bg-red-700 text-white text-sm font-medium rounded-md transition duration-200"
                                    onclick="return confirm('Tem certeza que deseja excluir este evento? Esta ação não pode ser desfeita.')">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Excluir Evento
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>