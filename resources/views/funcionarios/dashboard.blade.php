<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard - Funcionários') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100">
        <!-- Hero Section -->
        <div class="relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/5 to-purple-600/5"></div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-12">
                <div class="text-center">
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                        Gestão de <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600">Funcionários</span>
                    </h1>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                        Controle completo de funcionários, treinamentos, uniformes e EPIs
                    </p>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
            <!-- Quick Stats -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
                <x-card variant="elevated" size="md" interactive="true">
                    <div class="text-3xl font-bold text-blue-600 mb-1">{{ $estatisticas['total_funcionarios'] }}</div>
                    <div class="text-sm text-gray-600">Funcionários</div>
                    <div class="text-xs text-green-600 mt-1">{{ $estatisticas['funcionarios_ativos'] }} ativos</div>
                </x-card>
                
                <x-card variant="elevated" size="md" interactive="true">
                    <div class="text-3xl font-bold text-emerald-600 mb-1">{{ $estatisticas['total_cargos'] }}</div>
                    <div class="text-sm text-gray-600">Cargos</div>
                    <div class="text-xs text-blue-600 mt-1">{{ $estatisticas['cargos_ativos'] }} ativos</div>
                </x-card>
                
                <x-card variant="elevated" size="md" interactive="true">
                    <div class="text-3xl font-bold text-amber-600 mb-1">{{ $estatisticas['total_treinamentos'] }}</div>
                    <div class="text-sm text-gray-600">Treinamentos</div>
                    <div class="text-xs text-red-600 mt-1">{{ $estatisticas['treinamentos_obrigatorios'] }} obrigatórios</div>
                </x-card>
                
                <x-card variant="elevated" size="md" interactive="true">
                    <div class="text-3xl font-bold text-purple-600 mb-1">{{ $estatisticas['total_uniformes'] }}</div>
                    <div class="text-sm text-gray-600">Uniformes</div>
                    <div class="text-xs text-gray-600 mt-1">Disponíveis</div>
                </x-card>
                
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="text-3xl font-bold text-red-600 mb-1">{{ $estatisticas['total_epis'] }}</div>
                    <div class="text-sm text-gray-600">EPIs</div>
                    <div class="text-xs text-red-600 mt-1">{{ $estatisticas['epis_obrigatorios'] }} obrigatórios</div>
                </div>
            </div>

            <!-- Alertas de Validade -->
            @if($alertas_treinamentos->count() > 0 || $alertas_epis->count() > 0)
                <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-8 rounded-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Alertas de Validade</h3>
                            <div class="mt-2 text-sm text-red-700">
                                @if($alertas_treinamentos->count() > 0)
                                    <p class="mb-2"><strong>Treinamentos vencendo:</strong> {{ $alertas_treinamentos->count() }} funcionário(s) com treinamentos próximos ao vencimento</p>
                                @endif
                                @if($alertas_epis->count() > 0)
                                    <p><strong>EPIs vencendo:</strong> {{ $alertas_epis->count() }} funcionário(s) com EPIs próximos ao vencimento</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Funcionários Recentes -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">Funcionários Recentes</h3>
                            <a href="{{ route('funcionarios.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Ver todos
                            </a>
                        </div>
                    </div>
                    <div class="p-6">
                        @if($funcionarios_recentes->count() > 0)
                            <div class="space-y-4">
                                @foreach($funcionarios_recentes as $funcionario)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                        <div class="flex items-center space-x-3">
                                            <div class="flex-shrink-0">
                                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                                    <span class="text-white text-sm font-medium">
                                                        {{ substr($funcionario->nome_completo, 0, 1) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $funcionario->nome_completo }}</p>
                                                <p class="text-xs text-gray-500">{{ $funcionario->cargo->nome ?? 'Cargo não definido' }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-xs text-gray-500">Admitido em</p>
                                            <p class="text-sm font-medium text-gray-900">
                                                {{ $funcionario->data_admissao ? $funcionario->data_admissao->format('d/m/Y') : 'N/A' }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">Nenhum funcionário cadastrado</h3>
                                <p class="mt-1 text-sm text-gray-500">Comece cadastrando seu primeiro funcionário.</p>
                                <div class="mt-6">
                                    <a href="{{ route('funcionarios.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                        Cadastrar Funcionário
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Treinamentos Próximos ao Vencimento -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">Treinamentos Vencendo</h3>
                            <span class="text-red-600 text-sm font-medium">{{ $alertas_treinamentos->count() }} alertas</span>
                        </div>
                    </div>
                    <div class="p-6">
                        @if($alertas_treinamentos->count() > 0)
                            <div class="space-y-4">
                                @foreach($alertas_treinamentos->take(5) as $alerta)
                                    <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg border border-red-200">
                                        <div>
                                            <p class="text-sm font-medium text-red-900">{{ $alerta->funcionario->nome_completo }}</p>
                                            <p class="text-xs text-red-700">{{ $alerta->treinamento->nome }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-xs text-red-600">Vence em</p>
                                            <p class="text-sm font-medium text-red-900">
                                                {{ \Carbon\Carbon::parse($alerta->data_vencimento)->format('d/m/Y') }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">Todos os treinamentos em dia</h3>
                                <p class="mt-1 text-sm text-gray-500">Não há treinamentos próximos ao vencimento.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- EPIs Próximos ao Vencimento -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">EPIs Vencendo</h3>
                            <span class="text-orange-600 text-sm font-medium">{{ $alertas_epis->count() }} alertas</span>
                        </div>
                    </div>
                    <div class="p-6">
                        @if($alertas_epis->count() > 0)
                            <div class="space-y-4">
                                @foreach($alertas_epis->take(5) as $alerta)
                                    <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg border border-orange-200">
                                        <div>
                                            <p class="text-sm font-medium text-orange-900">{{ $alerta->funcionario->nome_completo }}</p>
                                            <p class="text-xs text-orange-700">{{ $alerta->epi->nome }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-xs text-orange-600">Vence em</p>
                                            <p class="text-sm font-medium text-orange-900">
                                                {{ \Carbon\Carbon::parse($alerta->data_vencimento)->format('d/m/Y') }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">Todos os EPIs em dia</h3>
                                <p class="mt-1 text-sm text-gray-500">Não há EPIs próximos ao vencimento.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Distribuição por Cargo -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-900">Distribuição por Cargo</h3>
                    </div>
                    <div class="p-6">
                        @if($distribuicao_cargos->count() > 0)
                            <div class="space-y-4">
                                @foreach($distribuicao_cargos as $cargo)
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                                            <span class="text-sm font-medium text-gray-900">{{ $cargo->nome }}</span>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <span class="text-sm text-gray-500">{{ $cargo->funcionarios_count }} funcionário(s)</span>
                                            <div class="w-16 bg-gray-200 rounded-full h-2">
                                                <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $estatisticas['total_funcionarios'] > 0 ? ($cargo->funcionarios_count / $estatisticas['total_funcionarios']) * 100 : 0 }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <p class="text-sm text-gray-500">Nenhum cargo com funcionários cadastrados.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-8 bg-white rounded-2xl shadow-sm border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900">Ações Rápidas</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <a href="{{ route('funcionarios.create') }}" 
                           class="flex flex-col items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                            <svg class="w-8 h-8 text-blue-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                            <span class="text-sm font-medium text-blue-900">Novo Funcionário</span>
                        </a>
                        
                        <a href="{{ route('funcionarios.index') }}" 
                           class="flex flex-col items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                            <svg class="w-8 h-8 text-green-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span class="text-sm font-medium text-green-900">Listar Funcionários</span>
                        </a>
                        
                        <a href="{{ route('cargos.index') }}" 
                           class="flex flex-col items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                            <svg class="w-8 h-8 text-purple-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6z" />
                            </svg>
                            <span class="text-sm font-medium text-purple-900">Gerenciar Cargos</span>
                        </a>
                        
                        <a href="{{ route('funcionarios.relatorio') }}" 
                           class="flex flex-col items-center p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors">
                            <svg class="w-8 h-8 text-orange-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span class="text-sm font-medium text-orange-900">Relatórios</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>