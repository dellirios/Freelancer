<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detalhes do Funcionário') }} - {{ $funcionario->nome_completo }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('funcionarios.edit', $funcionario) }}" 
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Editar
                </a>
                <a href="{{ route('funcionarios.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Voltar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <!-- Status e Informações Gerais -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h3 class="text-sm font-medium text-blue-800">Status</h3>
                            <p class="text-lg font-semibold text-blue-900">
                                @if($funcionario->ativo)
                                    <span class="text-green-600">Ativo</span>
                                @else
                                    <span class="text-red-600">Inativo</span>
                                @endif
                            </p>
                        </div>
                        
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h3 class="text-sm font-medium text-green-800">Cargo</h3>
                            <p class="text-lg font-semibold text-green-900">{{ $funcionario->cargo->nome ?? 'Não definido' }}</p>
                        </div>
                        
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <h3 class="text-sm font-medium text-purple-800">Tempo de Empresa</h3>
                            <p class="text-lg font-semibold text-purple-900">
                                {{ $funcionario->data_admissao ? $funcionario->data_admissao->diffForHumans() : 'Não informado' }}
                            </p>
                        </div>
                        
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <h3 class="text-sm font-medium text-yellow-800">Salário Atual</h3>
                            <p class="text-lg font-semibold text-yellow-900">
                                R$ {{ number_format($funcionario->valor_base ?? 0, 2, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Dados Pessoais -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Dados Pessoais</h3>
                        
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Nome Completo:</span>
                                <span class="text-sm text-gray-900">{{ $funcionario->nome_completo }}</span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">CPF:</span>
                                <span class="text-sm text-gray-900">{{ $funcionario->cpf }}</span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">RG:</span>
                                <span class="text-sm text-gray-900">{{ $funcionario->rg }} - {{ $funcionario->rg_orgao_emissor }}</span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Email:</span>
                                <span class="text-sm text-gray-900">{{ $funcionario->email }}</span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Data de Nascimento:</span>
                                <span class="text-sm text-gray-900">
                                    {{ $funcionario->data_nascimento ? $funcionario->data_nascimento->format('d/m/Y') : 'Não informado' }}
                                </span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Telefone Principal:</span>
                                <span class="text-sm text-gray-900">{{ $funcionario->telefone_principal }}</span>
                            </div>
                            
                            @if($funcionario->telefones_adicionais)
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-500">Telefones Adicionais:</span>
                                    <span class="text-sm text-gray-900">{{ $funcionario->telefones_adicionais }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Endereço -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Endereço</h3>
                        
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Rua:</span>
                                <span class="text-sm text-gray-900">{{ $funcionario->endereco_rua }}, {{ $funcionario->endereco_numero }}</span>
                            </div>
                            
                            @if($funcionario->endereco_complemento)
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-500">Complemento:</span>
                                    <span class="text-sm text-gray-900">{{ $funcionario->endereco_complemento }}</span>
                                </div>
                            @endif
                            
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Bairro:</span>
                                <span class="text-sm text-gray-900">{{ $funcionario->endereco_bairro }}</span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Cidade/Estado:</span>
                                <span class="text-sm text-gray-900">{{ $funcionario->endereco_cidade }}/{{ $funcionario->endereco_estado }}</span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">CEP:</span>
                                <span class="text-sm text-gray-900">{{ $funcionario->endereco_cep }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dados Profissionais -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Dados Profissionais</h3>
                        
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Cargo:</span>
                                <span class="text-sm text-gray-900">{{ $funcionario->cargo->nome ?? 'Não definido' }}</span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Data de Admissão:</span>
                                <span class="text-sm text-gray-900">
                                    {{ $funcionario->data_admissao ? $funcionario->data_admissao->format('d/m/Y') : 'Não informado' }}
                                </span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Vínculo Empregatício:</span>
                                <span class="text-sm text-gray-900">{{ $funcionario->vinculo_empregaticio }}</span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Forma de Pagamento:</span>
                                <span class="text-sm text-gray-900">{{ $funcionario->forma_pagamento }}</span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Salário Base:</span>
                                <span class="text-sm text-gray-900">R$ {{ number_format($funcionario->valor_base ?? 0, 2, ',', '.') }}</span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Acesso ao Sistema:</span>
                                <span class="text-sm text-gray-900">
                                    @if($funcionario->pode_acessar_sistema)
                                        <span class="text-green-600">Sim</span>
                                    @else
                                        <span class="text-red-600">Não</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Estatísticas -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Estatísticas</h3>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-blue-600">{{ $funcionario->uniformes->count() }}</div>
                                <div class="text-sm text-gray-500">Uniformes</div>
                            </div>
                            
                            <div class="text-center">
                                <div class="text-2xl font-bold text-green-600">{{ $funcionario->treinamentos->count() }}</div>
                                <div class="text-sm text-gray-500">Treinamentos</div>
                            </div>
                            
                            <div class="text-center">
                                <div class="text-2xl font-bold text-yellow-600">{{ $funcionario->epis->count() }}</div>
                                <div class="text-sm text-gray-500">EPIs</div>
                            </div>
                            
                            <div class="text-center">
                                <div class="text-2xl font-bold text-purple-600">{{ $funcionario->ocorrencias->count() }}</div>
                                <div class="text-sm text-gray-500">Ocorrências</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Uniformes -->
            @if($funcionario->uniformes->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Uniformes Atribuídos</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @foreach($funcionario->uniformes as $uniforme)
                                <div class="bg-blue-50 p-3 rounded-lg">
                                    <h4 class="font-medium text-blue-900">{{ $uniforme->nome }}</h4>
                                    @if($uniforme->pivot->data_entrega)
                                        <p class="text-sm text-blue-700">Entregue em: {{ \Carbon\Carbon::parse($uniforme->pivot->data_entrega)->format('d/m/Y') }}</p>
                                    @endif
                                    @if($uniforme->pivot->tamanho)
                                        <p class="text-sm text-blue-700">Tamanho: {{ $uniforme->pivot->tamanho }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Treinamentos -->
            @if($funcionario->treinamentos->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Treinamentos Realizados</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($funcionario->treinamentos as $treinamento)
                                <div class="bg-green-50 p-3 rounded-lg">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-medium text-green-900">{{ $treinamento->nome }}</h4>
                                            @if($treinamento->pivot->data_conclusao)
                                                <p class="text-sm text-green-700">Concluído em: {{ \Carbon\Carbon::parse($treinamento->pivot->data_conclusao)->format('d/m/Y') }}</p>
                                            @endif
                                            @if($treinamento->pivot->data_vencimento)
                                                <p class="text-sm text-green-700">Vence em: {{ \Carbon\Carbon::parse($treinamento->pivot->data_vencimento)->format('d/m/Y') }}</p>
                                            @endif
                                        </div>
                                        @if($treinamento->obrigatorio)
                                            <span class="bg-red-100 text-red-800 text-xs font-medium px-2 py-1 rounded">Obrigatório</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- EPIs -->
            @if($funcionario->epis->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">EPIs Atribuídos</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @foreach($funcionario->epis as $epi)
                                <div class="bg-yellow-50 p-3 rounded-lg">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-medium text-yellow-900">{{ $epi->nome }}</h4>
                                            @if($epi->pivot->data_entrega)
                                                <p class="text-sm text-yellow-700">Entregue em: {{ \Carbon\Carbon::parse($epi->pivot->data_entrega)->format('d/m/Y') }}</p>
                                            @endif
                                            @if($epi->pivot->data_vencimento)
                                                <p class="text-sm text-yellow-700">Vence em: {{ \Carbon\Carbon::parse($epi->pivot->data_vencimento)->format('d/m/Y') }}</p>
                                            @endif
                                        </div>
                                        @if($epi->obrigatorio)
                                            <span class="bg-red-100 text-red-800 text-xs font-medium px-2 py-1 rounded">Obrigatório</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Ocorrências -->
            @if($funcionario->ocorrencias->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Ocorrências</h3>
                        
                        <div class="space-y-4">
                            @foreach($funcionario->ocorrencias->take(5) as $ocorrencia)
                                <div class="bg-red-50 p-3 rounded-lg">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-medium text-red-900">{{ $ocorrencia->tipo }}</h4>
                                            <p class="text-sm text-red-700">{{ $ocorrencia->descricao }}</p>
                                            <p class="text-xs text-red-600">{{ $ocorrencia->created_at->format('d/m/Y H:i') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            
                            @if($funcionario->ocorrencias->count() > 5)
                                <p class="text-sm text-gray-500 text-center">
                                    E mais {{ $funcionario->ocorrencias->count() - 5 }} ocorrência(s)...
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Ações -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Ações</h3>
                    
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('funcionarios.edit', $funcionario) }}" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Editar Funcionário
                        </a>
                        
                        @if($funcionario->ativo)
                            <form method="POST" action="{{ route('funcionarios.destroy', $funcionario) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Tem certeza que deseja inativar este funcionário?')"
                                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                    Inativar Funcionário
                                </button>
                            </form>
                        @endif
                        
                        <a href="{{ route('funcionarios.index') }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Voltar à Lista
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>