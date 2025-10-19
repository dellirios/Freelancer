<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Funcionário') }} - {{ $funcionario->nome_completo }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('funcionarios.show', $funcionario) }}" 
                   class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Ver Detalhes
                </a>
                <a href="{{ route('funcionarios.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Voltar
                </a>
            </div>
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

                    <form method="POST" action="{{ route('funcionarios.update', $funcionario) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Dados Pessoais -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Dados Pessoais</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="nome_completo" class="block text-sm font-medium text-gray-700">Nome Completo *</label>
                                    <input type="text" name="nome_completo" id="nome_completo" 
                                           value="{{ old('nome_completo', $funcionario->nome_completo) }}" required
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="cpf" class="block text-sm font-medium text-gray-700">CPF</label>
                                    <input type="text" name="cpf" id="cpf" 
                                           value="{{ old('cpf', $funcionario->cpf) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="rg" class="block text-sm font-medium text-gray-700">RG</label>
                                    <input type="text" name="rg" id="rg" 
                                           value="{{ old('rg', $funcionario->rg) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="rg_orgao_emissor" class="block text-sm font-medium text-gray-700">Órgão Emissor RG</label>
                                    <input type="text" name="rg_orgao_emissor" id="rg_orgao_emissor" 
                                           value="{{ old('rg_orgao_emissor', $funcionario->rg_orgao_emissor) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700">Email *</label>
                                    <input type="email" name="email" id="email" 
                                           value="{{ old('email', $funcionario->email) }}" required
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="data_nascimento" class="block text-sm font-medium text-gray-700">Data de Nascimento *</label>
                                    <input type="date" name="data_nascimento" id="data_nascimento" 
                                           value="{{ old('data_nascimento', $funcionario->data_nascimento?->format('Y-m-d')) }}" required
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
                                           value="{{ old('telefone_principal', $funcionario->telefone_principal) }}" required
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="telefones_adicionais" class="block text-sm font-medium text-gray-700">Telefones Adicionais</label>
                                    <textarea name="telefones_adicionais" id="telefones_adicionais" rows="2"
                                           placeholder="Digite telefones adicionais separados por vírgula"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('telefones_adicionais', $funcionario->telefones_adicionais) }}</textarea>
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
                                           value="{{ old('endereco_rua', $funcionario->endereco_rua) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="endereco_numero" class="block text-sm font-medium text-gray-700">Número</label>
                                    <input type="text" name="endereco_numero" id="endereco_numero" 
                                           value="{{ old('endereco_numero', $funcionario->endereco_numero) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="endereco_complemento" class="block text-sm font-medium text-gray-700">Complemento</label>
                                    <input type="text" name="endereco_complemento" id="endereco_complemento" 
                                           value="{{ old('endereco_complemento', $funcionario->endereco_complemento) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="endereco_bairro" class="block text-sm font-medium text-gray-700">Bairro</label>
                                    <input type="text" name="endereco_bairro" id="endereco_bairro" 
                                           value="{{ old('endereco_bairro', $funcionario->endereco_bairro) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="endereco_cidade" class="block text-sm font-medium text-gray-700">Cidade</label>
                                    <input type="text" name="endereco_cidade" id="endereco_cidade" 
                                           value="{{ old('endereco_cidade', $funcionario->endereco_cidade) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="endereco_estado" class="block text-sm font-medium text-gray-700">Estado</label>
                                    <select name="endereco_estado" id="endereco_estado"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Selecione</option>
                                        @php
                                            $estados = ['AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'];
                                        @endphp
                                        @foreach($estados as $estado)
                                            <option value="{{ $estado }}" {{ old('endereco_estado', $funcionario->endereco_estado) == $estado ? 'selected' : '' }}>
                                                {{ $estado }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div>
                                    <label for="endereco_cep" class="block text-sm font-medium text-gray-700">CEP</label>
                                    <input type="text" name="endereco_cep" id="endereco_cep" 
                                           value="{{ old('endereco_cep', $funcionario->endereco_cep) }}" maxlength="8"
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
                                    <select name="cargo_id" id="cargo_id" required
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Selecione um cargo</option>
                                        @foreach($cargos as $cargo)
                                            <option value="{{ $cargo->id }}" {{ old('cargo_id', $funcionario->cargo_id) == $cargo->id ? 'selected' : '' }}>
                                                {{ $cargo->nome }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div>
                                    <label for="data_admissao" class="block text-sm font-medium text-gray-700">Data de Admissão *</label>
                                    <input type="date" name="data_admissao" id="data_admissao" 
                                           value="{{ old('data_admissao', $funcionario->data_admissao?->format('Y-m-d')) }}" required
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                
                                <div>
                                    <label for="vinculo_empregaticio" class="block text-sm font-medium text-gray-700">Vínculo Empregatício *</label>
                                    <select name="vinculo_empregaticio" id="vinculo_empregaticio" required
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Selecione</option>
                                        @php
                                            $vinculos = ['clt' => 'CLT', 'pj' => 'PJ', 'autonomo' => 'Autônomo', 'temporario' => 'Temporário', 'estagiario' => 'Estagiário'];
                                        @endphp
                                        @foreach($vinculos as $value => $label)
                                            <option value="{{ $value }}" {{ old('vinculo_empregaticio', $funcionario->vinculo_empregaticio) == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div>
                                    <label for="forma_pagamento" class="block text-sm font-medium text-gray-700">Forma de Pagamento *</label>
                                    <select name="forma_pagamento" id="forma_pagamento" required
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Selecione</option>
                                        @php
                                            $formas = ['diaria' => 'Diária', 'mensal' => 'Mensal', 'comissionado' => 'Comissionado', 'misto' => 'Misto'];
                                        @endphp
                                        @foreach($formas as $value => $label)
                                            <option value="{{ $value }}" {{ old('forma_pagamento', $funcionario->forma_pagamento) == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div>
                                    <label for="valor_base" class="block text-sm font-medium text-gray-700">Salário Base *</label>
                                    <input type="number" name="valor_base" id="valor_base" 
                                           value="{{ old('valor_base', $funcionario->valor_base) }}" required step="0.01" min="0"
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
                                            <option value="{{ $value }}" {{ old('status', $funcionario->status) == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="flex items-center">
                                    <input type="checkbox" name="pode_acessar_sistema" id="pode_acessar_sistema" 
                                           value="1" {{ old('pode_acessar_sistema', $funcionario->pode_acessar_sistema) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <label for="pode_acessar_sistema" class="ml-2 block text-sm text-gray-900">
                                        Pode acessar o sistema
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Uniformes -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Uniformes</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                @foreach($uniformes as $uniforme)
                                    <div class="flex items-center">
                                        <input type="checkbox" name="uniformes[]" id="uniforme_{{ $uniforme->id }}" 
                                               value="{{ $uniforme->id }}" 
                                               {{ in_array($uniforme->id, old('uniformes', $funcionario->uniformes->pluck('id')->toArray())) ? 'checked' : '' }}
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
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Treinamentos</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($treinamentos as $treinamento)
                                    <div class="flex items-center">
                                        <input type="checkbox" name="treinamentos[]" id="treinamento_{{ $treinamento->id }}" 
                                               value="{{ $treinamento->id }}" 
                                               {{ in_array($treinamento->id, old('treinamentos', $funcionario->treinamentos->pluck('id')->toArray())) ? 'checked' : '' }}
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
                            <h3 class="text-lg font-medium text-gray-900 mb-4">EPIs (Equipamentos de Proteção Individual)</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                @foreach($epis as $epi)
                                    <div class="flex items-center">
                                        <input type="checkbox" name="epis[]" id="epi_{{ $epi->id }}" 
                                               value="{{ $epi->id }}" 
                                               {{ in_array($epi->id, old('epis', $funcionario->epis->pluck('id')->toArray())) ? 'checked' : '' }}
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
                            <a href="{{ route('funcionarios.show', $funcionario) }}" 
                               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Atualizar Funcionário
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>