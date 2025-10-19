<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard de Relatórios') }}
            </h2>
            <div class="text-sm text-gray-600">
                <i class="fas fa-chart-bar mr-2"></i>
                Análises e Relatórios Detalhados
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Estatísticas Gerais -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-blue-500">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-calendar-alt text-blue-500 text-2xl" aria-hidden="true"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total de Eventos</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $totalEventos ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-green-500">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-cocktail text-green-500 text-2xl" aria-hidden="true"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Coquetéis Únicos</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $totalCoqueteis ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-yellow-500">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-yellow-500 text-2xl" aria-hidden="true"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Alertas Ativos</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $alertasAtivos ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-purple-500">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-boxes text-purple-500 text-2xl" aria-hidden="true"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Itens em Estoque</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $itensEstoque ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cards de Relatórios -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6 mb-8">
                <!-- Relatório de Coquetéis Detalhado -->
                <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-cocktail text-indigo-600 text-3xl" aria-hidden="true"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900">Coquetéis Detalhado</h3>
                                    <p class="text-sm text-gray-600">Análise completa de coquetéis por evento</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-sm text-gray-700 mb-2">
                                Visualize informações detalhadas sobre todos os coquetéis utilizados em cada evento, 
                                incluindo quantidades, ingredientes e custos.
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <button onclick="abrirSeletorEvento('coqueteis-detalhado')" 
                                    class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                    aria-label="Gerar relatório de coquetéis detalhado">
                                <i class="fas fa-file-alt mr-2" aria-hidden="true"></i>
                                Gerar Relatório
                            </button>
                            <button onclick="visualizarExemplo('coqueteis-detalhado')" 
                                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
                                    aria-label="Visualizar exemplo do relatório de coquetéis">
                                <i class="fas fa-eye mr-2" aria-hidden="true"></i>
                                Ver Exemplo
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Relatório de Itens Extras -->
                <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-plus-circle text-green-600 text-3xl" aria-hidden="true"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900">Itens Extras</h3>
                                    <p class="text-sm text-gray-600">Controle de itens adicionais por evento</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-sm text-gray-700 mb-2">
                                Acompanhe todos os itens extras solicitados em cada evento, 
                                com quantidades e valores para controle financeiro.
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <button onclick="abrirSeletorEvento('itens-extras')" 
                                    class="flex-1 bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                                    aria-label="Gerar relatório de itens extras">
                                <i class="fas fa-file-alt mr-2" aria-hidden="true"></i>
                                Gerar Relatório
                            </button>
                            <button onclick="visualizarExemplo('itens-extras')" 
                                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
                                    aria-label="Visualizar exemplo do relatório de itens extras">
                                <i class="fas fa-eye mr-2" aria-hidden="true"></i>
                                Ver Exemplo
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Relatório de Itens para Reposição -->
                <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-redo-alt text-orange-600 text-3xl" aria-hidden="true"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900">Itens para Reposição</h3>
                                    <p class="text-sm text-gray-600">Lista de itens que precisam ser repostos</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-sm text-gray-700 mb-2">
                                Identifique rapidamente quais itens precisam ser repostos no estoque 
                                com base no consumo dos eventos realizados.
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <button onclick="abrirSeletorEvento('itens-reposicao')" 
                                    class="flex-1 bg-orange-600 hover:bg-orange-700 text-white font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2"
                                    aria-label="Gerar relatório de itens para reposição">
                                <i class="fas fa-file-alt mr-2" aria-hidden="true"></i>
                                Gerar Relatório
                            </button>
                            <button onclick="visualizarExemplo('itens-reposicao')" 
                                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
                                    aria-label="Visualizar exemplo do relatório de reposição">
                                <i class="fas fa-eye mr-2" aria-hidden="true"></i>
                                Ver Exemplo
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Relatório de Alertas de Estoque -->
                <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle text-red-600 text-3xl" aria-hidden="true"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900">Alertas de Estoque</h3>
                                    <p class="text-sm text-gray-600">Monitoramento de níveis críticos</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-sm text-gray-700 mb-2">
                                Monitore os níveis de estoque e receba alertas sobre itens 
                                com quantidades críticas ou em falta.
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('relatorios.alertas-estoque') }}" 
                               class="flex-1 bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 text-center"
                               aria-label="Visualizar alertas de estoque">
                                <i class="fas fa-file-alt mr-2" aria-hidden="true"></i>
                                Ver Alertas
                            </a>
                            <button onclick="visualizarExemplo('alertas-estoque')" 
                                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
                                    aria-label="Visualizar exemplo dos alertas de estoque">
                                <i class="fas fa-eye mr-2" aria-hidden="true"></i>
                                Ver Exemplo
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Eventos Recentes -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">Eventos Recentes</h3>
                        <a href="{{ route('eventos.index') }}" 
                           class="text-indigo-600 hover:text-indigo-800 text-sm font-medium"
                           aria-label="Ver todos os eventos">
                            Ver todos →
                        </a>
                    </div>

                    @if(isset($eventosRecentes) && $eventosRecentes->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($eventosRecentes as $evento)
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow duration-200">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-medium text-gray-900 truncate">{{ $evento->nome }}</h4>
                                        <span class="text-xs px-2 py-1 rounded-full 
                                            @if($evento->data_evento > now()) bg-blue-100 text-blue-800
                                            @else bg-green-100 text-green-800 @endif">
                                            @if($evento->data_evento > now()) Futuro @else Realizado @endif
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 mb-2">
                                        <i class="fas fa-calendar mr-1" aria-hidden="true"></i>
                                        {{ $evento->data_evento->format('d/m/Y') }}
                                    </p>
                                    <p class="text-sm text-gray-600 mb-3">
                                        <i class="fas fa-users mr-1" aria-hidden="true"></i>
                                        {{ $evento->numero_pessoas }} pessoas
                                    </p>
                                    <div class="flex gap-2">
                                        <button onclick="gerarRelatorioRapido('{{ $evento->id }}', 'coqueteis-detalhado')"
                                                class="flex-1 text-xs bg-indigo-100 hover:bg-indigo-200 text-indigo-700 py-1 px-2 rounded transition duration-150 ease-in-out"
                                                data-evento-id="{{ $evento->id }}"
                                                data-tipo="coqueteis-detalhado"
                                                aria-label="Gerar relatório rápido de coquetéis">
                                            Coquetéis
                                        </button>
                                        <button onclick="gerarRelatorioRapido('{{ $evento->id }}', 'itens-extras')"
                                                class="flex-1 text-xs bg-green-100 hover:bg-green-200 text-green-700 py-1 px-2 rounded transition duration-150 ease-in-out"
                                                data-evento-id="{{ $evento->id }}"
                                                data-tipo="itens-extras"
                                                aria-label="Gerar relatório rápido de itens extras">
                                            Extras
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-calendar-times text-gray-400 text-4xl mb-4" aria-hidden="true"></i>
                            <p class="text-gray-600">Nenhum evento encontrado</p>
                            <a href="{{ route('eventos.create') }}" 
                               class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-md transition duration-150 ease-in-out"
                               aria-label="Criar novo evento">
                                <i class="fas fa-plus mr-2" aria-hidden="true"></i>
                                Criar Primeiro Evento
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Seleção de Evento -->
    <div id="modalSeletorEvento" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 id="modalTitle" class="text-lg font-semibold text-gray-900">Selecionar Evento para Relatório</h3>
                    <button onclick="fecharSeletorEvento()" 
                            class="text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 rounded"
                            aria-label="Fechar modal">
                        <i class="fas fa-times text-xl" aria-hidden="true"></i>
                    </button>
                </div>
                
                <div class="mb-4">
                    <label for="filtroEvento" class="block text-sm font-medium text-gray-700 mb-2">
                        Buscar evento:
                    </label>
                    <input type="text" 
                           id="filtroEvento" 
                           placeholder="Digite o nome do evento..." 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                           onkeyup="filtrarEventos()"
                           aria-describedby="filtroHelp">
                    <p id="filtroHelp" class="mt-1 text-sm text-gray-600">Digite para filtrar os eventos disponíveis</p>
                </div>

                <div id="listaEventos" class="max-h-64 overflow-y-auto border border-gray-200 rounded-md">
                    <!-- Lista de eventos será carregada dinamicamente -->
                </div>

                <div class="flex justify-end mt-6 gap-3">
                    <button onclick="fecharSeletorEvento()" 
                            class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-700 rounded-md transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-gray-500">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts JavaScript -->
    <script>
        let tipoRelatorioSelecionado = '';
        
        /**
         * Abre o modal de seleção de evento para gerar relatório
         * @param {string} tipoRelatorio - Tipo do relatório a ser gerado
         */
        function abrirSeletorEvento(tipoRelatorio) {
            tipoRelatorioSelecionado = tipoRelatorio;
            document.getElementById('modalSeletorEvento').classList.remove('hidden');
            document.getElementById('modalSeletorEvento').setAttribute('aria-hidden', 'false');
            carregarEventos();
            
            // Foco no campo de busca para acessibilidade
            setTimeout(() => {
                document.getElementById('filtroEvento').focus();
            }, 100);
        }
        
        /**
         * Fecha o modal de seleção de evento
         */
        function fecharSeletorEvento() {
            document.getElementById('modalSeletorEvento').classList.add('hidden');
            document.getElementById('modalSeletorEvento').setAttribute('aria-hidden', 'true');
            document.getElementById('filtroEvento').value = '';
            tipoRelatorioSelecionado = '';
        }
        
        /**
         * Carrega a lista de eventos disponíveis
         */
        function carregarEventos() {
            fetch('/api/eventos', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    const listaEventos = document.getElementById('listaEventos');
                    listaEventos.innerHTML = '';
                    
                    // Verificar se a resposta tem a estrutura esperada
                    if (!data.success || !data.eventos) {
                        throw new Error('Estrutura de resposta inválida');
                    }
                    
                    const eventos = data.eventos;
                    
                    if (eventos.length === 0) {
                        listaEventos.innerHTML = `
                            <div class="p-4 text-center text-gray-600">
                                <i class="fas fa-calendar-times text-2xl mb-2" aria-hidden="true"></i>
                                <p>Nenhum evento encontrado</p>
                            </div>
                        `;
                        return;
                    }
                    
                    eventos.forEach(evento => {
                        const eventoElement = document.createElement('div');
                        eventoElement.className = 'p-3 border-b border-gray-200 hover:bg-gray-50 cursor-pointer transition duration-150 ease-in-out evento-item';
                        eventoElement.setAttribute('role', 'button');
                        eventoElement.setAttribute('tabindex', '0');
                        eventoElement.setAttribute('aria-label', `Selecionar evento ${evento.nome}`);
                        eventoElement.onclick = () => selecionarEvento(evento.id);
                        eventoElement.onkeypress = (e) => {
                            if (e.key === 'Enter' || e.key === ' ') {
                                e.preventDefault();
                                selecionarEvento(evento.id);
                            }
                        };
                        
                        const dataEvento = new Date(evento.data_evento);
                        const dataFormatada = dataEvento.toLocaleDateString('pt-BR');
                        
                        eventoElement.innerHTML = `
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="font-medium text-gray-900">${evento.nome}</h4>
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-calendar mr-1" aria-hidden="true"></i>
                                        ${dataFormatada} • ${evento.numero_pessoas} pessoas
                                    </p>
                                </div>
                                <div class="text-indigo-600">
                                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                                </div>
                            </div>
                        `;
                        
                        listaEventos.appendChild(eventoElement);
                    });
                })
                .catch(error => {
                    console.error('Erro ao carregar eventos:', error);
                    document.getElementById('listaEventos').innerHTML = `
                        <div class="p-4 text-center text-red-600">
                            <i class="fas fa-exclamation-triangle text-2xl mb-2" aria-hidden="true"></i>
                            <p>Erro ao carregar eventos</p>
                        </div>
                    `;
                });
        }
        
        /**
         * Filtra os eventos com base no texto digitado
         */
        function filtrarEventos() {
            const filtro = document.getElementById('filtroEvento').value.toLowerCase();
            const eventosItems = document.querySelectorAll('.evento-item');
            
            eventosItems.forEach(item => {
                const nomeEvento = item.querySelector('h4').textContent.toLowerCase();
                if (nomeEvento.includes(filtro)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }
        
        /**
         * Seleciona um evento e gera o relatório
         * @param {number} eventoId - ID do evento selecionado
         */
        function selecionarEvento(eventoId) {
            if (!tipoRelatorioSelecionado) {
                alert('Erro: Tipo de relatório não selecionado');
                return;
            }
            
            const url = `/relatorios/evento/${eventoId}/${tipoRelatorioSelecionado}`;
            window.open(url, '_blank');
            fecharSeletorEvento();
        }
        
        /**
         * Gera relatório rápido para evento específico
         * @param {number} eventoId - ID do evento
         * @param {string} tipoRelatorio - Tipo do relatório
         */
        function gerarRelatorioRapido(eventoId, tipoRelatorio) {
            const url = `/relatorios/evento/${eventoId}/${tipoRelatorio}`;
            window.open(url, '_blank');
        }
        
        /**
         * Visualiza exemplo de relatório
         * @param {string} tipoRelatorio - Tipo do relatório
         */
        function visualizarExemplo(tipoRelatorio) {
            const url = `/relatorios/${tipoRelatorio}/exemplo`;
            window.open(url, '_blank');
        }
        
        /**
         * Função global para seleção de evento via navegação
         * @param {string} tipoRelatorio - Tipo do relatório
         */
        function selecionarEventoParaRelatorio(tipoRelatorio) {
            abrirSeletorEvento(tipoRelatorio);
        }
        
        // Fechar modal com ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                fecharSeletorEvento();
            }
        });
        
        // Fechar modal clicando fora
        document.getElementById('modalSeletorEvento').addEventListener('click', function(e) {
            if (e.target === this) {
                fecharSeletorEvento();
            }
        });
    </script>
</x-app-layout>