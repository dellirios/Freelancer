<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Relatório de Alertas de Estoque') }}
            </h2>
            <div id="report-actions" class="flex space-x-3" style="display: none;">
                <button onclick="imprimirRelatorio()"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors duration-200 no-print"
                        aria-label="Imprimir Relatório">
                    <i class="fas fa-print mr-2"></i>Imprimir Relatório
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Seleção de Evento --}}
            <div id="event-selector" class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Selecionar Evento</h3>
                    
                    {{-- Filtros de Busca --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label for="search-input" class="block text-sm font-medium text-gray-700 mb-2">
                                Buscar evento
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       id="search-input" 
                                       placeholder="Digite o nome do evento..."
                                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                       aria-label="Campo de busca de eventos">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <label for="status-filter" class="block text-sm font-medium text-gray-700 mb-2">
                                Status do evento
                            </label>
                            <select id="status-filter" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                    aria-label="Filtro de status do evento">
                                <option value="">Todos os status</option>
                                <option value="confirmado">Confirmado</option>
                                <option value="pendente">Pendente</option>
                                <option value="realizado">Realizado</option>
                                <option value="cancelado">Cancelado</option>
                            </select>
                        </div>
                    </div>

                    {{-- Loading State --}}
                    <div id="loading-events" class="text-center py-8 hidden">
                        <div class="inline-flex items-center">
                            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600 mr-3"></div>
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
            <div id="initial-message" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-12 text-center">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 mb-4">
                        <i class="fas fa-exclamation-triangle text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Selecione um evento</h3>
                    <p class="text-gray-500">
                        Escolha um evento da lista acima para visualizar os alertas de estoque correspondentes.
                    </p>
                </div>
            </div>

            {{-- Área do Relatório --}}
            <div id="report-area" class="bg-white overflow-hidden shadow-sm sm:rounded-lg hidden">
                <div id="report-content">
                    {{-- Conteúdo do relatório será carregado via AJAX --}}
                </div>
            </div>
        </div>
    </div>

    <script>
        /**
         * Carrega a lista de eventos disponíveis
         */
        async function carregarEventos() {
            const loadingElement = document.getElementById('loading-events');
            const eventsListElement = document.getElementById('events-list');
            
            try {
                loadingElement.classList.remove('hidden');
                
                const response = await fetch('/api/eventos');
                const data = await response.json();
                
                // Verificar se a resposta tem a estrutura esperada
                if (!data.success || !data.eventos) {
                    throw new Error('Estrutura de resposta inválida');
                }
                
                const eventos = data.eventos;
                
                eventsListElement.innerHTML = '';
                
                if (eventos.length === 0) {
                    eventsListElement.innerHTML = `
                        <div class="text-center py-8 text-gray-500">
                            <i class="fas fa-calendar-times text-4xl mb-4"></i>
                            <p>Nenhum evento encontrado</p>
                        </div>
                    `;
                    return;
                }
                
                eventos.forEach((evento, index) => {
                    const eventoElement = document.createElement('div');
                    eventoElement.className = 'event-item p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-blue-50 hover:border-blue-300 transition-colors duration-150';
                    eventoElement.setAttribute('role', 'option');
                    eventoElement.setAttribute('tabindex', '0');
                    eventoElement.setAttribute('data-evento-id', evento.id);
                    eventoElement.setAttribute('aria-label', `Evento ${evento.nome}, data ${evento.data_evento_formatada}`);
                    
                    eventoElement.innerHTML = `
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900">${evento.nome}</h4>
                                <p class="text-sm text-gray-600 mt-1">
                                    <i class="fas fa-calendar-alt mr-1"></i>
                                    ${evento.data_evento_formatada}
                                </p>
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-map-marker-alt mr-1"></i>
                                    ${evento.local || 'Local não definido'}
                                </p>
                            </div>
                            <div class="ml-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getStatusClass(evento.status)}">
                                    ${evento.status}
                                </span>
                            </div>
                        </div>
                    `;
                    
                    eventoElement.addEventListener('click', () => selecionarEvento(evento.id, evento.nome));
                    eventoElement.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            selecionarEvento(evento.id, evento.nome);
                        }
                    });
                    
                    eventsListElement.appendChild(eventoElement);
                });
                
                // Configurar navegação por teclado
                configurarNavegacaoTeclado();
                
            } catch (error) {
                console.error('Erro ao carregar eventos:', error);
                eventsListElement.innerHTML = `
                    <div class="text-center py-8 text-red-500">
                        <i class="fas fa-exclamation-triangle text-4xl mb-4"></i>
                        <p>Erro ao carregar eventos. Tente novamente.</p>
                    </div>
                `;
            } finally {
                loadingElement.classList.add('hidden');
            }
        }

        /**
         * Retorna a classe CSS para o status do evento
         */
        function getStatusClass(status) {
            const classes = {
                'confirmado': 'bg-green-100 text-green-800',
                'pendente': 'bg-yellow-100 text-yellow-800',
                'realizado': 'bg-blue-100 text-blue-800',
                'cancelado': 'bg-red-100 text-red-800'
            };
            return classes[status] || 'bg-gray-100 text-gray-800';
        }

        /**
         * Configura navegação por teclado na lista de eventos
         */
        function configurarNavegacaoTeclado() {
            const eventItems = document.querySelectorAll('.event-item');
            
            eventItems.forEach((item, index) => {
                item.addEventListener('keydown', (e) => {
                    let nextIndex;
                    
                    switch(e.key) {
                        case 'ArrowDown':
                            e.preventDefault();
                            nextIndex = (index + 1) % eventItems.length;
                            eventItems[nextIndex].focus();
                            break;
                        case 'ArrowUp':
                            e.preventDefault();
                            nextIndex = (index - 1 + eventItems.length) % eventItems.length;
                            eventItems[nextIndex].focus();
                            break;
                    }
                });
            });
        }

        /**
         * Seleciona um evento e carrega seu relatório
         */
        async function selecionarEvento(eventoId, eventoNome) {
            const initialMessage = document.getElementById('initial-message');
            const reportArea = document.getElementById('report-area');
            const reportContent = document.getElementById('report-content');
            const reportActions = document.getElementById('report-actions');
            
            // Atualizar seleção visual
            document.querySelectorAll('.event-item').forEach(item => {
                item.classList.remove('bg-blue-100', 'border-blue-500');
            });
            
            const selectedItem = document.querySelector(`[data-evento-id="${eventoId}"]`);
            if (selectedItem) {
                selectedItem.classList.add('bg-blue-100', 'border-blue-500');
            }
            
            // Mostrar loading
            initialMessage.classList.add('hidden');
            reportArea.classList.remove('hidden');
            reportContent.innerHTML = `
                <div class="p-12 text-center">
                    <div class="inline-flex items-center">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mr-3"></div>
                        <span class="text-gray-600">Carregando relatório de alertas de estoque...</span>
                    </div>
                </div>
            `;
            
            try {
                const response = await fetch(`/relatorios/alertas-estoque?evento_id=${eventoId}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                if (!response.ok) {
                    throw new Error('Erro ao carregar relatório');
                }
                
                const html = await response.text();
                reportContent.innerHTML = html;
                reportActions.style.display = 'flex';
                
            } catch (error) {
                console.error('Erro ao carregar relatório:', error);
                reportContent.innerHTML = `
                    <div class="p-12 text-center">
                        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4">
                            <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Erro ao carregar relatório</h3>
                        <p class="text-gray-500 mb-4">
                            Não foi possível carregar o relatório de alertas de estoque para este evento.
                        </p>
                        <button onclick="selecionarEvento(${eventoId}, '${eventoNome}')" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md">
                            <i class="fas fa-redo mr-2"></i>
                            Tentar novamente
                        </button>
                    </div>
                `;
            }
        }

        /**
         * Imprime o relatório atual
         */
        function imprimirRelatorio() {
            window.print();
        }

        /**
         * Filtra eventos com base na busca e status
         */
        function filtrarEventos() {
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            const statusFilter = document.getElementById('status-filter').value;
            const eventItems = document.querySelectorAll('.event-item');
            
            eventItems.forEach(item => {
                const eventoNome = item.querySelector('h4').textContent.toLowerCase();
                const eventoStatus = item.querySelector('.inline-flex').textContent.toLowerCase().trim();
                
                const matchesSearch = eventoNome.includes(searchTerm);
                const matchesStatus = !statusFilter || eventoStatus === statusFilter;
                
                if (matchesSearch && matchesStatus) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            carregarEventos();
            
            // Configurar filtros
            document.getElementById('search-input').addEventListener('input', filtrarEventos);
            document.getElementById('status-filter').addEventListener('change', filtrarEventos);
        });
    </script>

    <style>
        @media print {
            /* Ocultar elementos que não devem aparecer na impressão */
            .no-print,
            header,
            nav,
            .bg-white.shadow-sm,
            .py-12 > .max-w-7xl > .bg-white.overflow-hidden.shadow-sm.sm\\:rounded-lg.mb-6,
            .flex.justify-between.items-center,
            button,
            #event-selector,
            #initial-message {
                display: none !important;
            }
            
            /* Mostrar apenas elementos de impressão */
            .print-only {
                display: block !important;
            }
            
            /* Configurações gerais de impressão */
            body {
                font-size: 12pt;
                line-height: 1.4;
                margin: 0;
                padding: 0;
            }
            
            /* Remover margens e paddings desnecessários */
            .py-6 {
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
            
            /* Classes específicas de impressão */
            .print\\:text-sm {
                font-size: 0.875rem;
            }
            
            .print\\:mb-2 {
                margin-bottom: 0.5rem;
            }
            
            .print\\:mb-4 {
                margin-bottom: 1rem;
            }
        }
            
            .print\\:mb-6 {
                margin-bottom: 1.5rem;
            }
            
            .print\\:p-4 {
                padding: 1rem;
            }
            
            .print\\:text-xs {
                font-size: 0.75rem;
            }
            
            table {
                page-break-inside: avoid;
            }
            
            .page-break {
                page-break-before: always;
            }
        }
        
        .event-item:focus {
            outline: 2px solid #3B82F6;
            outline-offset: 2px;
        }
        
        .animate-spin {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</x-app-layout>