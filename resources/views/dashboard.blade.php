<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-neutral-800 leading-tight font-poppins">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-neutral-50 via-white to-warm-50">
        <div class="relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-primary-500/3 to-warm-500/3"></div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-8">
                <div class="text-center animate-fade-in">
                    <h1 class="text-4xl md:text-5xl font-bold text-neutral-900 mb-4 font-poppins">
                        Olá, <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-500 to-primary-600">{{ Auth::user()->name }}</span>!
                    </h1>
                    <p class="text-xl text-neutral-600 max-w-2xl mx-auto font-inter font-medium">
                        Gerencie seus coquetéis, insumos e custos com precisão profissional
                    </p>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-6 mb-8 animate-slide-up">
                <x-card variant="elevated" size="md" interactive="true" class="hover:scale-105 transition-transform duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-3xl font-bold text-primary-600 mb-1 font-poppins">{{ App\Models\Coquetel::count() }}</div>
                            <div class="text-sm text-neutral-600 font-inter font-medium">Coquetéis</div>
                        </div>
                        <div class="p-3 bg-gradient-to-r from-primary-500 to-primary-600 rounded-lg">
                            <x-icons name="beaker" class="w-5 h-5 text-white" />
                        </div>
                    </div>
                </x-card>
                <x-card variant="elevated" size="md" interactive="true" class="hover:scale-105 transition-transform duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-3xl font-bold text-emerald-600 mb-1 font-poppins">{{ App\Models\Item::count() }}</div>
                            <div class="text-sm text-neutral-600 font-inter font-medium">Insumos</div>
                        </div>
                        <div class="p-3 bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-lg">
                            <x-icons name="cube" class="w-5 h-5 text-white" />
                        </div>
                    </div>
                </x-card>
                <x-card variant="elevated" size="md" interactive="true" class="hover:scale-105 transition-transform duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-3xl font-bold text-amber-600 mb-1 font-poppins">{{ App\Models\Category::count() }}</div>
                            <div class="text-sm text-neutral-600 font-inter font-medium">Categorias</div>
                        </div>
                        <div class="p-3 bg-gradient-to-r from-amber-500 to-amber-600 rounded-lg">
                            <x-icons name="tag" class="w-5 h-5 text-white" />
                        </div>
                    </div>
                </x-card>
                <x-premium-card variant="secondary" padding="default" shadow="soft" class="hover:scale-105 transition-transform duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-3xl font-bold text-purple-600 mb-1 font-poppins">{{ App\Models\ModoPreparo::count() }}</div>
                            <div class="text-sm text-neutral-600 font-inter font-medium">Modos de Preparo</div>
                        </div>
                        <div class="p-3 bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg">
                            <x-icons name="document-text" class="w-5 h-5 text-white" />
                        </div>
                    </div>
                </x-premium-card>
                <x-premium-card variant="danger" padding="default" shadow="soft" class="hover:scale-105 transition-transform duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-3xl font-bold text-rose-600 mb-1 font-poppins">{{ App\Models\Funcionario::count() }}</div>
                            <div class="text-sm text-neutral-600 font-inter font-medium">Funcionários</div>
                        </div>
                        <div class="p-3 bg-gradient-to-r from-rose-500 to-rose-600 rounded-lg">
                            <x-icons name="users" class="w-5 h-5 text-white" />
                        </div>
                    </div>
                </x-premium-card>
            </div>

            @php
                // Buscar alertas de estoque
            $alertasCriticos = \App\Models\Estoque::with('item')
                ->whereRaw('quantidade <= 0')
                ->get();
            
            $alertasBaixos = \App\Models\Estoque::with('item')
                ->whereRaw('quantidade > 0 AND quantidade <= estoque_minimo')
                ->get();
                
                $proximosEventos = App\Models\Evento::where('status', 'confirmado')
                    ->where('data_evento', '>=', now())
                    ->orderBy('data_evento')
                    ->limit(3)
                    ->get();
            @endphp

            @if($alertasCriticos->count() > 0 || $alertasBaixos->count() > 0)
                <div class="mb-8 animate-fade-in">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <div class="p-3 bg-gradient-to-r from-red-500 to-orange-500 rounded-xl mr-4">
                                <x-icons name="exclamation-triangle" class="w-6 h-6 text-white" />
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-neutral-900 font-poppins">Alertas de Estoque</h2>
                                <p class="text-sm text-neutral-600 font-inter font-medium">Itens que precisam de atenção imediata</p>
                            </div>
                        </div>
                        <x-premium-button variant="primary" size="sm" icon="arrow-right" href="{{ route('estoque.index') }}">
                            Ver todos
                        </x-premium-button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($alertasCriticos->count() > 0)
                            <x-premium-card variant="danger" padding="default" shadow="soft" class="bg-gradient-to-br from-red-50 to-red-100">
                                <div class="flex items-center mb-4">
                                    <div class="w-4 h-4 bg-red-500 rounded-full mr-3 animate-pulse shadow-lg"></div>
                                    <h3 class="text-lg font-bold text-red-800 font-poppins">Estoque Crítico ({{ $alertasCriticos->count() }})</h3>
                                </div>
                                <div class="space-y-3 max-h-36 overflow-y-auto custom-scrollbar">
                                    @foreach($alertasCriticos->take(3) as $estoque)
                                        <div class="flex justify-between items-center p-3 bg-white/60 rounded-xl border border-red-100">
                                            <span class="text-red-800 font-semibold font-inter">{{ $estoque->item->nome }}</span>
                                            <span class="text-red-700 bg-red-200 px-3 py-1 rounded-full text-xs font-bold">{{ $estoque->quantidade }} {{ $estoque->item->unidade_medida }}</span>
                                        </div>
                                    @endforeach
                                    @if($alertasCriticos->count() > 3)
                                        <div class="text-xs text-red-600 mt-3 font-medium font-inter">+ {{ $alertasCriticos->count() - 3 }} outros itens</div>
                                    @endif
                                </div>
                                <div class="mt-5">
                                    <x-premium-button variant="danger" size="sm" icon="archive" href="{{ route('estoque.index') }}">
                                        Ir para Estoque
                                    </x-premium-button>
                                </div>
                            </x-premium-card>
                        @endif

                        @if($alertasBaixos->count() > 0)
                            <x-premium-card variant="warning" padding="default" shadow="soft" class="bg-gradient-to-br from-yellow-50 to-amber-50">
                                <div class="flex items-center mb-4">
                                    <div class="w-4 h-4 bg-yellow-500 rounded-full mr-3 shadow-lg"></div>
                                    <h3 class="text-lg font-bold text-yellow-800 font-poppins">Estoque Baixo ({{ $alertasBaixos->count() }})</h3>
                                </div>
                                <div class="space-y-3 max-h-36 overflow-y-auto custom-scrollbar">
                                    @foreach($alertasBaixos->take(3) as $estoque)
                                        <div class="flex justify-between items-center p-3 bg-white/60 rounded-xl border border-yellow-100">
                                            <span class="text-yellow-800 font-semibold font-inter">{{ $estoque->item->nome }}</span>
                                            <span class="text-yellow-700 bg-yellow-200 px-3 py-1 rounded-full text-xs font-bold">{{ $estoque->quantidade }}/{{ $estoque->estoque_minimo }} {{ $estoque->item->unidade_medida }}</span>
                                        </div>
                                    @endforeach
                                    @if($alertasBaixos->count() > 3)
                                        <div class="text-xs text-yellow-600 mt-3 font-medium font-inter">+ {{ $alertasBaixos->count() - 3 }} outros itens</div>
                                    @endif
                                </div>
                                <div class="mt-5">
                                    <x-premium-button variant="warning" size="sm" icon="archive" href="{{ route('estoque.index') }}">
                                        Ir para Estoque
                                    </x-premium-button>
                                </div>
                            </x-premium-card>
                        @endif
                    </div>
                </div>
            @endif

            @if($proximosEventos->count() > 0)
                <div class="mb-12 animate-fade-in">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <div class="p-3 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl mr-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-neutral-900 font-poppins">Próximos Eventos</h2>
                                <p class="text-sm text-neutral-600 font-inter font-medium">Eventos confirmados nos próximos dias</p>
                            </div>
                        </div>
                        <a href="{{ route('eventos.index') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-semibold rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                            Ver todos
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($proximosEventos as $evento)
                            <x-premium-card variant="white" padding="lg" shadow="soft" class="group hover:scale-105 transition-all duration-300">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="font-bold text-neutral-900 truncate font-poppins">{{ $evento->nome }}</h3>
                                    <span class="px-3 py-1 text-xs font-bold rounded-full
                                        @if($evento->status === 'confirmado') bg-gradient-to-r from-emerald-100 to-green-100 text-emerald-800
                                        @elseif($evento->status === 'planejado') bg-gradient-to-r from-blue-100 to-indigo-100 text-blue-800
                                        @else bg-gradient-to-r from-neutral-100 to-gray-100 text-neutral-800 @endif">
                                        {{ ucfirst($evento->status) }}
                                    </span>
                                </div>
                                <div class="text-sm text-neutral-600 space-y-2 font-inter">
                                    <div class="flex items-center p-2 bg-neutral-50 rounded-lg">
                                        <div class="p-1 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-md mr-3">
                                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        <span class="font-semibold">{{ $evento->data_evento->format('d/m/Y H:i') }}</span>
                                    </div>
                                    @if($evento->local)
                                        <div class="flex items-center p-2 bg-neutral-50 rounded-lg">
                                            <div class="p-1 bg-gradient-to-r from-emerald-500 to-teal-600 rounded-md mr-3">
                                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                            </div>
                                            <span class="font-medium">{{ \Illuminate\Support\Str::limit($evento->local, 25) }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="mt-5">
                                    <x-premium-button 
                                        variant="text" 
                                        size="sm" 
                                        icon="arrow-right" 
                                        href="{{ route('eventos.show', $evento) }}" 
                                        class="group-hover:scale-105">
                                        Ver detalhes
                                    </x-premium-button>
                                </div>
                            </x-premium-card>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="group relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-blue-700 rounded-3xl blur opacity-25 group-hover:opacity-75 transition duration-300"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7.5 7L4.5 3h15l-3 4v2c0 4.97-4.03 9-9 9s-9-4.03-9-9V7z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18v3M9 21h6"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Coquetéis</h3>
                        <p class="text-gray-600 mb-6">Gerencie receitas, custos e instruções de preparo</p>
                        <a href="{{ route('coqueteis.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-lg hover:shadow-xl">
                            Acessar
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="group relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-3xl blur opacity-25 group-hover:opacity-75 transition duration-300"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Insumos</h3>
                        <p class="text-gray-600 mb-6">Controle estoque, custos e características dos ingredientes</p>
                        <a href="{{ route('itens.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white font-semibold rounded-xl hover:from-emerald-700 hover:to-emerald-800 transition-all duration-200 shadow-lg hover:shadow-xl">
                            Acessar
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="group relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-amber-600 to-amber-700 rounded-3xl blur opacity-25 group-hover:opacity-75 transition duration-300"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Categorias</h3>
                        <p class="text-gray-600 mb-6">Organize insumos por tipo e facilite a gestão</p>
                        <a href="{{ route('categorias.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-amber-600 to-amber-700 text-white font-semibold rounded-xl hover:from-amber-700 hover:to-amber-800 transition-all duration-200 shadow-lg hover:shadow-xl">
                            Acessar
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="group relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-purple-600 to-purple-700 rounded-3xl blur opacity-25 group-hover:opacity-75 transition duration-300"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Modos de Preparo</h3>
                        <p class="text-gray-600 mb-6">Defina métodos de preparo para coquetéis</p>
                        <a href="{{ route('modos-preparo.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-purple-700 text-white font-semibold rounded-xl hover:from-purple-700 hover:to-purple-800 transition-all duration-200 shadow-lg hover:shadow-xl">
                            Acessar
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="group relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-3xl blur opacity-25 group-hover:opacity-75 transition duration-300"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Eventos</h3>
                        <p class="text-gray-600 mb-6">Planeje e gerencie eventos com controle de estoque</p>
                        <a href="{{ route('eventos.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white font-semibold rounded-xl hover:from-indigo-700 hover:to-indigo-800 transition-all duration-200 shadow-lg hover:shadow-xl">
                            Acessar
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="group relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-teal-600 to-teal-700 rounded-3xl blur opacity-25 group-hover:opacity-75 transition duration-300"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-br from-teal-500 to-teal-600 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Estoque</h3>
                        <p class="text-gray-600 mb-6">Controle entrada, saída e alertas de estoque</p>
                        <a href="{{ route('estoque.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-teal-600 to-teal-700 text-white font-semibold rounded-xl hover:from-teal-700 hover:to-teal-800 transition-all duration-200 shadow-lg hover:shadow-xl">
                            Acessar
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="group relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-rose-600 to-rose-700 rounded-3xl blur opacity-25 group-hover:opacity-75 transition duration-300"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-br from-rose-500 to-rose-600 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Funcionários</h3>
                        <p class="text-gray-600 mb-6">Gerencie funcionários, treinamentos, uniformes e EPIs</p>
                        <a href="{{ route('funcionarios.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-rose-600 to-rose-700 text-white font-semibold rounded-xl hover:from-rose-700 hover:to-rose-800 transition-all duration-200 shadow-lg hover:shadow-xl">
                            Acessar
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="group relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-slate-600 to-slate-700 rounded-3xl blur opacity-25 group-hover:opacity-75 transition duration-300"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-br from-slate-500 to-slate-600 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Configurações</h3>
                        <p class="text-gray-600 mb-6">Gerencie seu perfil e preferências do sistema</p>
                        <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-slate-600 to-slate-700 text-white font-semibold rounded-xl hover:from-slate-700 hover:to-slate-800 transition-all duration-200 shadow-lg hover:shadow-xl">
                            Acessar
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="reposicao-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border shadow-lg rounded-md">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                </div>
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white p-6 rounded-lg max-w-md w-full mx-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Reposição de Estoque</h3>
                        
                        <div id="reposicao-error" class="hidden mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-md text-sm">
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 mb-2">Item: <span id="reposicao-item-nome" class="font-medium"></span></p>
                            <input type="hidden" id="reposicao-item-id">
                        </div>

                        <div class="mb-4">
                            <label for="reposicao-quantidade" class="block text-sm font-medium text-gray-700 mb-2">
                                Quantidade a repor *
                            </label>
                            <input 
                                type="number" 
                                id="reposicao-quantidade" 
                                step="0.01" 
                                min="0.01" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Digite a quantidade"
                                required
                            >
                        </div>

                        <div class="mb-6">
                            <label for="reposicao-observacoes" class="block text-sm font-medium text-gray-700 mb-2">
                                Observações (opcional)
                            </label>
                            <textarea 
                                id="reposicao-observacoes" 
                                rows="3" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Observações sobre a reposição"
                                maxlength="500"
                            ></textarea>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <button 
                                type="button" 
                                onclick="closeReposicaoModal()" 
                                class="px-4 py-2 text-gray-600 bg-gray-200 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500"
                            >
                                Cancelar
                            </button>
                            <button 
                                type="button" 
                                id="confirmar-reposicao-btn"
                                onclick="confirmarReposicao()" 
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                Confirmar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        /**
         * Abre o modal de reposição de estoque
         * @param {number} itemId - ID do item para reposição
         * @param {string} itemNome - Nome do item
         */
        function openReposicaoModal(itemId, itemNome) {
            document.getElementById('reposicao-item-id').value = itemId;
            document.getElementById('reposicao-item-nome').textContent = itemNome;
            document.getElementById('reposicao-quantidade').value = '';
            document.getElementById('reposicao-observacoes').value = '';
            document.getElementById('reposicao-modal').classList.remove('hidden');
            document.getElementById('reposicao-quantidade').focus();
            
            // Limpar mensagens de erro anteriores
            clearErrorMessages();
        }

        /**
         * Fecha o modal de reposição de estoque
         */
        function closeReposicaoModal() {
            document.getElementById('reposicao-modal').classList.add('hidden');
            clearErrorMessages();
        }

        /**
         * Limpa mensagens de erro do modal
         */
        function clearErrorMessages() {
            const errorDiv = document.getElementById('reposicao-error');
            if (errorDiv) {
                errorDiv.classList.add('hidden');
                errorDiv.textContent = '';
            }
        }

        /**
         * Exibe mensagem de erro no modal
         * @param {string} message - Mensagem de erro
         */
        function showErrorMessage(message) {
            const errorDiv = document.getElementById('reposicao-error');
            if (errorDiv) {
                errorDiv.textContent = message;
                errorDiv.classList.remove('hidden');
            }
        }

        /**
         * Confirma a reposição de estoque via AJAX
         */
        function confirmarReposicao() {
            const itemId = document.getElementById('reposicao-item-id').value;
            const quantidade = document.getElementById('reposicao-quantidade').value;
            const observacoes = document.getElementById('reposicao-observacoes').value;
            const confirmBtn = document.getElementById('confirmar-reposicao-btn');

            // Validação básica
            if (!quantidade || isNaN(quantidade) || parseFloat(quantidade) <= 0) {
                showErrorMessage('Por favor, insira uma quantidade válida (número positivo).');
                return;
            }

            // Desabilitar botão durante o processamento
            confirmBtn.disabled = true;
            confirmBtn.textContent = 'Processando...';
            clearErrorMessages();

            // Preparar dados para envio
            const formData = new FormData();
            formData.append('quantidade', quantidade);
            formData.append('observacoes', observacoes);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            formData.append('_method', 'POST');

            // Fazer requisição AJAX
            fetch(`/estoque/${itemId}/entrada`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Sucesso - fechar modal e recarregar página para atualizar alertas
                    closeReposicaoModal();
                    
                    // Exibir mensagem de sucesso
                    const successMessage = document.createElement('div');
                    successMessage.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
                    successMessage.textContent = data.message;
                    document.body.appendChild(successMessage);
                    
                    // Remover mensagem após 3 segundos
                    setTimeout(() => {
                        successMessage.remove();
                    }, 3000);
                    
                    // Recarregar página após 1 segundo para atualizar os alertas
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    // Erro - exibir mensagem
                    showErrorMessage(data.message || 'Erro ao processar reposição.');
                }
            })
            .catch(error => {
                console.error('Erro na requisição:', error);
                showErrorMessage('Erro de conexão. Tente novamente.');
            })
            .finally(() => {
                // Reabilitar botão
                confirmBtn.disabled = false;
                confirmBtn.textContent = 'Confirmar';
            });
        }

        // Fechar modal ao clicar fora dele
        document.getElementById('reposicao-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeReposicaoModal();
            }
        });

        // Fechar modal com tecla ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeReposicaoModal();
            }
        });

        // Permitir confirmar com Enter no campo quantidade
        document.getElementById('reposicao-quantidade').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                confirmarReposicao();
            }
        });
    </script>
</x-app-layout>