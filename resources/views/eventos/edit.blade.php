<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Evento: ') . $evento->nome }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('eventos.show', $evento) }}" 
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Ver Evento
                </a>
                <a href="{{ route('eventos.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Voltar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Mensagens de Erro -->
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('eventos.update', $evento) }}" method="POST" 
                          x-data="eventoForm()" 
                          @submit="validateForm">
                        @csrf
                        @method('PUT')

                        <!-- Informações Básicas -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informações Básicas</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Nome -->
                                <div class="md:col-span-2">
                                    <x-input-label for="nome" :value="__('Nome do Evento')" />
                                    <x-text-input id="nome" 
                                                  name="nome" 
                                                  type="text" 
                                                  class="mt-1 block w-full" 
                                                  :value="old('nome', $evento->nome)" 
                                                  required 
                                                  autofocus 
                                                  placeholder="Ex: Festa de Aniversário" />
                                    <x-input-error class="mt-2" :messages="$errors->get('nome')" />
                                </div>

                                <!-- Data e Hora -->
                                <div>
                                    <x-input-label for="data_evento" :value="__('Data e Hora')" />
                                    <x-text-input id="data_evento" 
                                                  name="data_evento" 
                                                  type="datetime-local" 
                                                  class="mt-1 block w-full" 
                                                  :value="old('data_evento', $evento->data_evento->format('Y-m-d\TH:i'))" 
                                                  required />
                                    <x-input-error class="mt-2" :messages="$errors->get('data_evento')" />
                                </div>

                                <!-- Número de Participantes -->
                                <div>
                                    <x-input-label for="numero_participantes" :value="__('Número de Participantes')" />
                                    <x-text-input id="numero_participantes" 
                                                  name="numero_participantes" 
                                                  type="number" 
                                                  class="mt-1 block w-full" 
                                                  :value="old('numero_participantes', $evento->numero_participantes)" 
                                                  min="1" 
                                                  placeholder="Ex: 50" />
                                    <x-input-error class="mt-2" :messages="$errors->get('numero_participantes')" />
                                </div>

                                <!-- Local -->
                                <div class="md:col-span-2">
                                    <x-input-label for="local" :value="__('Local')" />
                                    <x-text-input id="local" 
                                                  name="local" 
                                                  type="text" 
                                                  class="mt-1 block w-full" 
                                                  :value="old('local', $evento->local)" 
                                                  placeholder="Ex: Salão de Festas do Condomínio" />
                                    <x-input-error class="mt-2" :messages="$errors->get('local')" />
                                </div>

                                <!-- Status -->
                                <div>
                                    <x-input-label for="status" :value="__('Status')" />
                                    <select id="status" 
                                            name="status" 
                                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" 
                                            required>
                                        <option value="planejado" {{ old('status', $evento->status) === 'planejado' ? 'selected' : '' }}>Planejado</option>
                                        <option value="em_andamento" {{ old('status', $evento->status) === 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                                        <option value="concluido" {{ old('status', $evento->status) === 'concluido' ? 'selected' : '' }}>Concluído</option>
                                        <option value="cancelado" {{ old('status', $evento->status) === 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                                    </select>
                                    <x-input-error class="mt-2" :messages="$errors->get('status')" />
                                </div>

                                <!-- Orçamento -->
                                <div>
                                    <x-input-label for="orcamento" :value="__('Orçamento (R$)')" />
                                    <x-text-input id="orcamento" 
                                                  name="orcamento" 
                                                  type="number" 
                                                  step="0.01" 
                                                  class="mt-1 block w-full" 
                                                  :value="old('orcamento', $evento->orcamento)" 
                                                  min="0" 
                                                  placeholder="Ex: 1500.00" />
                                    <x-input-error class="mt-2" :messages="$errors->get('orcamento')" />
                                </div>

                                <!-- Descrição -->
                                <div class="md:col-span-2">
                                    <x-input-label for="descricao" :value="__('Descrição')" />
                                    <textarea id="descricao" 
                                              name="descricao" 
                                              rows="4" 
                                              class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" 
                                              placeholder="Descreva os detalhes do evento...">{{ old('descricao', $evento->descricao) }}</textarea>
                                    <x-input-error class="mt-2" :messages="$errors->get('descricao')" />
                                </div>
                            </div>
                        </div>

                        <!-- Seleção de Coquetéis -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Coquetéis do Evento</h3>
                            
                            <div class="space-y-4">
                                @if($coqueteis->count() > 0)
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                        @foreach($coqueteis as $coquetel)
                                            @php
                                                $eventoCoquetel = $evento->coqueteis->where('id', $coquetel->id)->first();
                                                $isSelected = $eventoCoquetel !== null;
                                                $quantidade = $isSelected ? $eventoCoquetel->pivot->quantidade_coquetel : 1;
                                            @endphp
                                            
                                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors {{ $isSelected ? 'bg-blue-50 border-blue-200' : '' }}">
                                                <div class="flex items-start space-x-3">
                                                    <input type="checkbox" 
                                                           id="coquetel_{{ $coquetel->id }}" 
                                                           name="coqueteis[{{ $coquetel->id }}][id]" 
                                                           value="{{ $coquetel->id }}" 
                                                           class="mt-1 rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                                           x-model="selectedCoqueteis"
                                                           :value="{{ $coquetel->id }}"
                                                           {{ $isSelected ? 'checked' : '' }}>
                                                    
                                                    <div class="flex-1">
                                                        <label for="coquetel_{{ $coquetel->id }}" class="block text-sm font-medium text-gray-900 cursor-pointer">
                                                            {{ $coquetel->nome }}
                                                        </label>
                                                        
                                                        @if($coquetel->descricao)
                                                            <p class="text-xs text-gray-500 mt-1">
                                                                {{ \Illuminate\Support\Str::limit($coquetel->descricao, 60) }}
                                                            </p>
                                                        @endif
                                                        
                                                        <p class="text-xs text-green-600 font-medium mt-1">
                                                            R$ {{ number_format($coquetel->calcularCustoTotal(), 2, ',', '.') }}
                                                        </p>
                                                        
                                                        <!-- Campo de quantidade -->
                                                        <div x-show="selectedCoqueteis.includes({{ $coquetel->id }}) || {{ $isSelected ? 'true' : 'false' }}" 
                                                             x-transition 
                                                             class="mt-2">
                                                            <label class="block text-xs text-gray-600 mb-1">Quantidade:</label>
                                                            <input type="number" 
                                                                   name="coqueteis[{{ $coquetel->id }}][quantidade_coquetel]" 
                                                                   min="1" 
                                                                   value="{{ $quantidade }}" 
                                                                   class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-8 text-gray-500">
                                        <p>Nenhum coquetel disponível.</p>
                                        <a href="{{ route('coqueteis.create') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                            Criar primeiro coquetel
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Botões de Ação -->
                        <div class="flex items-center justify-between">
                            <div class="flex space-x-2">
                                @if($evento->status === 'planejado')
                                    <form action="{{ route('eventos.baixar-estoque', $evento) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded transition duration-200"
                                                onclick="return confirm('Tem certeza que deseja baixar o estoque para este evento?')">
                                            Baixar Estoque
                                        </button>
                                    </form>
                                @endif
                            </div>
                            
                            <div class="flex items-center space-x-4">
                                <a href="{{ route('eventos.show', $evento) }}" 
                                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition duration-200">
                                    Cancelar
                                </a>
                                
                                <x-primary-button type="submit">
                                    {{ __('Atualizar Evento') }}
                                </x-primary-button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Dados do servidor -->
    <script type="application/json" id="evento-data">
        @json($evento->coqueteis->pluck("id")->toArray())
    </script>
    
    <!-- Alpine.js Script -->
    <script>
        // Carrega dados do servidor
        const selectedCoqueteisData = JSON.parse(document.getElementById('evento-data').textContent);
        
        function eventoForm() {
            return {
                selectedCoqueteis: selectedCoqueteisData,
                
                validateForm(event) {
                    // Validações customizadas podem ser adicionadas aqui
                    return true;
                }
            }
        }
    </script>
</x-app-layout>