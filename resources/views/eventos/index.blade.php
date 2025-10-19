<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Eventos') }}
            </h2>
            <a href="{{ route('eventos.create') }}" 
               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                Novo Evento
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Mensagens de Sucesso/Erro -->
            @if(session('success'))
                <x-alert type="success" :message="session('success')" class="mb-4" />
            @endif

            @if(session('error'))
                <x-alert type="error" :message="session('error')" class="mb-4" />
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($eventos->count() > 0)
                        <!-- Grid de Eventos -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="eventos-grid">
                            @foreach($eventos as $evento)
                                <x-card data-evento-id="{{ $evento->id }}">
                                    <div class="p-6">
                                        <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                            {{ $evento->nome }}
                                        </h3>
                                        
                                        @if($evento->descricao)
                                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                                {{ \Illuminate\Support\Str::limit($evento->descricao, 120) }}
                                            </p>
                                        @endif

                                        <!-- Data e Local -->
                                        <div class="mb-4 space-y-2">
                                            <div class="flex items-center text-sm text-gray-600">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                {{ $evento->data_evento->format('d/m/Y H:i') }}
                                            </div>
                                            @if($evento->local)
                                                <div class="flex items-center text-sm text-gray-600">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    </svg>
                                                    {{ \Illuminate\Support\Str::limit($evento->local, 30) }}
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Coquetéis -->
                                        @if($evento->coqueteis->count() > 0)
                                            <div class="mb-4">
                                                <p class="text-xs text-gray-500 mb-1">Coquetéis:</p>
                                                <div class="flex flex-wrap gap-1">
                                                    @foreach($evento->coqueteis->take(3) as $coquetel)
                                                        <span class="inline-block bg-purple-100 text-purple-700 text-xs px-2 py-1 rounded">
                                                            {{ $coquetel->nome }}
                                                        </span>
                                                    @endforeach
                                                    @if($evento->coqueteis->count() > 3)
                                                        <span class="inline-block bg-purple-200 text-purple-600 text-xs px-2 py-1 rounded">
                                                            +{{ $evento->coqueteis->count() - 3 }} mais
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        <!-- Status e Participantes -->
                                        <div class="mb-4 flex justify-between items-center">
                                            <div>
                                                <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full 
                                                    @if($evento->status === 'planejado') bg-yellow-100 text-yellow-800
                                                    @elseif($evento->status === 'em_andamento') bg-blue-100 text-blue-800
                                                    @elseif($evento->status === 'concluido') bg-green-100 text-green-800
                                                    @else bg-gray-100 text-gray-800 @endif">
                                                    {{ ucfirst(str_replace('_', ' ', $evento->status)) }}
                                                </span>
                                            </div>
                                            @if($evento->numero_participantes)
                                                <div class="text-sm text-gray-600">
                                                    {{ $evento->numero_participantes }} participantes
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Ações -->
                                        <div class="flex justify-between items-center">
                                            <a href="{{ route('eventos.show', $evento) }}" 
                                               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                Ver Detalhes
                                            </a>
                                            
                                            <div class="flex space-x-2">
                                                <a href="{{ route('eventos.edit', $evento) }}" 
                                                   class="text-yellow-600 hover:text-yellow-800 text-sm">
                                                    Editar
                                                </a>
                                                
                                                <form action="{{ route('eventos.destroy', $evento) }}" 
                                                      method="POST" 
                                                      class="inline"
                                                      onsubmit="return confirm('Tem certeza que deseja excluir este evento?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="text-red-600 hover:text-red-800 text-sm">
                                                        Excluir
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </x-card>
                            @endforeach
                        </div>

                        <!-- Paginação -->
                        <div class="mt-6">
                            {{ $eventos->links() }}
                        </div>
                    @else
                        <!-- Estado Vazio -->
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Nenhum evento cadastrado</h3>
                            <p class="mt-1 text-sm text-gray-500">Comece criando seu primeiro evento.</p>
                            <div class="mt-6">
                                <a href="{{ route('eventos.create') }}" 
                                   class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Criar Evento
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Script para atualização em tempo real -->
    <script>
        /**
         * Sistema de atualização em tempo real dos eventos
         * Verifica periodicamente por novos eventos ou alterações
         */
        class EventosRealTime {
            constructor() {
                this.intervalId = null;
                this.lastUpdate = new Date().toISOString();
                this.updateInterval = 30000; // 30 segundos
                this.isUpdating = false;
                
                this.init();
            }
            
            /**
             * Inicializa o sistema de atualização em tempo real
             */
            init() {
                this.startPolling();
                this.setupEventListeners();
            }
            
            /**
             * Inicia o polling para verificar atualizações
             */
            startPolling() {
                this.intervalId = setInterval(() => {
                    this.checkForUpdates();
                }, this.updateInterval);
            }
            
            /**
             * Para o polling
             */
            stopPolling() {
                if (this.intervalId) {
                    clearInterval(this.intervalId);
                    this.intervalId = null;
                }
            }
            
            /**
             * Verifica se há atualizações nos eventos
             */
            async checkForUpdates() {
                if (this.isUpdating) return;
                
                this.isUpdating = true;
                
                try {
                    const response = await fetch(`/eventos/check-updates?since=${this.lastUpdate}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    
                    if (response.ok) {
                        const data = await response.json();
                        
                        if (data.hasUpdates) {
                            this.updateEventsList(data.eventos);
                            this.lastUpdate = data.timestamp;
                        }
                    }
                } catch (error) {
                    console.error('Erro ao verificar atualizações:', error);
                } finally {
                    this.isUpdating = false;
                }
            }
            
            /**
             * Atualiza a lista de eventos na interface
             * @param {Array} eventos - Lista de eventos atualizados
             */
            updateEventsList(eventos) {
                const grid = document.getElementById('eventos-grid');
                if (!grid) return;
                
                // Implementar lógica de atualização da interface
                // Por enquanto, apenas recarrega a página
                window.location.reload();
            }
            
            /**
             * Configura os event listeners
             */
            setupEventListeners() {
                // Para o polling quando a aba não está ativa
                document.addEventListener('visibilitychange', () => {
                    if (document.hidden) {
                        this.stopPolling();
                    } else {
                        this.startPolling();
                    }
                });
                
                // Para o polling quando a janela perde o foco
                window.addEventListener('blur', () => {
                    this.stopPolling();
                });
                
                window.addEventListener('focus', () => {
                    this.startPolling();
                });
            }
        }
        
        // Inicializa o sistema quando a página carrega
        document.addEventListener('DOMContentLoaded', () => {
            new EventosRealTime();
        });
    </script>
</x-app-layout>