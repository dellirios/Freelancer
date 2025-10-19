<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Cadastrar Funcionário') }}
            </h2>
            <a href="{{ route('funcionarios.index') }}" 
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Voltar
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    @if($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('funcionarios.store') }}" class="space-y-6">
                        @csrf

                        <!-- Dados Pessoais -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Dados Pessoais</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="nome_completo" class="block text-sm font-medium text-gray-700">Nome Completo *</label>
                                    <input type="text" name="nome_completo" id="nome_completo" 
                                           value="{{ old('nome_completo') }}" required
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="cpf" class="block text-sm font-medium text-gray-700">CPF</label>
                                    <input type="text" name="cpf" id="cpf" 
                                           value="{{ old('cpf') }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="rg" class="block text-sm font-medium text-gray-700">RG</label>
                                    <input type="text" name="rg" id="rg" 
                                           value="{{ old('rg') }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="rg_orgao_emissor" class="block text-sm font-medium text-gray-700">Órgão Emissor RG</label>
                                    <input type="text" name="rg_orgao_emissor" id="rg_orgao_emissor" 
                                           value="{{ old('rg_orgao_emissor') }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700">Email *</label>
                                    <input type="email" name="email" id="email" 
                                           value="{{ old('email') }}" required
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="data_nascimento" class="block text-sm font-medium text-gray-700">Data de Nascimento *</label>
                                    <input type="date" name="data_nascimento" id="data_nascimento" 
                                           value="{{ old('data_nascimento') }}" required
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>
                        </div>

                        <!-- Contato -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Contato</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="telefone_principal" class="block text-sm font-medium text-gray-700">Telefone Principal *</label>
                                    <input type="text" name="telefone_principal" id="telefone_principal" 
                                           value="{{ old('telefone_principal') }}" required
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="telefones_adicionais" class="block text-sm font-medium text-gray-700">Telefones Adicionais</label>
                                    <textarea name="telefones_adicionais" id="telefones_adicionais" rows="2"
                                           placeholder="Digite telefones adicionais separados por vírgula"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('telefones_adicionais') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Endereço -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Endereço</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="md:col-span-2">
                                    <label for="endereco_rua" class="block text-sm font-medium text-gray-700">Rua</label>
                                    <input type="text" name="endereco_rua" id="endereco_rua" 
                                           value="{{ old('endereco_rua') }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="endereco_numero" class="block text-sm font-medium text-gray-700">Número</label>
                                    <input type="text" name="endereco_numero" id="endereco_numero" 
                                           value="{{ old('endereco_numero') }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="endereco_complemento" class="block text-sm font-medium text-gray-700">Complemento</label>
                                    <input type="text" name="endereco_complemento" id="endereco_complemento" 
                                           value="{{ old('endereco_complemento') }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="endereco_bairro" class="block text-sm font-medium text-gray-700">Bairro</label>
                                    <input type="text" name="endereco_bairro" id="endereco_bairro" 
                                           value="{{ old('endereco_bairro') }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="endereco_cidade" class="block text-sm font-medium text-gray-700">Cidade</label>
                                    <input type="text" name="endereco_cidade" id="endereco_cidade" 
                                           value="{{ old('endereco_cidade') }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="endereco_estado" class="block text-sm font-medium text-gray-700">Estado</label>
                                    <select name="endereco_estado" id="endereco_estado"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Selecione</option>
                                        <option value="AC" {{ old('endereco_estado') == 'AC' ? 'selected' : '' }}>AC</option>
                                        <option value="AL" {{ old('endereco_estado') == 'AL' ? 'selected' : '' }}>AL</option>
                                        <option value="AP" {{ old('endereco_estado') == 'AP' ? 'selected' : '' }}>AP</option>
                                        <option value="AM" {{ old('endereco_estado') == 'AM' ? 'selected' : '' }}>AM</option>
                                        <option value="BA" {{ old('endereco_estado') == 'BA' ? 'selected' : '' }}>BA</option>
                                        <option value="CE" {{ old('endereco_estado') == 'CE' ? 'selected' : '' }}>CE</option>
                                        <option value="DF" {{ old('endereco_estado') == 'DF' ? 'selected' : '' }}>DF</option>
                                        <option value="ES" {{ old('endereco_estado') == 'ES' ? 'selected' : '' }}>ES</option>
                                        <option value="GO" {{ old('endereco_estado') == 'GO' ? 'selected' : '' }}>GO</option>
                                        <option value="MA" {{ old('endereco_estado') == 'MA' ? 'selected' : '' }}>MA</option>
                                        <option value="MT" {{ old('endereco_estado') == 'MT' ? 'selected' : '' }}>MT</option>
                                        <option value="MS" {{ old('endereco_estado') == 'MS' ? 'selected' : '' }}>MS</option>
                                        <option value="MG" {{ old('endereco_estado') == 'MG' ? 'selected' : '' }}>MG</option>
                                        <option value="PA" {{ old('endereco_estado') == 'PA' ? 'selected' : '' }}>PA</option>
                                        <option value="PB" {{ old('endereco_estado') == 'PB' ? 'selected' : '' }}>PB</option>
                                        <option value="PR" {{ old('endereco_estado') == 'PR' ? 'selected' : '' }}>PR</option>
                                        <option value="PE" {{ old('endereco_estado') == 'PE' ? 'selected' : '' }}>PE</option>
                                        <option value="PI" {{ old('endereco_estado') == 'PI' ? 'selected' : '' }}>PI</option>
                                        <option value="RJ" {{ old('endereco_estado') == 'RJ' ? 'selected' : '' }}>RJ</option>
                                        <option value="RN" {{ old('endereco_estado') == 'RN' ? 'selected' : '' }}>RN</option>
                                        <option value="RS" {{ old('endereco_estado') == 'RS' ? 'selected' : '' }}>RS</option>
                                        <option value="RO" {{ old('endereco_estado') == 'RO' ? 'selected' : '' }}>RO</option>
                                        <option value="RR" {{ old('endereco_estado') == 'RR' ? 'selected' : '' }}>RR</option>
                                        <option value="SC" {{ old('endereco_estado') == 'SC' ? 'selected' : '' }}>SC</option>
                                        <option value="SP" {{ old('endereco_estado') == 'SP' ? 'selected' : '' }}>SP</option>
                                        <option value="SE" {{ old('endereco_estado') == 'SE' ? 'selected' : '' }}>SE</option>
                                        <option value="TO" {{ old('endereco_estado') == 'TO' ? 'selected' : '' }}>TO</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label for="endereco_cep" class="block text-sm font-medium text-gray-700">CEP</label>
                                    <input type="text" name="endereco_cep" id="endereco_cep" 
                                           value="{{ old('endereco_cep') }}" maxlength="8"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>
                        </div>

                        <!-- Dados Profissionais -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Dados Profissionais</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="cargo_id" class="block text-sm font-medium text-gray-700">Cargo *</label>
                                    <div class="flex space-x-2">
                                        <select name="cargo_id" id="cargo_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                            <option value="">Selecione um cargo</option>
                                            @foreach($cargos as $cargo)
                                                <option value="{{ $cargo->id }}" {{ old('cargo_id') == $cargo->id ? 'selected' : '' }}>
                                                    {{ $cargo->nome }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="button" onclick="openCargoModal()" class="mt-1 inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="data_admissao" class="block text-sm font-medium text-gray-700">Data de Admissão *</label>
                                    <input type="date" name="data_admissao" id="data_admissao" 
                                           value="{{ old('data_admissao') }}" required
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="vinculo_empregaticio" class="block text-sm font-medium text-gray-700">Vínculo Empregatício *</label>
                                    <select name="vinculo_empregaticio" id="vinculo_empregaticio" required
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Selecione</option>
                                        <option value="clt" {{ old('vinculo_empregaticio') == 'clt' ? 'selected' : '' }}>CLT</option>
                                        <option value="pj" {{ old('vinculo_empregaticio') == 'pj' ? 'selected' : '' }}>PJ</option>
                                        <option value="autonomo" {{ old('vinculo_empregaticio') == 'autonomo' ? 'selected' : '' }}>Autônomo</option>
                                        <option value="temporario" {{ old('vinculo_empregaticio') == 'temporario' ? 'selected' : '' }}>Temporário</option>
                                        <option value="estagiario" {{ old('vinculo_empregaticio') == 'estagiario' ? 'selected' : '' }}>Estagiário</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label for="forma_pagamento" class="block text-sm font-medium text-gray-700">Forma de Pagamento *</label>
                                    <select name="forma_pagamento" id="forma_pagamento" required
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Selecione</option>
                                        <option value="diaria" {{ old('forma_pagamento') == 'diaria' ? 'selected' : '' }}>Diária</option>
                                        <option value="mensal" {{ old('forma_pagamento') == 'mensal' ? 'selected' : '' }}>Mensal</option>
                                        <option value="comissionado" {{ old('forma_pagamento') == 'comissionado' ? 'selected' : '' }}>Comissionado</option>
                                        <option value="misto" {{ old('forma_pagamento') == 'misto' ? 'selected' : '' }}>Misto</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label for="valor_base" class="block text-sm font-medium text-gray-700">Salário Base *</label>
                                    <input type="number" name="valor_base" id="valor_base" 
                                           value="{{ old('valor_base') }}" required step="0.01" min="0"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
                                    <select name="status" id="status" required
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Selecione</option>
                                        @php
                                            $statusOptions = ['ativo' => 'Ativo', 'inativo' => 'Inativo', 'treinamento' => 'Treinamento', 'ferias' => 'Férias', 'licenca' => 'Licença', 'desligado' => 'Desligado'];
                                        @endphp
                                        @foreach($statusOptions as $value => $label)
                                            <option value="{{ $value }}" {{ old('status') == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="flex items-center">
                                    <input type="checkbox" name="pode_acessar_sistema" id="pode_acessar_sistema" 
                                           value="1" {{ old('pode_acessar_sistema') ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <label for="pode_acessar_sistema" class="ml-2 block text-sm text-gray-900">
                                        Pode acessar o sistema
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Senha de Acesso -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Senha de Acesso</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="password" class="block text-sm font-medium text-gray-700">Senha *</label>
                                    <input type="password" name="password" id="password" required
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmar Senha *</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" required
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>
                        </div>

                        <!-- Uniformes -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-medium text-gray-900">Uniformes</h3>
                                <button type="button" onclick="openUniformeModal()" 
                                        class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-sm">
                                    + Adicionar Novo
                                </button>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                @foreach($uniformes as $uniforme)
                                    <div class="flex items-center">
                                        <input type="checkbox" name="uniformes[]" id="uniforme_{{ $uniforme->id }}" 
                                               value="{{ $uniforme->id }}" 
                                               {{ in_array($uniforme->id, old('uniformes', [])) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <label for="uniforme_{{ $uniforme->id }}" class="ml-2 block text-sm text-gray-900">
                                            {{ $uniforme->nome }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Treinamentos -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-medium text-gray-900">Treinamentos</h3>
                                <button type="button" onclick="openTreinamentoModal()" 
                                        class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-sm">
                                    + Adicionar Novo
                                </button>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($treinamentos as $treinamento)
                                    <div class="flex items-center">
                                        <input type="checkbox" name="treinamentos[]" id="treinamento_{{ $treinamento->id }}" 
                                               value="{{ $treinamento->id }}" 
                                               {{ in_array($treinamento->id, old('treinamentos', [])) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <label for="treinamento_{{ $treinamento->id }}" class="ml-2 block text-sm text-gray-900">
                                            {{ $treinamento->nome }}
                                            @if($treinamento->obrigatorio)
                                                <span class="text-red-500">*</span>
                                            @endif
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- EPIs -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-medium text-gray-900">EPIs (Equipamentos de Proteção Individual)</h3>
                                <button type="button" onclick="openEpiModal()" 
                                        class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-sm">
                                    + Adicionar Novo
                                </button>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                @foreach($epis as $epi)
                                    <div class="flex items-center">
                                        <input type="checkbox" name="epis[]" id="epi_{{ $epi->id }}" 
                                               value="{{ $epi->id }}" 
                                               {{ in_array($epi->id, old('epis', [])) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <label for="epi_{{ $epi->id }}" class="ml-2 block text-sm text-gray-900">
                                            {{ $epi->nome }}
                                            @if($epi->obrigatorio)
                                                <span class="text-red-500">*</span>
                                            @endif
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Botões -->
                        <div class="flex justify-end space-x-4">
                            <a href="{{ route('funcionarios.index') }}" 
                               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Cadastrar Funcionário
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Uniformes -->
    <div id="uniformeModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Cadastrar Novo Uniforme</h3>
                    <button type="button" onclick="closeUniformeModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="uniformeForm" class="space-y-4">
                    @csrf
                    <div>
                        <label for="uniforme_nome" class="block text-sm font-medium text-gray-700">Nome *</label>
                        <input type="text" id="uniforme_nome" name="nome" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="uniforme_descricao" class="block text-sm font-medium text-gray-700">Descrição</label>
                        <textarea id="uniforme_descricao" name="descricao" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <div>
                        <label for="uniforme_categoria" class="block text-sm font-medium text-gray-700">Categoria *</label>
                        <select id="uniforme_categoria" name="categoria" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Selecione</option>
                            <option value="Camisa">Camisa</option>
                            <option value="Calça">Calça</option>
                            <option value="Sapato">Sapato</option>
                            <option value="Acessório">Acessório</option>
                        </select>
                    </div>
                    <div>
                        <label for="uniforme_preco" class="block text-sm font-medium text-gray-700">Preço Unitário</label>
                        <input type="number" id="uniforme_preco" name="preco_unitario" step="0.01" min="0"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" onclick="closeUniformeModal()" 
                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Cancelar
                        </button>
                        <button type="submit" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Salvar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para Treinamentos -->
    <div id="treinamentoModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Cadastrar Novo Treinamento</h3>
                    <button type="button" onclick="closeTreinamentoModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="treinamentoForm" class="space-y-4">
                    @csrf
                    <div>
                        <label for="treinamento_nome" class="block text-sm font-medium text-gray-700">Nome *</label>
                        <input type="text" id="treinamento_nome" name="nome" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="treinamento_descricao" class="block text-sm font-medium text-gray-700">Descrição</label>
                        <textarea id="treinamento_descricao" name="descricao" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <div>
                        <label for="treinamento_categoria" class="block text-sm font-medium text-gray-700">Categoria *</label>
                        <select id="treinamento_categoria" name="categoria" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Selecione</option>
                            <option value="Segurança">Segurança</option>
                            <option value="Técnico">Técnico</option>
                            <option value="Comportamental">Comportamental</option>
                            <option value="Operacional">Operacional</option>
                        </select>
                    </div>
                    <div>
                        <label for="treinamento_carga_horaria" class="block text-sm font-medium text-gray-700">Carga Horária (horas) *</label>
                        <input type="number" id="treinamento_carga_horaria" name="carga_horaria" required min="1"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="treinamento_instrutor" class="block text-sm font-medium text-gray-700">Instrutor</label>
                        <input type="text" id="treinamento_instrutor" name="instrutor"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" id="treinamento_obrigatorio" name="obrigatorio" value="1"
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <label for="treinamento_obrigatorio" class="ml-2 block text-sm text-gray-900">
                            Treinamento Obrigatório
                        </label>
                    </div>
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" onclick="closeTreinamentoModal()" 
                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Cancelar
                        </button>
                        <button type="submit" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Salvar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para EPIs -->
    <div id="epiModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Cadastrar Novo EPI</h3>
                    <button type="button" onclick="closeEpiModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="epiForm" class="space-y-4">
                    @csrf
                    <div>
                        <label for="epi_nome" class="block text-sm font-medium text-gray-700">Nome *</label>
                        <input type="text" id="epi_nome" name="nome" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="epi_descricao" class="block text-sm font-medium text-gray-700">Descrição</label>
                        <textarea id="epi_descricao" name="descricao" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <div>
                        <label for="epi_categoria" class="block text-sm font-medium text-gray-700">Categoria *</label>
                        <select id="epi_categoria" name="categoria" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Selecione</option>
                            <option value="Proteção da Cabeça">Proteção da Cabeça</option>
                            <option value="Proteção dos Olhos">Proteção dos Olhos</option>
                            <option value="Proteção Auditiva">Proteção Auditiva</option>
                            <option value="Proteção Respiratória">Proteção Respiratória</option>
                            <option value="Proteção das Mãos">Proteção das Mãos</option>
                            <option value="Proteção dos Pés">Proteção dos Pés</option>
                            <option value="Proteção do Corpo">Proteção do Corpo</option>
                        </select>
                    </div>
                    <div>
                        <label for="epi_certificacao" class="block text-sm font-medium text-gray-700">Certificação (CA)</label>
                        <input type="text" id="epi_certificacao" name="certificacao"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="epi_preco" class="block text-sm font-medium text-gray-700">Preço Unitário</label>
                        <input type="number" id="epi_preco" name="preco_unitario" step="0.01" min="0"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" onclick="closeEpiModal()" 
                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Cancelar
                        </button>
                        <button type="submit" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Salvar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para Cargo -->
    <div id="cargoModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Cadastrar Novo Cargo</h3>
                    <button type="button" onclick="closeCargoModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="cargoForm" class="space-y-4">
                    @csrf
                    <div>
                        <label for="cargo_nome" class="block text-sm font-medium text-gray-700">Nome *</label>
                        <input type="text" id="cargo_nome" name="nome" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="cargo_descricao" class="block text-sm font-medium text-gray-700">Descrição</label>
                        <textarea id="cargo_descricao" name="descricao" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <div>
                        <label for="cargo_nivel_acesso" class="block text-sm font-medium text-gray-700">Nível de Acesso</label>
                        <select id="cargo_nivel_acesso" name="nivel_acesso" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="basico">Básico</option>
                            <option value="intermediario">Intermediário</option>
                            <option value="avancado">Avançado</option>
                            <option value="gerencial">Gerencial</option>
                        </select>
                    </div>
                    <div>
                        <label for="cargo_quantidade_uniformes" class="block text-sm font-medium text-gray-700">Quantidade de Uniformes</label>
                        <input type="number" id="cargo_quantidade_uniformes" name="quantidade_uniformes" value="1" min="1"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" onclick="closeCargoModal()" 
                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Cancelar
                        </button>
                        <button type="submit" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Salvar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Funções para abrir e fechar modais
        function openUniformeModal() {
            document.getElementById('uniformeModal').classList.remove('hidden');
        }

        function closeUniformeModal() {
            document.getElementById('uniformeModal').classList.add('hidden');
            document.getElementById('uniformeForm').reset();
        }

        function openTreinamentoModal() {
            document.getElementById('treinamentoModal').classList.remove('hidden');
        }

        function closeTreinamentoModal() {
            document.getElementById('treinamentoModal').classList.add('hidden');
            document.getElementById('treinamentoForm').reset();
        }

        function openEpiModal() {
            document.getElementById('epiModal').classList.remove('hidden');
        }

        function closeEpiModal() {
            document.getElementById('epiModal').classList.add('hidden');
            document.getElementById('epiForm').reset();
        }

        function openCargoModal() {
            document.getElementById('cargoModal').classList.remove('hidden');
        }

        function closeCargoModal() {
            document.getElementById('cargoModal').classList.add('hidden');
            document.getElementById('cargoForm').reset();
        }

        // Fechar modal ao clicar fora dele
        window.onclick = function(event) {
            const uniformeModal = document.getElementById('uniformeModal');
            const treinamentoModal = document.getElementById('treinamentoModal');
            const epiModal = document.getElementById('epiModal');
            const cargoModal = document.getElementById('cargoModal');
            
            if (event.target === uniformeModal) {
                closeUniformeModal();
            }
            if (event.target === treinamentoModal) {
                closeTreinamentoModal();
            }
            if (event.target === epiModal) {
                closeEpiModal();
            }
            if (event.target === cargoModal) {
                closeCargoModal();
            }
        }

        // Submissão dos formulários via AJAX
        document.getElementById('uniformeForm').addEventListener('submit', function(e) {
            e.preventDefault();
            submitForm('uniformes', this, 'uniformeModal');
        });

        document.getElementById('treinamentoForm').addEventListener('submit', function(e) {
            e.preventDefault();
            submitForm('treinamentos', this, 'treinamentoModal');
        });

        document.getElementById('epiForm').addEventListener('submit', function(e) {
            e.preventDefault();
            submitForm('epis', this, 'epiModal');
        });

        document.getElementById('cargoForm').addEventListener('submit', function(e) {
            e.preventDefault();
            submitCargoForm(this);
        });

        function submitForm(endpoint, form, modalId) {
            const formData = new FormData(form);
            
            fetch(`/${endpoint}`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Fechar modal
                    document.getElementById(modalId).classList.add('hidden');
                    form.reset();
                    
                    // Recarregar a seção correspondente
                    location.reload();
                } else {
                    alert('Erro ao salvar: ' + (data.message || 'Erro desconhecido'));
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                alert('Erro ao salvar. Tente novamente.');
            });
        }

        function submitCargoForm(form) {
            const formData = new FormData(form);
            
            fetch('/cargos', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Fechar modal
                    closeCargoModal();
                    
                    // Adicionar novo cargo ao select
                    const cargoSelect = document.getElementById('cargo_id');
                    const newOption = document.createElement('option');
                    newOption.value = data.cargo.id;
                    newOption.textContent = data.cargo.nome;
                    newOption.selected = true;
                    cargoSelect.appendChild(newOption);
                } else {
                    alert('Erro ao salvar cargo: ' + (data.message || 'Erro desconhecido'));
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                alert('Erro ao salvar cargo. Tente novamente.');
            });
        }
    </script>
</x-app-layout>