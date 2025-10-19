<nav x-data="{ open: false }" class="bg-white border-b border-neutral-200 shadow-soft backdrop-blur-sm relative z-[9999]">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <div class="flex items-center">
                <!-- Logo Premium -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 hover:scale-105 transition-all duration-300 group">
                        <div class="relative">
                            <img src="{{ asset('logo.png') }}" alt="Drink it Logo" class="h-12 w-12 rounded-xl shadow-premium border border-warm-200 group-hover:shadow-lg transition-all duration-300">
                            <div class="absolute inset-0 bg-gradient-to-br from-primary-400/20 to-primary-600/20 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        <div class="flex flex-col justify-center">
                            <span class="text-2xl font-bold bg-gradient-to-r from-primary-500 to-primary-600 bg-clip-text text-transparent leading-tight font-poppins">Drink it</span>
                            <span class="text-sm text-neutral-600 font-medium leading-none mt-0.5 font-inter">Gestão de Eventos</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links Premium -->
                <div class="hidden space-x-8 sm:ml-12 sm:flex sm:items-center">
                    <!-- Dashboard -->
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="font-inter font-medium">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    
                    <!-- Estoque (Módulo Principal com Dropdown Premium) -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = ! open" 
                                class="inline-flex items-center px-3 py-2 text-sm font-medium leading-5 transition-all duration-300 ease-in-out focus:outline-none rounded-lg hover:bg-warm-50 font-inter"
                                :class="open || {{ request()->routeIs('estoque.*', 'coqueteis.*', 'itens.*', 'categorias.*', 'modos-preparo.*') ? 'true' : 'false' }} ? 'text-primary-600 bg-primary-50' : 'text-neutral-600 hover:text-neutral-800'">
                            {{ __('Estoque') }}
                            <svg class="ml-2 h-4 w-4 transition-transform duration-300" :class="{'rotate-180': open}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-300" 
                             x-transition:enter-start="opacity-0 scale-95 translate-y-1" 
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0" 
                             x-transition:leave="transition ease-in duration-200" 
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0" 
                             x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                             @click.away="open = false"
                             class="absolute z-[10000] mt-3 w-64 rounded-xl shadow-premium bg-white ring-1 ring-neutral-200 border border-neutral-100 backdrop-blur-sm">
                            <div class="py-2">
                                <a href="{{ route('estoque.index') }}" 
                                   class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 hover:bg-warm-50 hover:text-primary-600 transition-all duration-200 font-inter {{ request()->routeIs('estoque.*') ? 'bg-primary-50 text-primary-600 border-r-2 border-primary-500' : '' }}">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                    {{ __('Estoque') }}
                                </a>
                                <a href="{{ route('coqueteis.index') }}" 
                                   class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 hover:bg-warm-50 hover:text-primary-600 transition-all duration-200 font-inter {{ request()->routeIs('coqueteis.*') ? 'bg-primary-50 text-primary-600 border-r-2 border-primary-500' : '' }}">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    {{ __('Coquetéis') }}
                                </a>
                                <a href="{{ route('itens.index') }}" 
                                   class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 hover:bg-warm-50 hover:text-primary-600 transition-all duration-200 font-inter {{ request()->routeIs('itens.*') ? 'bg-primary-50 text-primary-600 border-r-2 border-primary-500' : '' }}">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                    {{ __('Insumos') }}
                                </a>
                                <a href="{{ route('categorias.index') }}" 
                                   class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 hover:bg-warm-50 hover:text-primary-600 transition-all duration-200 font-inter {{ request()->routeIs('categorias.*') ? 'bg-primary-50 text-primary-600 border-r-2 border-primary-500' : '' }}">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                    {{ __('Categorias') }}
                                </a>
                                <a href="{{ route('modos-preparo.index') }}" 
                                   class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 hover:bg-warm-50 hover:text-primary-600 transition-all duration-200 font-inter {{ request()->routeIs('modos-preparo.*') ? 'bg-primary-50 text-primary-600 border-r-2 border-primary-500' : '' }}">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    {{ __('Modos de Preparo') }}
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Eventos (Novo Dropdown Premium) -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = ! open" 
                                class="inline-flex items-center px-3 py-2 text-sm font-medium leading-5 transition-all duration-300 ease-in-out focus:outline-none rounded-lg hover:bg-warm-50 font-inter"
                                :class="open || {{ request()->routeIs('eventos.*', 'relatorios.*') ? 'true' : 'false' }} ? 'text-primary-600 bg-primary-50' : 'text-neutral-600 hover:text-neutral-800'">
                            {{ __('Eventos') }}
                            <svg class="ml-2 h-4 w-4 transition-transform duration-300" :class="{'rotate-180': open}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-300" 
                             x-transition:enter-start="opacity-0 scale-95 translate-y-1" 
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0" 
                             x-transition:leave="transition ease-in duration-200" 
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0" 
                             x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                             class="absolute left-0 mt-2 w-72 rounded-xl shadow-premium bg-white border border-warm-200 z-[10000] overflow-hidden backdrop-blur-sm">
                            <div class="py-2">
                                <!-- Gestão de Eventos -->
                                <a href="{{ route('eventos.index') }}" 
                                   class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 hover:bg-warm-50 hover:text-primary-600 transition-all duration-200 font-inter {{ request()->routeIs('eventos.*') && !request()->routeIs('relatorios.*') ? 'bg-primary-50 text-primary-600 border-r-2 border-primary-500' : '' }}">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 0V6a2 2 0 012-2h4a2 2 0 012 2v1m-6 0h6m-6 0l-.5 8.5A2 2 0 0013.5 21h-3A2 2 0 018.5 15.5L8 7z"></path>
                                    </svg>
                                    {{ __('Gestão de Eventos') }}
                                </a>
                                
                                <div class="border-t border-neutral-100 mt-1 pt-1">
                                    <!-- Dashboard de Relatórios -->
                                    <a href="{{ route('relatorios.index') }}" 
                                       class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 hover:bg-warm-50 hover:text-primary-600 transition-all duration-200 font-inter {{ request()->routeIs('relatorios.index') ? 'bg-primary-50 text-primary-600 border-r-2 border-primary-500' : '' }}">
                                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                        </svg>
                                        {{ __('Dashboard de Relatórios') }}
                                    </a>
                                    <div class="border-t border-neutral-100 mt-1 pt-1">
                                        <div class="px-4 py-2 text-xs font-bold text-neutral-500 uppercase tracking-wider">
                                            {{ __('Tipos de Relatórios') }}
                                        </div>
                                        <a href="#" onclick="selecionarEventoParaRelatorio('coqueteis-detalhado')" 
                                           class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 hover:bg-warm-50 hover:text-primary-600 transition-all duration-200 font-inter">
                                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                            </svg>
                                            {{ __('Coquetéis Detalhado') }}
                                        </a>
                                        <a href="#" onclick="selecionarEventoParaRelatorio('itens-extras')" 
                                           class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 hover:bg-warm-50 hover:text-primary-600 transition-all duration-200 font-inter">
                                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                            {{ __('Itens Extras') }}
                                        </a>
                                        <a href="#" onclick="selecionarEventoParaRelatorio('itens-reposicao')" 
                                           class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 hover:bg-warm-50 hover:text-primary-600 transition-all duration-200 font-inter">
                                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                            </svg>
                                            {{ __('Itens para Reposição') }}
                                        </a>
                                        <a href="#" onclick="selecionarEventoParaRelatorio('alertas-estoque')" 
                                           class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 hover:bg-warm-50 hover:text-primary-600 transition-all duration-200 font-inter">
                                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                            </svg>
                                            {{ __('Alertas de Estoque') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Funcionários -->
                    <x-nav-link :href="route('funcionarios.index')" :active="request()->routeIs('funcionarios.*')" class="font-inter font-medium">
                        {{ __('Funcionários') }}
                    </x-nav-link>
                    
                    <!-- Configurações -->
                    <x-nav-link :href="route('configuracoes.index')" :active="request()->routeIs('configuracoes.*')" class="font-inter font-medium">
                        {{ __('Configurações') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-6 space-x-4">
                <!-- Dark Mode Toggle -->
                <x-dark-mode-toggle size="sm" :show-label="false" />
                
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-transparent text-sm leading-4 font-medium rounded-lg text-gray-600 bg-white hover:text-gray-800 hover:bg-gray-50 focus:outline-none focus:bg-gray-50 transition ease-in-out duration-150">
                            <div class="truncate max-w-32">{{ Auth::user()->name }}</div>

                            <div class="ml-2">
                                <svg class="fill-current h-4 w-4 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-lg text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 focus:outline-none focus:bg-indigo-50 focus:text-indigo-600 transition duration-200 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden bg-white border-t border-gray-200">
        <!-- Mobile Logo Section -->
        <div class="px-4 py-4 border-b border-gray-100">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('logo.png') }}" alt="Drink it Logo" class="h-10 w-10 rounded-lg shadow-sm border border-gray-100">
                <div class="flex flex-col">
                    <span class="text-lg font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Drink it</span>
                    <span class="text-xs text-gray-600 font-medium">Gestão de Eventos</span>
                </div>
            </div>
        </div>
        
        <div class="pt-2 pb-3 space-y-1">
            <!-- Dashboard -->
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            
            <!-- Estoque Mobile (Módulo Principal) -->
            <div class="border-t border-gray-200 pt-3" x-data="{ estoqueOpen: false }">
                <button @click="estoqueOpen = !estoqueOpen" 
                        class="w-full flex items-center justify-between px-4 py-2 text-left text-base font-medium text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 focus:outline-none focus:text-indigo-600 focus:bg-indigo-50 transition duration-150 ease-in-out">
                    <span class="text-sm font-bold text-indigo-600 uppercase tracking-wider">{{ __('Estoque') }}</span>
                    <svg class="h-4 w-4 transition-transform duration-200" :class="{'rotate-180': estoqueOpen}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
                
                <div x-show="estoqueOpen" 
                     x-transition:enter="transition ease-out duration-200" 
                     x-transition:enter-start="opacity-0 transform -translate-y-2" 
                     x-transition:enter-end="opacity-100 transform translate-y-0" 
                     x-transition:leave="transition ease-in duration-150" 
                     x-transition:leave-start="opacity-100 transform translate-y-0" 
                     x-transition:leave-end="opacity-0 transform -translate-y-2"
                     class="ml-4 space-y-1">
                    
                    <!-- Estoque -->
                    <x-responsive-nav-link :href="route('estoque.index')" :active="request()->routeIs('estoque.*')">
                        {{ __('Estoque') }}
                    </x-responsive-nav-link>
                    
                    <!-- Coquetéis -->
                    <x-responsive-nav-link :href="route('coqueteis.index')" :active="request()->routeIs('coqueteis.*')">
                        {{ __('Coquetéis') }}
                    </x-responsive-nav-link>
                    
                    <!-- Insumos -->
                    <x-responsive-nav-link :href="route('itens.index')" :active="request()->routeIs('itens.*')">
                        {{ __('Insumos') }}
                    </x-responsive-nav-link>
                    
                    <!-- Categorias -->
                    <x-responsive-nav-link :href="route('categorias.index')" :active="request()->routeIs('categorias.*')">
                        {{ __('Categorias') }}
                    </x-responsive-nav-link>
                    
                    <!-- Modos de Preparo -->
                    <x-responsive-nav-link :href="route('modos-preparo.index')" :active="request()->routeIs('modos-preparo.*')">
                        {{ __('Modos de Preparo') }}
                    </x-responsive-nav-link>
                </div>
            </div>
            
            <!-- Outros Módulos Principais -->
            <div class="border-t border-gray-200 pt-3">
                <div class="px-4 py-2 text-xs font-bold text-gray-500 uppercase tracking-wider">
                    {{ __('Outros Módulos') }}
                </div>
                
                <!-- Eventos -->
                <x-responsive-nav-link :href="route('eventos.index')" :active="request()->routeIs('eventos.*')">
                    {{ __('Eventos') }}
                </x-responsive-nav-link>
                
                <!-- Funcionários -->
                <x-responsive-nav-link :href="route('funcionarios.index')" :active="request()->routeIs('funcionarios.*')">
                    {{ __('Funcionários') }}
                </x-responsive-nav-link>
                
                <!-- Relatórios Mobile -->
                <div class="border-t border-gray-200 pt-3" x-data="{ relatoriosOpen: false }">
                    <button @click="relatoriosOpen = !relatoriosOpen" 
                            class="w-full flex items-center justify-between px-4 py-2 text-left text-base font-medium text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 focus:outline-none focus:text-indigo-600 focus:bg-indigo-50 transition duration-150 ease-in-out">
                        <span class="text-sm font-bold text-indigo-600 uppercase tracking-wider">{{ __('Relatórios') }}</span>
                        <svg class="h-4 w-4 transition-transform duration-200" :class="{'rotate-180': relatoriosOpen}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    
                    <div x-show="relatoriosOpen" 
                         x-transition:enter="transition ease-out duration-200" 
                         x-transition:enter-start="opacity-0 transform -translate-y-2" 
                         x-transition:enter-end="opacity-100 transform translate-y-0" 
                         x-transition:leave="transition ease-in duration-150" 
                         x-transition:leave-start="opacity-100 transform translate-y-0" 
                         x-transition:leave-end="opacity-0 transform -translate-y-2"
                         class="ml-4 space-y-1">
                        
                        <!-- Dashboard de Relatórios -->
                        <x-responsive-nav-link :href="route('relatorios.index')" :active="request()->routeIs('relatorios.index')">
                            {{ __('Dashboard de Relatórios') }}
                        </x-responsive-nav-link>
                        
                        <!-- Tipos de Relatórios -->
                        <div class="ml-4 space-y-1 border-l border-gray-200 pl-4">
                            <a href="#" onclick="selecionarEventoParaRelatorio('coqueteis-detalhado')" 
                               class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 transition duration-150 ease-in-out">
                                {{ __('Coquetéis Detalhado') }}
                            </a>
                            <a href="#" onclick="selecionarEventoParaRelatorio('itens-extras')" 
                               class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 transition duration-150 ease-in-out">
                                {{ __('Itens Extras') }}
                            </a>
                            <a href="#" onclick="selecionarEventoParaRelatorio('itens-reposicao')" 
                               class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 transition duration-150 ease-in-out">
                                {{ __('Itens para Reposição') }}
                            </a>
                            <a href="#" onclick="selecionarEventoParaRelatorio('alertas-estoque')" 
                               class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 transition duration-150 ease-in-out">
                                {{ __('Alertas de Estoque') }}
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Configurações -->
                <x-responsive-nav-link :href="route('configuracoes.index')" :active="request()->routeIs('configuracoes.*')">
                    {{ __('Configurações') }}
                </x-responsive-nav-link>
            </div>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
