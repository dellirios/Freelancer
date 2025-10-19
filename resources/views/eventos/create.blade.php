<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Criar Novo Evento') }}
            </h2>
            <a href="{{ route('eventos.index') }}"
                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                Voltar
            </a>
        </div>
    </x-slot>

    {{-- O x-data inicializa o componente com todos os dados do Laravel --}}
    <div class="py-8" x-data="eventoForm({
        coqueteis: {{ \Illuminate\Support\Js::from($coqueteis ?? []) }},
        itens: {{ \Illuminate\Support\Js::from($itens ?? []) }},
        funcionarios: {{ \Illuminate\Support\Js::from($funcionarios ?? []) }}
    })">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl">
                <div class="p-8">
                    <form action="{{ route('eventos.store') }}" method="POST">
                        @csrf

                        <div class="mb-8" x-show="!mostrarApenasResumo">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Informações Básicas do Evento
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                                <div class="md:col-span-2">
                                    <x-input-label for="nome" :value="__('Nome do Evento *')" class="font-medium text-gray-700" />
                                    <x-text-input id="nome" name="nome" type="text" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" :value="old('nome')" required autofocus placeholder="Ex: Casamento Ana & Bruno" />
                                    <p class="text-xs text-gray-500 mt-1">Nome único e descritivo para identificar o evento</p>
                                    @error('nome')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <x-input-label for="data_evento" :value="__('Data e Hora *')" class="font-medium text-gray-700" />
                                    <x-text-input id="data_evento" name="data_evento" type="datetime-local" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" :value="old('data_evento')" required />
                                    <p class="text-xs text-gray-500 mt-1">Data deve ser futura</p>
                                    @error('data_evento')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <x-input-label for="duracao_horas" :value="__('Duração (horas) *')" class="font-medium text-gray-700" />
                                    <x-text-input id="duracao_horas" name="duracao_horas" type="number" step="0.5" min="0.5" max="24" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" :value="old('duracao_horas')" required placeholder="Ex: 4" />
                                    <p class="text-xs text-gray-500 mt-1">Entre 0.5 e 24 horas</p>
                                    @error('duracao_horas')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <x-input-label for="numero_participantes" :value="__('Nº de Participantes *')" class="font-medium text-gray-700" />
                                    <x-text-input id="numero_participantes" name="numero_participantes" type="number" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" :value="old('numero_participantes')" min="1" max="10000" required placeholder="Ex: 150" />
                                    <p class="text-xs text-gray-500 mt-1">Máximo 10.000 participantes</p>
                                    @error('numero_participantes')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <x-input-label for="orcamento_estimado" :value="__('Orçamento Estimado (R$) *')" class="font-medium text-gray-700" />
                                    <x-text-input id="orcamento_estimado" name="orcamento_estimado" type="number" step="0.01" min="0" max="999999.99" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" :value="old('orcamento_estimado')" required placeholder="Ex: 5000.00" />
                                    <p class="text-xs text-gray-500 mt-1">Valor máximo R$ 999.999,99</p>
                                    @error('orcamento_estimado')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="md:col-span-2">
                                    <x-input-label for="local" :value="__('Local do Evento *')" class="font-medium text-gray-700" />
                                    <x-text-input id="local" name="local" type="text" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" :value="old('local')" required placeholder="Ex: Salão de Festas Vista Mar" />
                                    <p class="text-xs text-gray-500 mt-1">Endereço completo ou nome do local</p>
                                    @error('local')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <x-input-label for="status" :value="__('Status *')" class="font-medium text-gray-700" />
                                    <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                        <option value="planejado" @selected(old('status', 'planejado' )==='planejado' )>📋 Planejado</option>
                                        <option value="em_andamento" @selected(old('status')==='em_andamento' )>⚡ Em Andamento</option>
                                        <option value="concluido" @selected(old('status')==='concluido' )>✅ Concluído</option>
                                        <option value="cancelado" @selected(old('status')==='cancelado' )>❌ Cancelado</option>
                                    </select>
                                    @error('status')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="md:col-span-2">
                                    <x-input-label for="observacoes" :value="__('Observações Adicionais')" class="font-medium text-gray-700" />
                                    <textarea id="observacoes" name="observacoes" rows="3" maxlength="1000" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Detalhes adicionais, restrições, preferências especiais, etc.">{{ old('observacoes') }}</textarea>
                                    <p class="text-xs text-gray-500 mt-1">Máximo 1000 caracteres</p>
                                    @error('observacoes')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-8" x-show="!mostrarApenasResumo">
                            <div class="flex items-center justify-between mb-4 border-b pb-2">
                                <h3 class="text-xl font-bold text-gray-900 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    🍸 Coquetéis do Evento
                                </h3>
                                <div class="bg-purple-100 text-purple-800 text-sm font-medium px-4 py-1 rounded-full">
                                    <span x-text="selectedCoqueteis.length"></span> selecionado(s)
                                </div>
                            </div>
                            @if(isset($coqueteis) && $coqueteis->count() > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mt-4">
                                @foreach($coqueteis as $coquetel)
                                <div class="group relative bg-white border-2 rounded-xl h-full flex flex-col transition-all duration-300"
                                    :class="selectedCoqueteis.includes({{ $coquetel->id }}) ? 'border-purple-400 shadow-lg' : 'border-gray-200 hover:border-purple-300 hover:shadow-md'">
                                    <div x-show="selectedCoqueteis.includes({{ $coquetel->id }})" x-transition class="absolute -top-3 -right-3 bg-purple-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold shadow-lg">✓</div>
                                    <div class="p-5 flex-grow flex flex-col">
                                        <div class="flex items-start space-x-4">
                                            {{-- O checkbox agora só controla o estado no Alpine.js (sem 'name') --}}
                                            <input type="checkbox" id="coquetel_{{ $coquetel->id }}" value="{{ $coquetel->id }}"
                                                class="w-5 h-5 mt-1 rounded-md border-2 border-gray-300 text-purple-600 shadow-sm focus:ring-2 focus:ring-purple-300"
                                                x-model.number="selectedCoqueteis">
                                            <div class="flex-1">
                                                <label for="coquetel_{{ $coquetel->id }}" class="cursor-pointer">
                                                    <h4 class="font-semibold text-gray-800 group-hover:text-purple-700">{{ $coquetel->nome }}</h4>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mt-auto pt-4">
                                            {{-- [CORREÇÃO] O ID é enviado em um campo 'hidden' quando o item está selecionado --}}
                                            <template x-if="selectedCoqueteis.includes({{ $coquetel->id }})">
                                                <input type="hidden" name="coqueteis[{{ $coquetel->id }}][id]" value="{{ $coquetel->id }}">
                                            </template>
                                            <div class="bg-gray-50 rounded-lg p-3 border" :class="selectedCoqueteis.includes({{ $coquetel->id }}) ? 'border-purple-200' : 'border-gray-200'">
                                                <label for="qt_coquetel_{{ $coquetel->id }}" class="block text-xs font-medium text-gray-600 mb-2">Quantidade</label>
                                                <div class="flex items-center justify-center space-x-2">
                                                    <button type="button" @click="quantidadesCoqueteis[{{ $coquetel->id }}] = Math.max(1, (quantidadesCoqueteis[{{ $coquetel->id }}] || 1) - 1)" class="w-8 h-8 rounded-md bg-white border border-gray-300 text-gray-600 hover:bg-gray-100 transition">-</button>
                                                    <input type="number" id="qt_coquetel_{{ $coquetel->id }}" name="coqueteis[{{ $coquetel->id }}][quantidade]" min="1" class="w-16 text-center font-medium border-gray-300 rounded-md focus:ring-purple-500 focus:border-purple-500"
                                                        :disabled="!selectedCoqueteis.includes({{ $coquetel->id }})"
                                                        x-model.number="quantidadesCoqueteis[{{ $coquetel->id }}]" @focus="$el.select()">
                                                    <button type="button" @click="quantidadesCoqueteis[{{ $coquetel->id }}] = (quantidadesCoqueteis[{{ $coquetel->id }}] || 1) + 1" class="w-8 h-8 rounded-md bg-white border border-gray-300 text-gray-600 hover:bg-gray-100 transition">+</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <p class="text-center py-8 text-gray-500">Nenhum coquetel cadastrado.</p>
                            @endif
                        </div>

                        <div class="mb-8" x-show="!mostrarApenasResumo">
                            <div class="flex items-center justify-between mb-4 border-b pb-2">
                                <h3 class="text-xl font-bold text-gray-900 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    👥 Equipe do Evento
                                </h3>
                                <div class="bg-blue-100 text-blue-800 text-sm font-medium px-4 py-1 rounded-full">
                                    <span x-text="selectedFuncionarios.length"></span> selecionado(s)
                                </div>
                            </div>
                            <div class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                <p class="text-sm text-blue-700 mb-2">
                                    <strong>Instruções:</strong> Selecione os funcionários necessários para o evento. Para cada funcionário selecionado, defina:
                                </p>
                                <ul class="text-xs text-blue-600 ml-4 list-disc">
                                    <li>Função específica no evento (obrigatório)</li>
                                    <li>Horário de entrada (obrigatório)</li>
                                    <li>Valor a ser pago (obrigatório)</li>
                                </ul>
                            </div>
                            @if(isset($funcionarios) && $funcionarios->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                                @foreach($funcionarios as $funcionario)
                                <div class="group relative bg-white border-2 rounded-xl transition-all duration-300"
                                    :class="selectedFuncionarios.includes({{ $funcionario->id }}) ? 'border-blue-400 shadow-lg' : 'border-gray-200 hover:border-blue-300 hover:shadow-md'">
                                    <div class="p-5">
                                        <div class="flex items-start space-x-4">
                                            <input type="checkbox" id="funcionario_{{ $funcionario->id }}" value="{{ $funcionario->id }}"
                                                class="w-5 h-5 mt-1 rounded-md border-2 border-gray-300 text-blue-600 shadow-sm focus:ring-2 focus:ring-blue-300"
                                                x-model.number="selectedFuncionarios">
                                            <div class="flex-1">
                                                <label for="funcionario_{{ $funcionario->id }}" class="cursor-pointer">
                                                    <h4 class="font-semibold text-gray-800 group-hover:text-blue-700">{{ $funcionario->nome_completo }}</h4>
                                                    @if($funcionario->cargo)
                                                    <p class="text-sm text-gray-500">{{ $funcionario->cargo->nome }}</p>
                                                    @endif
                                                </label>
                                            </div>
                                        </div>
                                        <template x-if="selectedFuncionarios.includes({{ $funcionario->id }})">
                                            <div x-transition class="mt-4 pt-4 border-t space-y-4">
                                                <input type="hidden" name="funcionarios[{{ $funcionario->id }}][id]" value="{{ $funcionario->id }}">
                                                <div>
                                                    <x-input-label for="funcao_{{ $funcionario->id }}" value="Função no Evento *" class="font-medium text-gray-700" />

                                                    <select id="funcao_{{ $funcionario->id }}" name="funcionarios[{{ $funcionario->id }}][funcao_no_evento]" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" required>
                                                        <option value="" selected disabled>Selecione uma função</option>
                                                        <option value="barman">Barman</option>
                                                        <option value="garcom">Garçom</option>
                                                        <option value="chef_bar">Chef de Bar</option>
                                                        <option value="maitre">Maitre</option>
                                                        <option value="auxiliar">Auxiliar</option>
                                                        <option value="coordenador">Coordenador</option>
                                                        <option value="outros">Outros</option>
                                                    </select>

                                                    @error('funcionarios.*.funcao_no_evento')
                                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <x-input-label for="horario_entrada_{{ $funcionario->id }}" value="Horário de Entrada *" class="font-medium text-gray-700" />
                                                    <x-text-input type="time" id="horario_entrada_{{ $funcionario->id }}" name="funcionarios[{{ $funcionario->id }}][horario_entrada]" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" required />
                                                    <p class="text-xs text-gray-500 mt-1">Horário que o funcionário deve chegar ao evento</p>
                                                    @error('funcionarios.*.horario_entrada')
                                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <x-input-label for="valor_pago_{{ $funcionario->id }}" value="Valor a Pagar (R$) *" class="font-medium text-gray-700" />
                                                    <x-text-input type="number" step="0.01" min="0" max="9999.99" id="valor_pago_{{ $funcionario->id }}" name="funcionarios[{{ $funcionario->id }}][valor_pago]" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" placeholder="0.00" x-model.number="valoresFuncionarios[{{ $funcionario->id }}]" required />
                                                    <p class="text-xs text-gray-500 mt-1">Valor máximo R$ 9.999,99</p>
                                                    @error('funcionarios.*.valor_pago')
                                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <p class="text-center py-8 text-gray-500">Nenhum funcionário cadastrado.</p>
                            @endif
                        </div>

                        {{-- [CORREÇÃO] Removido o x-data="{ selectedItens: [] }" daqui --}}
                        <div class="mb-8" x-show="!mostrarApenasResumo">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"></path>
                                </svg>
                                Itens Extras e Decoração
                            </h3>
                            <div class="mb-4 p-4 bg-purple-50 border border-purple-200 rounded-lg">
                                <p class="text-sm text-purple-700 mb-2">
                                    <strong>Instruções:</strong> Selecione itens extras necessários para o evento (decoração, equipamentos, etc.).
                                </p>
                                <ul class="text-xs text-purple-600 ml-4 list-disc">
                                    <li>Defina a quantidade necessária para cada item selecionado</li>
                                    <li>Considere o número de participantes ao definir quantidades</li>
                                </ul>
                            </div>
                            @if(isset($itens) && $itens->count() > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mt-4">
                                @foreach($itens as $item)
                                <div class="group relative bg-white border-2 rounded-xl h-full flex flex-col transition-all duration-300"
                                    :class="selectedItens.includes({{ $item->id }}) ? 'border-cyan-400 shadow-lg' : 'border-gray-200 hover:border-cyan-300 hover:shadow-md'">
                                    <div x-show="selectedItens.includes({{ $item->id }})" x-transition class="absolute -top-3 -right-3 bg-cyan-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold shadow-lg">✓</div>
                                    <div class="p-5 flex-grow flex flex-col">
                                        <div class="flex items-start space-x-4">
                                            <input type="checkbox" id="item_{{ $item->id }}" value="{{ $item->id }}"
                                                class="w-5 h-5 mt-1 rounded-md border-2 border-gray-300 text-cyan-600 shadow-sm focus:ring-2 focus:ring-cyan-300"
                                                x-model.number="selectedItens">
                                            <div class="flex-1">
                                                <label for="item_{{ $item->id }}" class="cursor-pointer">
                                                    <h4 class="font-semibold text-gray-800 group-hover:text-cyan-700">{{ $item->nome }}</h4>
                                                    <p class="text-xs text-gray-500">{{ $item->unidade_medida }}</p>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mt-auto pt-4">
                                            <template x-if="selectedItens.includes({{ $item->id }})">
                                                <input type="hidden" name="itens_extras[{{ $item->id }}][id]" value="{{ $item->id }}">
                                            </template>
                                            <div class="bg-gray-50 rounded-lg p-3 border" :class="selectedItens.includes({{ $item->id }}) ? 'border-cyan-200' : 'border-gray-200'">
                                                <label for="qt_item_{{ $item->id }}" class="block text-xs font-medium text-gray-600 mb-2">Quantidade</label>
                                                <div class="flex items-center justify-center space-x-2">
                                                    <button type="button" @click="quantidadesItens[{{ $item->id }}] = Math.max(1, (quantidadesItens[{{ $item->id }}] || 1) - 1)" class="w-8 h-8 rounded-md bg-white border border-gray-300 text-gray-600 hover:bg-gray-100 transition">-</button>
                                                    <input type="number" id="qt_item_{{ $item->id }}" name="itens_extras[{{ $item->id }}][quantidade]" min="1" class="w-16 text-center font-medium border-gray-300 rounded-md focus:ring-cyan-500 focus:border-cyan-500"
                                                        :disabled="!selectedItens.includes({{ $item->id }})"
                                                        x-model.number="quantidadesItens[{{ $item->id }}]" @focus="$el.select()">
                                                    <button type="button" @click="quantidadesItens[{{ $item->id }}] = (quantidadesItens[{{ $item->id }}] || 1) + 1" class="w-8 h-8 rounded-md bg-white border border-gray-300 text-gray-600 hover:bg-gray-100 transition">+</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <p class="text-center py-8 text-gray-500">Nenhum item extra cadastrado.</p>
                            @endif
                        </div>

                        <div class="my-8 p-6 bg-gradient-to-r from-slate-50 to-gray-50 border border-slate-200 rounded-xl shadow-sm">
                            <h3 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                                Resumo Financeiro do Evento
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
                                <div class="bg-white rounded-lg p-5 border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-medium text-gray-600">Custo Coquetéis</h4>
                                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </div>
                                    <p class="text-2xl font-bold text-green-600 mt-1" x-text="formatCurrency(resumo.custoCoqueteis)"></p>
                                    <p class="text-xs text-gray-500 mt-1" x-text="`${resumo.quantidadeTotalCoqueteis} unidade(s) total`"></p>
                                </div>
                                <div class="bg-white rounded-lg p-5 border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-medium text-gray-600">Custo Equipe</h4>
                                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-2xl font-bold text-blue-600 mt-1" x-text="formatCurrency(resumo.custoFuncionarios)"></p>
                                    <p class="text-xs text-gray-500 mt-1" x-text="`${selectedFuncionarios.length} funcionário(s)`"></p>
                                </div>
                                <div class="bg-white rounded-lg p-5 border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-medium text-gray-600">Custo Itens Extras</h4>
                                        <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"></path>
                                        </svg>
                                    </div>
                                    <p class="text-2xl font-bold text-purple-600 mt-1" x-text="formatCurrency(resumo.custoItensExtras)"></p>
                                    <p class="text-xs text-gray-500 mt-1" x-text="`${resumo.quantidadeTotalItensExtras} unidade(s)`"></p>
                                </div>
                                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg p-5 shadow-lg">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-medium">Custo Total</h4>
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-3xl font-bold mt-1" x-text="formatCurrency(resumo.custoTotalEvento)"></p>
                                    <p class="text-xs text-indigo-100 mt-1">Valor total estimado</p>
                                </div>
                            </div>
                        </div>

                        <div class="my-8 p-6 bg-blue-50 border border-blue-200 rounded-xl">
                            <h3 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Detalhamento Consolidado</h3>

                            <div class="mt-4">
                                <h4 class="font-semibold text-blue-800 mb-2">Insumos Necessários (Coquetéis + Itens Extras)</h4>
                                <div class="space-y-3">
                                    <p class="text-gray-500 italic" x-show="resumo.insumosConsolidados.length === 0" x-transition>
                                        Nenhum insumo a ser exibido.
                                    </p>
                                    <template x-for="insumo in resumo.insumosConsolidados" :key="insumo.id">
                                        <div class="p-4 bg-white rounded-lg border-l-4 shadow-sm transition-all hover:shadow-md" :class="insumo.origem === 'Coquetel' ? 'border-green-500' : 'border-cyan-500'">
                                            <div class="flex flex-wrap justify-between items-center font-semibold gap-2">
                                                <span x-text="insumo.nome" class="text-gray-800 text-lg"></span>
                                                <div class="text-right flex-shrink-0">
                                                    <span x-text="`${insumo.quantidadeTotal.toFixed(2)} ${insumo.unidade}`" class="text-purple-700 text-base"></span>
                                                    <span x-text="formatCurrency(insumo.custoTotal)" class="ml-6 text-green-700 text-base"></span>
                                                </div>
                                            </div>
                                            <div class="mt-3 text-xs text-gray-600 space-y-1.5 pl-3 border-l-2 border-gray-200">
                                                <div class="font-semibold text-gray-700">Composição:</div>
                                                <template x-for="detalhe in insumo.detalhes" :key="detalhe.origemNome + insumo.id">
                                                    <p class="flex flex-wrap justify-between items-center gap-x-4">
                                                        <span class="text-gray-700" x-text="`↳ De '${detalhe.origemNome}':`"></span>
                                                        <span class="font-mono bg-gray-100 px-2 py-0.5 rounded" x-text="detalhe.calculo"></span>
                                                    </p>
                                                </template>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <div class="mt-6">
                                <h4 class="font-semibold text-blue-800 mb-2">Equipe Selecionada</h4>
                                <div class="space-y-3">
                                    <p class="text-gray-500 italic" x-show="resumo.funcionariosSelecionados.length === 0" x-transition>
                                        Nenhum funcionário selecionado.
                                    </p>
                                    <template x-for="func in resumo.funcionariosSelecionados" :key="func.id">
                                        <div class="p-3 bg-white rounded-lg border-l-4 border-orange-500 shadow-sm flex justify-between items-center">
                                            <div>
                                                <p class="font-semibold text-gray-800" x-text="func.nome"></p>
                                                <p class="text-sm text-gray-600" x-text="func.cargo"></p>
                                            </div>
                                            <p class="font-semibold text-orange-700 text-lg" x-text="formatCurrency(func.valor)"></p>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-6 mt-8 border-t-2 border-gray-200">
                            <div class="text-sm text-gray-500">
                                <p class="flex items-center">
                                    <svg class="w-4 h-4 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Campos marcados com * são obrigatórios
                                </p>
                            </div>
                            <div class="flex items-center space-x-4">
                                <a href="{{ route('eventos.index') }}" class="flex items-center text-gray-600 font-medium py-3 px-6 rounded-lg border border-gray-300 hover:bg-gray-50 hover:border-gray-400 transition-all duration-200">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Cancelar
                                </a>
                                <button type="button" @click="toggleResumoView()" class="flex items-center bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold py-3 px-6 rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transform hover:scale-105">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                    <span x-text="mostrarApenasResumo ? 'Voltar ao Formulário' : 'Visualizar Resumo'"></span>
                                </button>
                                <button type="submit" class="flex items-center bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold py-3 px-8 rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transform hover:scale-105">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Criar Evento
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function eventoForm(data) {
            return {
                // --- PROPRIEDADES DE ESTADO ---
                coqueteis: data.coqueteis || [],
                itens: data.itens || [],
                funcionarios: data.funcionarios || [],

                selectedCoqueteis: [],
                selectedItens: [], // Este agora será usado corretamente pela seção de Itens Extras
                selectedFuncionarios: [],

                quantidadesCoqueteis: {},
                quantidadesItens: {},
                valoresFuncionarios: {},

                // Estado para controlar visualização do resumo
                mostrarApenasResumo: false,

                resumo: {
                    custoCoqueteis: 0,
                    quantidadeTotalCoqueteis: 0,
                    custoFuncionarios: 0,
                    custoItensExtras: 0,
                    quantidadeTotalItensExtras: 0,
                    custoTotalEvento: 0,
                    insumosConsolidados: [],
                    funcionariosSelecionados: [],
                },

                // --- MÉTODOS ---
                init() {
                    // Inicializa as quantidades e valores padrão
                    this.coqueteis.forEach(c => {
                        this.quantidadesCoqueteis[c.id] = 1;
                    });
                    this.itens.forEach(i => {
                        this.quantidadesItens[i.id] = 1;
                    });
                    this.funcionarios.forEach(f => {
                        this.valoresFuncionarios[f.id] = 0;
                    });

                    // Observa mudanças nas seleções e quantidades para recalcular tudo
                    this.$watch('selectedCoqueteis', () => this.atualizarCalculos());
                    this.$watch('selectedItens', () => this.atualizarCalculos());
                    this.$watch('selectedFuncionarios', () => this.atualizarCalculos());
                    this.$watch('quantidadesCoqueteis', () => this.atualizarCalculos(), {
                        deep: true
                    });
                    this.$watch('quantidadesItens', () => this.atualizarCalculos(), {
                        deep: true
                    });
                    this.$watch('valoresFuncionarios', () => this.atualizarCalculos(), {
                        deep: true
                    });
                },

                // Função central que recalcula todos os custos e resumos
                atualizarCalculos() {
                    const insumosMap = new Map();

                    // Calcula o custo total dos coquetéis selecionados
                    const custoCoqueteis = this.selectedCoqueteis.reduce((sum, id) => {
                        const coquetel = this.coqueteis.find(c => c.id === id);
                        if (!coquetel || !coquetel.itens) return sum;
                        const quantidade = this.quantidadesCoqueteis[id] || 1;
                        if (quantidade < 1) return sum;
                        const custoUnitario = coquetel.itens.reduce((s, item) => s + (parseFloat(item.pivot.quantidade || 0) * parseFloat(item.custo_por_unidade || 0)), 0);
                        return sum + (quantidade * custoUnitario);
                    }, 0);

                    // Calcula a quantidade total de coquetéis
                    const quantidadeTotalCoqueteis = this.selectedCoqueteis.reduce((sum, id) => {
                        const quantidade = this.quantidadesCoqueteis[id] || 1;
                        return sum + (quantidade < 1 ? 0 : quantidade);
                    }, 0);

                    // Calcula o custo total dos itens extras selecionados
                    const custoItensExtras = this.selectedItens.reduce((sum, id) => {
                        const item = this.itens.find(i => i.id === id);
                        const quantidade = this.quantidadesItens[id] || 1;
                        if (!item || quantidade < 1) return sum;
                        const custoUnitario = parseFloat(item.custo_por_unidade || 0);
                        return sum + (quantidade * custoUnitario);
                    }, 0);

                    // Calcula a quantidade total de itens extras
                    const quantidadeTotalItensExtras = this.selectedItens.reduce((sum, id) => {
                        const quantidade = this.quantidadesItens[id] || 1;
                        return sum + (quantidade < 1 ? 0 : quantidade);
                    }, 0);

                    // Calcula o custo total da equipe
                    const custoFuncionarios = this.selectedFuncionarios.reduce((sum, id) => sum + (this.valoresFuncionarios[id] || 0), 0);

                    // Consolida os insumos dos coquetéis
                    this.selectedCoqueteis.forEach(coquetelId => {
                        const coquetel = this.coqueteis.find(c => c.id === coquetelId);
                        if (!coquetel || !coquetel.itens) return;
                        const quantidade = this.quantidadesCoqueteis[coquetelId] || 1;
                        if (quantidade < 1) return;

                        coquetel.itens.forEach(insumo => {
                            const quantidadeBase = parseFloat(insumo.pivot.quantidade || 0);
                            const custoUnitarioInsumo = parseFloat(insumo.custo_por_unidade || 0);
                            const quantidadeResultante = quantidadeBase * quantidade;
                            const custoResultante = quantidadeResultante * custoUnitarioInsumo;

                            if (!insumosMap.has(insumo.id)) {
                                insumosMap.set(insumo.id, {
                                    id: insumo.id,
                                    nome: insumo.nome,
                                    unidade: insumo.unidade_medida,
                                    quantidadeTotal: 0,
                                    custoTotal: 0,
                                    detalhes: [],
                                    origem: 'Coquetel'
                                });
                            }

                            const insumoConsolidado = insumosMap.get(insumo.id);
                            insumoConsolidado.quantidadeTotal += quantidadeResultante;
                            insumoConsolidado.custoTotal += custoResultante;
                            insumoConsolidado.detalhes.push({
                                origemNome: coquetel.nome,
                                calculo: `${quantidadeBase.toFixed(2)} ${insumo.unidade_medida} × ${quantidade} = ${quantidadeResultante.toFixed(2)} ${insumo.unidade_medida}`
                            });
                        });
                    });

                    // Consolida os insumos dos itens extras
                    this.selectedItens.forEach(itemId => {
                        const item = this.itens.find(i => i.id === itemId);
                        if (!item) return;
                        const quantidade = this.quantidadesItens[itemId] || 1;
                        if (quantidade < 1) return;

                        const custoUnitario = parseFloat(item.custo_por_unidade || 0);
                        const custoTotalItem = quantidade * custoUnitario;

                        if (!insumosMap.has(item.id)) {
                            insumosMap.set(item.id, {
                                id: item.id,
                                nome: item.nome,
                                unidade: item.unidade_medida,
                                quantidadeTotal: 0,
                                custoTotal: 0,
                                detalhes: [],
                                origem: 'Item Extra'
                            });
                        }

                        const insumoConsolidado = insumosMap.get(item.id);
                        insumoConsolidado.quantidadeTotal += quantidade;
                        insumoConsolidado.custoTotal += custoTotalItem;
                        insumoConsolidado.detalhes.push({
                            origemNome: 'Item Extra',
                            calculo: `${quantidade} ${item.unidade_medida} × ${this.formatCurrency(custoUnitario)} = ${this.formatCurrency(custoTotalItem)}`
                        });
                    });

                    // Atualiza o objeto de resumo com todos os valores calculados
                    this.resumo.custoCoqueteis = custoCoqueteis;
                    this.resumo.quantidadeTotalCoqueteis = quantidadeTotalCoqueteis;
                    this.resumo.custoItensExtras = custoItensExtras;
                    this.resumo.quantidadeTotalItensExtras = quantidadeTotalItensExtras;
                    this.resumo.custoFuncionarios = custoFuncionarios;
                    this.resumo.custoTotalEvento = custoCoqueteis + custoItensExtras + custoFuncionarios;

                    this.resumo.insumosConsolidados = Array.from(insumosMap.values()).sort((a, b) => a.nome.localeCompare(b.nome));
                    this.resumo.funcionariosSelecionados = this.selectedFuncionarios.map(id => {
                        const func = this.funcionarios.find(f => f.id === id);
                        return {
                            id: id,
                            nome: func?.nome_completo || 'N/A',
                            cargo: func?.cargo?.nome || '',
                            valor: this.valoresFuncionarios[id] || 0
                        };
                    }).sort((a, b) => a.nome.localeCompare(b.nome));
                },

                // Formata um número para a moeda brasileira (BRL)
                formatCurrency(value) {
                    if (typeof value !== 'number') value = 0;
                    return value.toLocaleString('pt-BR', {
                        style: 'currency',
                        currency: 'BRL'
                    });
                },

                // Alterna entre visualização completa e apenas resumo
                toggleResumoView() {
                    this.mostrarApenasResumo = !this.mostrarApenasResumo;
                }
            }
        }
    </script>
</x-app-layout>