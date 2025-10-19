<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Relatório de Itens Extras') }}
                </h2>
                <p class="text-sm text-gray-600 mt-1">
                    Visualize todos os itens extras solicitados para cada evento
                </p>
            </div>
            <div class="flex gap-2 no-print" id="report-actions" @if(!isset($evento)) style="display: none;" @endif>
                <button onclick="imprimirRelatorio()"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors duration-200"
                        aria-label="Imprimir Relatório">
                    <i class="fas fa-print mr-2"></i>Imprimir Relatório
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(!isset($evento))
                {{-- Seletor de Evento --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 no-print" id="event-selector">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-calendar-alt mr-2 text-blue-600"></i> Selecionar Evento
                        </h3>
                        <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="search-input" class="block text-sm font-medium text-gray-700 mb-1">Buscar Evento</label>
                                <input type="text" id="search-input" placeholder="Digite o nome do evento..." class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="status-filter" class="block text-sm font-medium text-gray-700 mb-1">Status do Evento</label>
                                <select id="status-filter" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500">
                                    <option value="">Todos</option>
                                    <option value="planejado">Planejado</option>
                                    <option value="em_andamento">Em Andamento</option>
                                    <option value="concluido">Concluído</option>
                                    <option value="cancelado">Cancelado</option>
                                </select>
                            </div>
                        </div>
                        <div id="loading-events" class="hidden text-center py-8"><div class="inline-flex items-center"><div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600 mr-3"></div><span class="text-gray-600">Carregando...</span></div></div>
                        <div id="events-list" class="space-y-2"></div>
                    </div>
                </div>
                <div id="initial-message" class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center">
                    <p class="text-blue-700">Selecione um evento para visualizar o relatório.</p>
                </div>
                <div id="report-area" class="hidden"><div id="report-content"></div></div>
            @else
                {{-- Relatório com evento pré-selecionado --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        @include('relatorios.partials.itens-extras-content', [
                            'evento' => $evento,
                            'itensPorCategoria' => $itensPorCategoria,
                            'itensExtrasDetalhados' => $itensExtrasDetalhados,
                            'custoTotalItensExtras' => $custoTotalItensExtras
                        ])
                    </div>
                </div>
            @endif
        </div>
    </div>

@push('scripts')
<script>
    // CORREÇÃO: Lógica de inicialização e funções de exportação
    let eventoSelecionado;
    let eventosCarregados = [];

    @if(isset($evento))
        eventoSelecionado = @json($evento);
    @else
        eventoSelecionado = null;
    @endif

    /**
     * Imprime o relatório atual
     */
    function imprimirRelatorio() {
        window.print();
    }

    async function carregarEventos() {
        const loadingEl = document.getElementById('loading-events');
        const eventsListEl = document.getElementById('events-list');
        const searchInput = document.getElementById('search-input');
        const statusFilter = document.getElementById('status-filter');
        try {
            loadingEl.classList.remove('hidden');
            eventsListEl.innerHTML = '';
            const params = new URLSearchParams({ search: searchInput.value, status: statusFilter.value });
            const response = await fetch(`/api/eventos?${params}`);
            const data = await response.json();
            if (data.success) {
                eventosCarregados = data.eventos;
                renderizarEventos(data.eventos);
            } else {
                throw new Error(data.message || 'Erro ao carregar eventos');
            }
        } catch (error) {
            eventsListEl.innerHTML = `<div class="text-center py-8 text-red-500"><p>Erro: ${error.message}</p></div>`;
        } finally {
            loadingEl.classList.add('hidden');
        }
    }

    function renderizarEventos(eventos) {
        const eventsListEl = document.getElementById('events-list');
        if (eventos.length === 0) {
            eventsListEl.innerHTML = `<div class="text-center py-8 text-gray-500"><p>Nenhum evento encontrado.</p></div>`;
            return;
        }
        eventsListEl.innerHTML = eventos.map(evento => `
            <div class="event-item border rounded-lg p-4 hover:bg-gray-50 cursor-pointer" onclick="selecionarEvento(${evento.id})" data-event-id="${evento.id}">
                <h4 class="font-semibold text-gray-900">${evento.nome}</h4>
                <p class="text-sm text-gray-600 mt-1">${evento.data_evento_formatada} - ${evento.local}</p>
            </div>
        `).join('');
    }

    async function selecionarEvento(eventoId) {
        eventoSelecionado = eventosCarregados.find(e => e.id === eventoId);
        document.querySelectorAll('.event-item').forEach(item => item.classList.remove('bg-blue-50', 'border-blue-300'));
        document.querySelector(`[data-event-id="${eventoId}"]`).classList.add('bg-blue-50', 'border-blue-300');
        await carregarRelatorio(eventoId);
    }

    async function carregarRelatorio(eventoId) {
        const reportArea = document.getElementById('report-area');
        const reportContent = document.getElementById('report-content');
        const initialMessage = document.getElementById('initial-message');
        const reportActions = document.getElementById('report-actions');
        try {
            reportContent.innerHTML = `<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-blue-500 text-2xl"></i></div>`;
            initialMessage.classList.add('hidden');
            reportArea.classList.remove('hidden');
            reportActions.style.display = 'flex';
            const response = await fetch(`/relatorios/evento/${eventoId}/itens-extras`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }
            });
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            reportContent.innerHTML = await response.text();
        } catch (error) {
            reportContent.innerHTML = `<div class="text-center py-8 text-red-500"><p>Erro ao carregar relatório: ${error.message}</p></div>`;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (!eventoSelecionado) {
            let searchTimeout;
            const searchInput = document.getElementById('search-input');
            const statusFilter = document.getElementById('status-filter');
            
            const triggerSearch = () => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(carregarEventos, 300);
            };

            searchInput.addEventListener('input', triggerSearch);
            statusFilter.addEventListener('change', triggerSearch);
            carregarEventos(); // Carga inicial
        }
    });
</script>
@endpush
</x-app-layout>