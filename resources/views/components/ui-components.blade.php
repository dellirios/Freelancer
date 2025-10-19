{{-- 
    Componentes UI/UX Reutilizáveis para Sistema de Gestão de Eventos
    Desenvolvido com TailwindCSS e suporte completo ao modo escuro
--}}

{{-- CARDS REUTILIZÁVEIS --}}

{{-- Card Base Premium --}}
<div class="bg-card dark:bg-card-dark rounded-lg shadow-soft-md hover:shadow-soft-lg transition-all duration-300 p-6 border border-border-soft dark:border-border-soft-dark">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-text-primary dark:text-text-primary-dark">Título do Card</h3>
        <div class="w-8 h-8 bg-primary-accent rounded-full flex items-center justify-center">
            <!-- Ícone aqui -->
            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
    </div>
    <p class="text-text-secondary dark:text-text-secondary-dark text-sm mb-4">Descrição do conteúdo do card com informações relevantes.</p>
    <div class="flex items-center justify-between">
        <span class="text-2xl font-bold text-primary-accent">R$ 1.250,00</span>
        <button class="text-text-secondary dark:text-text-secondary-dark hover:text-primary-accent transition-colors duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </button>
    </div>
</div>

{{-- Card de Estatística --}}
<div class="bg-gradient-to-r from-primary-500 to-primary-600 rounded-lg shadow-soft-md hover:shadow-soft-lg transition-all duration-300 p-6 text-white">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-primary-100 text-sm font-medium">Total de Eventos</p>
            <p class="text-3xl font-bold mt-1">24</p>
            <p class="text-primary-200 text-xs mt-1">+12% este mês</p>
        </div>
        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
            </svg>
        </div>
    </div>
</div>

{{-- Card de Produto/Item --}}
<div class="bg-card dark:bg-card-dark rounded-lg shadow-soft-md hover:shadow-soft-lg transition-all duration-300 overflow-hidden border border-border-soft dark:border-border-soft-dark">
    <div class="h-48 bg-gradient-to-br from-warm-200 to-warm-300 dark:from-neutral-700 dark:to-neutral-800 flex items-center justify-center">
        <svg class="w-16 h-16 text-warm-500 dark:text-neutral-400" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
        </svg>
    </div>
    <div class="p-6">
        <h3 class="text-lg font-semibold text-text-primary dark:text-text-primary-dark mb-2">Mojito Clássico</h3>
        <p class="text-text-secondary dark:text-text-secondary-dark text-sm mb-4">Coquetel refrescante com hortelã, limão e rum branco.</p>
        <div class="flex items-center justify-between">
            <div>
                <span class="text-2xl font-bold text-primary-accent">R$ 18,50</span>
                <span class="text-text-secondary dark:text-text-secondary-dark text-sm ml-2">por unidade</span>
            </div>
            <div class="flex items-center space-x-2">
                <span class="px-2 py-1 bg-primary-100 dark:bg-primary-900 text-primary-700 dark:text-primary-300 text-xs rounded-full">Em estoque</span>
            </div>
        </div>
    </div>
</div>

{{-- Card de Lista/Menu --}}
<div class="bg-card dark:bg-card-dark rounded-lg shadow-soft-md border border-border-soft dark:border-border-soft-dark">
    <div class="p-6 border-b border-border-soft dark:border-border-soft-dark">
        <h3 class="text-lg font-semibold text-text-primary dark:text-text-primary-dark">Ações Rápidas</h3>
        <p class="text-text-secondary dark:text-text-secondary-dark text-sm mt-1">Acesse as funcionalidades principais</p>
    </div>
    <div class="p-2">
        <a href="#" class="flex items-center p-3 rounded-lg hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors duration-200 group">
            <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900 rounded-lg flex items-center justify-center mr-3 group-hover:bg-primary-200 dark:group-hover:bg-primary-800 transition-colors duration-200">
                <svg class="w-5 h-5 text-primary-600 dark:text-primary-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path>
                </svg>
            </div>
            <div class="flex-1">
                <p class="text-text-primary dark:text-text-primary-dark font-medium">Gerenciar Estoque</p>
                <p class="text-text-secondary dark:text-text-secondary-dark text-sm">Controle de insumos e produtos</p>
            </div>
            <svg class="w-5 h-5 text-text-secondary dark:text-text-secondary-dark group-hover:text-primary-accent transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </a>
        
        <a href="#" class="flex items-center p-3 rounded-lg hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors duration-200 group">
            <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900 rounded-lg flex items-center justify-center mr-3 group-hover:bg-primary-200 dark:group-hover:bg-primary-800 transition-colors duration-200">
                <svg class="w-5 h-5 text-primary-600 dark:text-primary-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div class="flex-1">
                <p class="text-text-primary dark:text-text-primary-dark font-medium">Criar Evento</p>
                <p class="text-text-secondary dark:text-text-secondary-dark text-sm">Planeje um novo evento</p>
            </div>
            <svg class="w-5 h-5 text-text-secondary dark:text-text-secondary-dark group-hover:text-primary-accent transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </a>
        
        <a href="#" class="flex items-center p-3 rounded-lg hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors duration-200 group">
            <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900 rounded-lg flex items-center justify-center mr-3 group-hover:bg-primary-200 dark:group-hover:bg-primary-800 transition-colors duration-200">
                <svg class="w-5 h-5 text-primary-600 dark:text-primary-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                </svg>
            </div>
            <div class="flex-1">
                <p class="text-text-primary dark:text-text-primary-dark font-medium">Equipe</p>
                <p class="text-text-secondary dark:text-text-secondary-dark text-sm">Gerenciar funcionários</p>
            </div>
            <svg class="w-5 h-5 text-text-secondary dark:text-text-secondary-dark group-hover:text-primary-accent transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </a>
    </div>
</div>

{{-- Card de Notificação/Alerta --}}
<div class="bg-card dark:bg-card-dark rounded-lg shadow-soft-md border-l-4 border-primary-accent p-6">
    <div class="flex items-start">
        <div class="w-8 h-8 bg-primary-accent rounded-full flex items-center justify-center mr-3 flex-shrink-0">
            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
        </div>
        <div class="flex-1">
            <h4 class="text-text-primary dark:text-text-primary-dark font-semibold mb-1">Estoque Baixo</h4>
            <p class="text-text-secondary dark:text-text-secondary-dark text-sm mb-3">Alguns insumos estão com estoque baixo e precisam ser repostos.</p>
            <button class="text-primary-accent hover:text-primary-600 text-sm font-medium transition-colors duration-200">Ver detalhes →</button>
        </div>
    </div>
</div>