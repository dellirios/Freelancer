<x-app-layout>
    {{-- Header com ações --}}
    <div class="bg-white shadow-sm border-b border-gray-200 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Relatório de Itens para Reposição</h1>
                    <p class="text-sm text-gray-600 mt-1">Selecione um evento para gerar o relatório</p>
                </div>
                <div id="report-actions" class="flex gap-3" style="display: none;">
                    <button onclick="imprimirRelatorio()"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                            aria-label="Imprimir Relatório">
                        <i class="fas fa-print mr-2"></i>
                        Imprimir Relatório
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        {{-- Seleção de Evento --}}
        <div id="event-selector" class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6 no-print">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Selecionar Evento</h2>
                
                {{-- Filtros --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label for="search-input" class="block text-sm font-medium text-gray-700 mb-2">
                            Buscar evento
                        </label>
                        <div class="relative">
                            <input type="text" 
                                   id="search-input" 
                                   placeholder="Digite o nome do evento..."
                                   class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   aria-describedby="search-help">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-400"></i>
                            </div>
                        </div>
                        <p id="search-help" class="text-xs text-gray-500 mt-1">
                            Digite para filtrar eventos por nome
                        </p>
                    </div>
                    
                    <div>
                        <label for="status-filter" class="block text-sm font-medium text-gray-700 mb-2">
                            Status do evento
                        </label>
                        <select id="status-filter" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                aria-describedby="status-help">
                            <option value="">Todos os status</option>
                            <option value="confirmado">Confirmado</option>
                            <option value="pendente">Pendente</option>
                            <option value="realizado">Realizado</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                        <p id="status-help" class="text-xs text-gray-500 mt-1">
                            Filtre eventos por status
                        </p>
                    </div>
                </div>

                {{-- Loading --}}
                <div id="loading-events" class="text-center py-4 hidden">
                    <div class="inline-flex items-center">
                        <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-blue-600 mr-3"></div>
                        <span class="text-gray-600">Carregando eventos...</span>
                    </div>
                </div>

                {{-- Lista de Eventos --}}
                <div id="events-list" 
                     class="space-y-3 max-h-96 overflow-y-auto"
                     role="listbox"
                     aria-label="Lista de eventos disponíveis">
                    {{-- Eventos serão carregados via JavaScript --}}
                </div>
            </div>
        </div>

        {{-- Mensagem Inicial --}}
        <div id="initial-message" class="text-center py-12 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
            <i class="fas fa-clipboard-list text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Selecione um evento</h3>
            <p class="text-gray-600">Escolha um evento da lista acima para gerar o relatório de itens para reposição</p>
        </div>

        {{-- Área do Relatório --}}
        <div id="report-area" class="hidden">
            <div id="report-content" class="bg-white rounded-lg shadow-sm border border-gray-200">
                {{-- Conteúdo do relatório será carregado via AJAX --}}
            </div>
        </div>
    </div>

    {{-- Scripts --}}
    <script>
        let eventosCarregados = [];
        let eventoSelecionado = null;

        /**
         * Carrega lista de eventos via API
         */
        async function carregarEventos() {
            const loadingEl = document.getElementById('loading-events');
            const eventsListEl = document.getElementById('events-list');
            const searchInput = document.getElementById('search-input');
            const statusFilter = document.getElementById('status-filter');

            try {
                loadingEl.classList.remove('hidden');
                eventsListEl.innerHTML = '';

                const params = new URLSearchParams({
                    search: searchInput.value,
                    status: statusFilter.value,
                    limit: 50
                });

                const response = await fetch(`/api/eventos?${params}`);
                const data = await response.json();

                if (data.success) {
                    eventosCarregados = data.eventos;
                    renderizarEventos(data.eventos);
                } else {
                    throw new Error(data.message || 'Erro ao carregar eventos');
                }
            } catch (error) {
                console.error('Erro ao carregar eventos:', error);
                eventsListEl.innerHTML = `
                    <div class="text-center py-8 text-red-500">
                        <i class="fas fa-exclamation-triangle text-4xl mb-3"></i>
                        <p>Erro ao carregar eventos: ${error.message}</p>
                        <button onclick="carregarEventos()" class="mt-3 text-blue-600 hover:text-blue-800 underline">
                            Tentar novamente
                        </button>
                    </div>
                `;
            } finally {
                loadingEl.classList.add('hidden');
            }
        }

        /**
         * Renderiza lista de eventos na interface
         */
        function renderizarEventos(eventos) {
            const eventsListEl = document.getElementById('events-list');
            
            if (eventos.length === 0) {
                eventsListEl.innerHTML = `
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-calendar-times text-4xl mb-3"></i>
                        <p>Nenhum evento encontrado com os filtros aplicados</p>
                    </div>
                `;
                return;
            }

            const eventosHtml = eventos.map((evento, index) => `
                <div class="event-item border border-gray-200 rounded-lg p-4 hover:bg-gray-50 cursor-pointer transition-colors duration-150 focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-blue-500"
                     onclick="selecionarEvento(${evento.id})"
                     onkeydown="handleEventKeydown(event, ${evento.id})"
                     tabindex="0"
                     role="option"
                     aria-selected="false"
                     data-event-id="${evento.id}">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900">${evento.nome}</h4>
                            <div class="text-sm text-gray-600 mt-1">
                                <div class="flex flex-wrap gap-4">
                                    <span><i class="fas fa-calendar mr-1"></i>${evento.data_formatada}</span>
                                    <span><i class="fas fa-users mr-1"></i>${evento.numero_pessoas || evento.numero_participantes || 'N/A'} participantes</span>
                                    <span><i class="fas fa-map-marker-alt mr-1"></i>${evento.local}</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col items-end">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getStatusBadgeClass(evento.status)}">
                                ${evento.status}
                            </span>
                            ${evento.ja_passou ? '<span class="text-xs text-gray-500 mt-1">Evento realizado</span>' : ''}
                        </div>
                    </div>
                </div>
            `).join('');

            eventsListEl.innerHTML = eventosHtml;
        }

        /**
         * Manipula navegação por teclado nos eventos
         */
        function handleEventKeydown(event, eventoId) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                selecionarEvento(eventoId);
            }
        }

        /**
         * Seleciona um evento e carrega seu relatório
         */
        async function selecionarEvento(eventoId) {
            try {
                // Atualizar seleção visual
                document.querySelectorAll('.event-item').forEach(item => {
                    item.classList.remove('bg-blue-50', 'border-blue-300');
                    item.setAttribute('aria-selected', 'false');
                });

                const selectedItem = document.querySelector(`[data-event-id="${eventoId}"]`);
                if (selectedItem) {
                    selectedItem.classList.add('bg-blue-50', 'border-blue-300');
                    selectedItem.setAttribute('aria-selected', 'true');
                }

                eventoSelecionado = eventosCarregados.find(e => e.id === eventoId);
                
                // Carregar relatório
                await carregarRelatorio(eventoId);
                
            } catch (error) {
                console.error('Erro ao selecionar evento:', error);
                alert('Erro ao carregar relatório do evento');
            }
        }

        /**
         * Carrega o relatório do evento selecionado
         */
        async function carregarRelatorio(eventoId) {
            const reportArea = document.getElementById('report-area');
            const reportContent = document.getElementById('report-content');
            const initialMessage = document.getElementById('initial-message');
            const reportActions = document.getElementById('report-actions');

            try {
                reportContent.innerHTML = `
                    <div class="text-center py-8">
                        <div class="inline-flex items-center">
                            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600 mr-3"></div>
                            <span class="text-gray-600">Carregando relatório...</span>
                        </div>
                    </div>
                `;

                initialMessage.classList.add('hidden');
                reportArea.classList.remove('hidden');
                reportActions.style.display = 'flex';

                const response = await fetch(`/relatorios/evento/${eventoId}/itens-reposicao`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }

                const html = await response.text();
                reportContent.innerHTML = html;

            } catch (error) {
                console.error('Erro ao carregar relatório:', error);
                reportContent.innerHTML = `
                    <div class="text-center py-8 text-red-500">
                        <i class="fas fa-exclamation-triangle text-4xl mb-3"></i>
                        <p>Erro ao carregar relatório: ${error.message}</p>
                        <button onclick="carregarRelatorio(${eventoId})" class="mt-3 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                            Tentar novamente
                        </button>
                    </div>
                `;
            }
        }

        /**
         * Retorna classes CSS para badge de status
         */
        function getStatusBadgeClass(status) {
            const classes = {
                'confirmado': 'bg-green-100 text-green-800',
                'pendente': 'bg-yellow-100 text-yellow-800',
                'planejado': 'bg-yellow-100 text-yellow-800',
                'cancelado': 'bg-red-100 text-red-800',
                'realizado': 'bg-blue-100 text-blue-800'
            };
            return classes[status] || 'bg-gray-100 text-gray-800';
        }

        /**
         * Imprime o relatório atual
         */
        function imprimirRelatorio() {
            window.print();
        }

        // Carregar eventos automaticamente ao carregar a página
        document.addEventListener('DOMContentLoaded', function() {
            carregarEventos();
        });

        // Busca em tempo real
        document.getElementById('search-input').addEventListener('input', function() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                carregarEventos();
            }, 500);
        });

        // Filtro de status
        document.getElementById('status-filter').addEventListener('change', function() {
            carregarEventos();
        });
    </script>

    {{-- Estilos para impressão --}}
    <style>
        @media print {
            /* Ocultar elementos que não devem aparecer na impressão */
            .no-print,
            header,
            nav,
            .bg-white.shadow-sm,
            .py-12 > .max-w-7xl > .bg-white.overflow-hidden.shadow-sm.sm\\:rounded-lg.mb-6,
            .flex.flex-col.sm\\:flex-row.justify-between.items-start.sm\\:items-center.gap-4,
            button,
            #event-selector,
            #initial-message {
                display: none !important;
            }
            
            /* Mostrar apenas elementos de impressão */
            .print-only,
            #report-area {
                display: block !important;
                box-shadow: none !important;
            }
            
            /* Configurações gerais de impressão */
            body {
                font-size: 12pt;
                line-height: 1.4;
                margin: 0;
                padding: 0;
                print-color-adjust: exact;
            }
            
            /* Remover margens e paddings desnecessários */
            .py-12 {
                padding-top: 0 !important;
                padding-bottom: 0 !important;
            }
            
            .max-w-7xl {
                max-width: none !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            
            .sm\\:px-6,
            .lg\\:px-8 {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
            
            /* Quebras de página */
            .page-break {
                page-break-before: always;
            }
            
            .no-break {
                page-break-inside: avoid;
            }
            
            /* Bordas para tabelas */
            .border {
                border: 1px solid #e5e7eb !important;
            }
            
            /* Ocultar sombras e efeitos visuais */
            .shadow-sm,
            .shadow,
            .shadow-lg {
                box-shadow: none !important;
            }
            
            /* Ajustar cores para impressão */
            .bg-gray-50,
            .bg-gray-100 {
                background-color: transparent !important;
            }
        }
        
        .event-item:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .event-item:focus {
            outline: none;
        }
    </style>
</x-app-layout>