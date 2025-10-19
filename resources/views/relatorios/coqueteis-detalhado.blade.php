<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Relatório de Coquetéis Detalhado') }}
            </h2>
            <div class="flex flex-wrap gap-2">
                <button onclick="imprimirRelatorio()"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors duration-200 no-print"
                        aria-label="Imprimir Relatório">
                    <i class="fas fa-print mr-2"></i>Imprimir Relatório
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(!isset($evento))
            <!-- Seleção de Evento -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 no-print">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Selecionar Evento</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Campo de busca -->
                        <div class="md:col-span-2">
                            <label for="evento-search" class="block text-sm font-medium text-gray-700 mb-2">
                                Buscar Evento
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       id="evento-search" 
                                       placeholder="Digite o nome do evento ou local..."
                                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                       aria-describedby="search-help">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                            </div>
                            <p id="search-help" class="mt-1 text-sm text-gray-500">
                                Digite para filtrar eventos por nome ou local
                            </p>
                        </div>

                        <!-- Filtro por status -->
                        <div>
                            <label for="status-filter" class="block text-sm font-medium text-gray-700 mb-2">
                                Status do Evento
                            </label>
                            <select id="status-filter" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Todos os Status</option>
                                <option value="planejado">Planejado</option>
                                <option value="em_andamento">Em Andamento</option>
                                <option value="concluido">Concluído</option>
                                <option value="cancelado">Cancelado</option>
                            </select>
                        </div>
                    </div>

                    <!-- Lista de eventos -->
                    <div class="mt-6">
                        <div id="eventos-loading" class="text-center py-4 hidden">
                            <i class="fas fa-spinner fa-spin text-blue-500 text-2xl"></i>
                            <p class="mt-2 text-gray-600">Carregando eventos...</p>
                        </div>

                        <div id="eventos-lista" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <!-- Eventos serão carregados aqui via JavaScript -->
                        </div>

                        <div id="eventos-empty" class="text-center py-8 hidden">
                            <i class="fas fa-calendar-times text-gray-400 text-4xl mb-4"></i>
                            <p class="text-gray-600">Nenhum evento encontrado com os filtros aplicados.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mensagem inicial -->
            <div id="selecione-evento" class="bg-white overflow-hidden shadow-sm sm:rounded-lg no-print">
                <div class="p-6 bg-white text-center">
                    <i class="fas fa-mouse-pointer text-gray-400 text-4xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Selecione um Evento</h3>
                    <p class="text-gray-600">Escolha um evento acima para visualizar o relatório detalhado de coquetéis.</p>
                </div>
            </div>

            <!-- Área do Relatório -->
            <div id="relatorio-container" class="bg-white overflow-hidden shadow-sm sm:rounded-lg hidden">
                <div class="p-6 bg-white">
                    <div id="relatorio-content">
                        <!-- Conteúdo do relatório será carregado aqui -->
                    </div>
                </div>
            </div>
            @else
            <!-- Relatório com evento selecionado -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @include('relatorios.partials.coqueteis-detalhado-content', [
                        'evento' => $evento,
                        'coqueteisDetalhados' => $coqueteisDetalhados
                    ])
                </div>
            </div>
            @endif

        </div>
        </div>
    </div>
</div>

<style>
@media print {
    body { font-size: 12px; }
    .print\\:hidden { display: none !important; }
    .print\\:mb-6 { margin-bottom: 1.5rem !important; }
    .print\\:text-2xl { font-size: 1.5rem !important; }
    .print\\:mt-6 { margin-top: 1.5rem !important; }
    
    .page-break {
        page-break-before: always;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    table th,
    table td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }
}
</style>

@push('scripts')
    <script>
        /**
         * Imprime o relatório atual
         */
        function imprimirRelatorio() {
            window.print();
        }

        let eventosData = [];
        let eventoSelecionado = null;

        /**
         * Carrega lista de eventos via API
         */
        async function carregarEventos() {
            console.log('🔄 [FRONTEND] Iniciando carregamento de eventos...');
            
            const loading = document.getElementById('eventos-loading');
            const lista = document.getElementById('eventos-lista');
            const empty = document.getElementById('eventos-empty');

            try {
                loading.classList.remove('hidden');
                lista.innerHTML = '';
                empty.classList.add('hidden');

                const search = document.getElementById('evento-search').value;
                const status = document.getElementById('status-filter').value;

                const params = new URLSearchParams();
                if (search) params.append('search', search);
                if (status) params.append('status', status);

                console.log('📡 [FRONTEND] Fazendo requisição para /api/eventos');
                const response = await fetch(`/api/eventos?${params.toString()}`);
                
                console.log('📥 [FRONTEND] Resposta recebida:', {
                    status: response.status,
                    statusText: response.statusText,
                    ok: response.ok,
                    headers: Object.fromEntries(response.headers.entries())
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }

                eventosData = await response.json();
                console.log('✅ [FRONTEND] Dados dos eventos recebidos:', {
                    quantidade: eventosData.length,
                    eventos: eventosData
                });
                
                if (eventosData.length === 0) {
                    console.log('⚠️ [FRONTEND] Nenhum evento encontrado');
                    empty.classList.remove('hidden');
                } else {
                    console.log('🎨 [FRONTEND] Renderizando eventos na interface...');
                    renderizarEventos();
                    console.log('✅ [FRONTEND] Eventos renderizados com sucesso');
                }
            } catch (error) {
                console.error('❌ [FRONTEND] Erro ao carregar eventos:', error);
                console.error('❌ [FRONTEND] Stack trace:', error.stack);
                lista.innerHTML = `
                    <div class="col-span-full text-center py-4 text-red-600">
                        <i class="fas fa-exclamation-triangle mb-2"></i>
                        <p>Erro ao carregar eventos: ${error.message}</p>
                        <button onclick="carregarEventos()" class="mt-3 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                            Tentar novamente
                        </button>
                    </div>
                `;
            } finally {
                loading.classList.add('hidden');
            }
        }

        /**
         * Renderiza lista de eventos na interface
         */
        function renderizarEventos() {
            const lista = document.getElementById('eventos-lista');
            
            lista.innerHTML = eventosData.map(evento => {
                const statusClass = {
                    'planejado': 'bg-blue-100 text-blue-800',
                    'em_andamento': 'bg-yellow-100 text-yellow-800',
                    'concluido': 'bg-green-100 text-green-800',
                    'cancelado': 'bg-red-100 text-red-800'
                }[evento.status] || 'bg-gray-100 text-gray-800';

                return `
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow duration-200 cursor-pointer evento-card"
                         data-evento-id="${evento.id}"
                         onclick="selecionarEvento(${evento.id})"
                         role="button"
                         tabindex="0"
                         aria-label="Selecionar evento ${evento.nome}"
                         onkeypress="handleEventoKeyPress(event, ${evento.id})">
                        
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="font-medium text-gray-900 truncate">${evento.nome}</h4>
                            <span class="px-2 py-1 text-xs font-medium rounded-full ${statusClass}">
                                ${evento.status.replace('_', ' ').toUpperCase()}
                            </span>
                        </div>
                        
                        <div class="space-y-1 text-sm text-gray-600">
                            <div class="flex items-center">
                                <i class="fas fa-calendar-alt w-4 mr-2"></i>
                                <span>${evento.data_evento_formatada}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-map-marker-alt w-4 mr-2"></i>
                                <span class="truncate">${evento.local}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-users w-4 mr-2"></i>
                                <span>${evento.numero_pessoas} pessoas</span>
                            </div>
                        </div>
                        
                        ${evento.ja_passou ? 
                            '<div class="mt-2 text-xs text-gray-500"><i class="fas fa-check-circle mr-1"></i>Evento realizado</div>' : 
                            '<div class="mt-2 text-xs text-blue-600"><i class="fas fa-clock mr-1"></i>Evento futuro</div>'
                        }
                    </div>
                `;
            }).join('');
        }

        /**
         * Manipula seleção de evento via teclado
         */
        function handleEventoKeyPress(event, eventoId) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                selecionarEvento(eventoId);
            }
        }

        /**
         * Seleciona um evento e carrega seu relatório
         */
        async function selecionarEvento(eventoId) {
            console.log('🎯 [FRONTEND] Selecionando evento:', eventoId);
            
            eventoSelecionado = eventosData.find(e => e.id === eventoId);
            
            if (!eventoSelecionado) {
                console.error('❌ [FRONTEND] Evento não encontrado:', eventoId);
                return;
            }

            console.log('✅ [FRONTEND] Evento encontrado:', eventoSelecionado);

            // Atualizar visual da seleção
            document.querySelectorAll('.evento-card').forEach(card => {
                card.classList.remove('ring-2', 'ring-blue-500', 'bg-blue-50');
            });
            
            const cardSelecionado = document.querySelector(`[data-evento-id="${eventoId}"]`);
            if (cardSelecionado) {
                cardSelecionado.classList.add('ring-2', 'ring-blue-500', 'bg-blue-50');
                console.log('🎨 [FRONTEND] Visual do evento selecionado atualizado');
            }

            // Mostrar área do relatório
            document.getElementById('selecione-evento').classList.add('hidden');
            document.getElementById('relatorio-container').classList.remove('hidden');
            console.log('🎨 [FRONTEND] Área do relatório exibida');

            // Carregar relatório
            console.log('📊 [FRONTEND] Iniciando carregamento do relatório...');
            await carregarRelatorioCoquetel(eventoId);
        }

        /**
         * Carrega relatório detalhado de coquetéis para o evento
         */
        async function carregarRelatorioCoquetel(eventoId) {
            console.log('📊 [FRONTEND] Carregando relatório para evento:', eventoId);
            
            const container = document.getElementById('relatorio-content');
            
            try {
                console.log('🎨 [FRONTEND] Exibindo indicador de carregamento...');
                container.innerHTML = `
                    <div class="text-center py-8">
                        <i class="fas fa-spinner fa-spin text-blue-500 text-3xl mb-4"></i>
                        <p class="text-gray-600">Carregando relatório...</p>
                    </div>
                `;

                console.log('📡 [FRONTEND] Fazendo requisição AJAX para:', `/relatorios/evento/${eventoId}/coqueteis-detalhado`);
                const response = await fetch(`/relatorios/evento/${eventoId}/coqueteis-detalhado`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    }
                });

                console.log('📥 [FRONTEND] Resposta do relatório recebida:', {
                    status: response.status,
                    statusText: response.statusText,
                    ok: response.ok,
                    url: response.url,
                    headers: Object.fromEntries(response.headers.entries())
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }

                const html = await response.text();
                console.log('✅ [FRONTEND] HTML do relatório recebido:', {
                    tamanho: html.length,
                    preview: html.substring(0, 200) + '...'
                });

                container.innerHTML = html;
                console.log('✅ [FRONTEND] Relatório renderizado com sucesso');

            } catch (error) {
                console.error('❌ [FRONTEND] Erro ao carregar relatório:', error);
                console.error('❌ [FRONTEND] Stack trace:', error.stack);
                
                container.innerHTML = `
                    <div class="text-center py-8 text-red-600">
                        <i class="fas fa-exclamation-triangle text-3xl mb-4"></i>
                        <p>Erro ao carregar relatório: ${error.message}</p>
                        <button onclick="carregarRelatorioCoquetel(${eventoId})" 
                                class="mt-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Tentar Novamente
                        </button>
                    </div>
                `;
            }
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Só carregar eventos se não há evento pré-selecionado
            if (!document.querySelector('[data-evento-pre-selecionado]')) {
                carregarEventos();

                // Filtros com debounce
                let searchTimeout;
                const searchInput = document.getElementById('evento-search');
                const statusFilter = document.getElementById('status-filter');
                
                if (searchInput) {
                    searchInput.addEventListener('input', function() {
                        clearTimeout(searchTimeout);
                        searchTimeout = setTimeout(carregarEventos, 300);
                    });
                }

                if (statusFilter) {
                    statusFilter.addEventListener('change', carregarEventos);
                }
            }
        });
    </script>
@endpush

@push('styles')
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
        .bg-white.overflow-hidden.shadow-sm.sm\\:rounded-lg.mb-6.no-print {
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

    .evento-card:hover {
        transform: translateY(-2px);
    }

    .evento-card:focus {
        outline: 2px solid #3B82F6;
        outline-offset: 2px;
    }
</style>
@endpush
</x-app-layout>