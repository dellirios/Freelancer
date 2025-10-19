<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Criar Novo Insumo') }}
            </h2>
            <a href="{{ route('itens.index') }}" 
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                Voltar
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Mensagem de Erro de Validação (Frontend) -->
            <div id="form-error-message" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                <span class="block sm:inline">Por favor, preencha todos os campos obrigatórios.</span>
            </div>

            <!-- Mensagens de Erro do Backend (Sessão) -->
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form id="item-form" action="{{ route('itens.store') }}" method="POST">
                        @csrf

                        <!-- Informações Básicas -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informações Básicas</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Nome -->
                                <div>
                                    <label for="nome" class="block text-sm font-medium text-gray-700 mb-2">Nome do Insumo *</label>
                                    <input type="text" id="nome" name="nome" value="{{ old('nome') }}"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('nome') border-red-500 @enderror"
                                           placeholder="Ex: Vodka Premium" required>
                                    @error('nome')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Categoria -->
                                <div>
                                    <label for="categoria_id" class="block text-sm font-medium text-gray-700 mb-2">Categoria *</label>
                                    <select id="categoria_id" name="categoria_id" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('categoria_id') border-red-500 @enderror" required>
                                        <option value="">Selecione uma categoria</option>
                                        @foreach($categorias as $categoria)
                                            <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                                {{ $categoria->nome }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('categoria_id')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Unidade de Medida -->
                                <div>
                                    <label for="unidade_medida" class="block text-sm font-medium text-gray-700 mb-2">Unidade de Medida *</label>
                                    <select id="unidade_medida" name="unidade_medida" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('unidade_medida') border-red-500 @enderror" required>
                                        <option value="">Selecione uma unidade</option>
                                        <option value="ml" {{ old('unidade_medida') == 'ml' ? 'selected' : '' }}>ml (mililitros)</option>
                                        <option value="l" {{ old('unidade_medida') == 'l' ? 'selected' : '' }}>l (litros)</option>
                                        <option value="g" {{ old('unidade_medida') == 'g' ? 'selected' : '' }}>g (gramas)</option>
                                        <option value="kg" {{ old('unidade_medida') == 'kg' ? 'selected' : '' }}>kg (quilogramas)</option>
                                        <option value="unidade" {{ old('unidade_medida') == 'unidade' ? 'selected' : '' }}>unidade</option>
                                        <option value="fatia" {{ old('unidade_medida') == 'fatia' ? 'selected' : '' }}>fatia</option>
                                        <option value="folha" {{ old('unidade_medida') == 'folha' ? 'selected' : '' }}>folha</option>
                                    </select>
                                    @error('unidade_medida')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Custo por Unidade -->
                                <div>
                                    <div id="calculadora-custo" class="bg-gray-50 p-3 rounded-md border border-gray-200 mb-3" style="display: none;">
                                        <p class="text-sm font-semibold text-gray-700 mb-2">Calculadora de Custo Unitário</p>
                                        <div class="grid grid-cols-2 gap-3">
                                            <div>
                                                <label for="total_custo_pacote" class="block text-xs font-medium text-gray-600">Custo do Item / Garrafa (R$)</label>
                                                <input type="number" id="total_custo_pacote" placeholder="Ex: 49.90" step="0.01" class="w-full mt-1 px-2 py-1 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                            </div>
                                            <div>
                                                <label for="total_unidades_pacote" class="block text-xs font-medium text-gray-600">Total no Item / Garrafa (<span id="unidade_pacote_label"></span>)</label>
                                                <input type="number" id="total_unidades_pacote" placeholder="Ex: 700" step="0.01" class="w-full mt-1 px-2 py-1 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                            </div>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-2">Preencha para calcular o custo por unidade abaixo.</p>
                                    </div>

                                    <label for="custo_por_unidade" class="block text-sm font-medium text-gray-700 mb-2">Custo por Unidade (R$) *</label>
                                    <input type="number" id="custo_por_unidade" name="custo_por_unidade" value="{{ old('custo_por_unidade') }}"
                                           step="0.00001" min="0" max="999999.99"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('custo_por_unidade') border-red-500 @enderror"
                                           placeholder="0.00" required>
                                    @error('custo_por_unidade')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Modos de Preparo -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Modos de Preparo (Opcional)</h3>
                            <p class="text-sm text-gray-600 mb-4">Selecione os modos de preparo que se aplicam a este item.</p>
                            
                            @if($modosPreparos->count() > 0)
                                <div class="space-y-4">
                                    @foreach($modosPreparos as $modoPreparo)
                                        <div class="border border-gray-200 rounded-lg p-4">
                                            <h4 class="font-medium text-gray-900 mb-3">{{ $modoPreparo->nome }}</h4>
                                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2">
                                                @foreach($modoPreparo->opcoes as $opcao)
                                                    <label class="flex items-center">
                                                        <input type="checkbox" name="modos_preparo_opcoes[]" value="{{ $opcao->id }}"
                                                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                                               {{ in_array($opcao->id, old('modos_preparo_opcoes', [])) ? 'checked' : '' }}>
                                                        <span class="ml-2 text-sm text-gray-700">{{ $opcao->opcao }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 bg-gray-50 rounded-lg">
                                    <p class="text-gray-500">Nenhum modo de preparo cadastrado.</p>
                                    <a href="{{ route('modos-preparo.create') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                        Criar primeiro modo de preparo
                                    </a>
                                </div>
                            @endif
                            
                            @error('modos_preparo_opcoes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Botões de Ação -->
                        <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                            <a href="{{ route('itens.index') }}" 
                               class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                ← Cancelar
                            </a>
                            
                            <button type="submit" 
                                    class="inline-flex items-center px-6 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Criar Insumo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPTS -->
    <script>
        /**
         * Lida com toda a lógica de frontend do formulário de insumos,
         * incluindo a calculadora de custo e a validação antes do envio.
         */
        document.addEventListener('DOMContentLoaded', function () {
            
            // --- VALIDAÇÃO DO FORMULÁRIO ---
            const form = document.getElementById('item-form');
            const errorMessage = document.getElementById('form-error-message');

            form.addEventListener('submit', function (event) {
                // Validação básica no frontend
                const nome = document.getElementById('nome').value.trim();
                const categoria = document.getElementById('categoria_id').value;
                const unidade = document.getElementById('unidade_medida').value;
                const custo = document.getElementById('custo_por_unidade').value;

                if (!nome || !categoria || !unidade || !custo) {
                    event.preventDefault(); // Impede o envio do formulário
                    errorMessage.classList.remove('hidden'); // Exibe a mensagem de erro
                    window.scrollTo(0, 0); // Rola para o topo para que o usuário veja a mensagem
                    return;
                }

                if (parseFloat(custo) < 0) {
                    event.preventDefault();
                    errorMessage.textContent = 'O custo não pode ser um valor negativo.';
                    errorMessage.classList.remove('hidden');
                    window.scrollTo(0, 0);
                    return;
                }
                
                errorMessage.classList.add('hidden'); // Oculta a mensagem se tudo estiver ok
            });

            // --- LÓGICA DA CALCULADORA DE CUSTO ---
            const unidadeMedidaSelect = document.getElementById('unidade_medida');
            const custoPorUnidadeInput = document.getElementById('custo_por_unidade');
            
            const calculadoraContainer = document.getElementById('calculadora-custo');
            const totalCustoPacoteInput = document.getElementById('total_custo_pacote');
            const totalUnidadesPacoteInput = document.getElementById('total_unidades_pacote');
            const unidadePacoteLabel = document.getElementById('unidade_pacote_label');

            const toggleCalculadora = () => {
                const unidade = unidadeMedidaSelect.value;
                const unidadesVisiveis = ['ml', 'g', 'l', 'kg'];

                if (unidadesVisiveis.includes(unidade)) {
                    calculadoraContainer.style.display = 'block';
                    unidadePacoteLabel.textContent = unidade;
                } else {
                    calculadoraContainer.style.display = 'none';
                }
            };

            const calcularCustoUnitario = () => {
                const custoPacote = parseFloat(totalCustoPacoteInput.value);
                const unidadesPacote = parseFloat(totalUnidadesPacoteInput.value);

                if (!isNaN(custoPacote) && !isNaN(unidadesPacote) && unidadesPacote > 0) {
                    const custoUnitario = custoPacote / unidadesPacote;
                    custoPorUnidadeInput.value = custoUnitario.toFixed(5);
                }
            };

            unidadeMedidaSelect.addEventListener('change', () => {
                toggleCalculadora();
                totalCustoPacoteInput.value = '';
                totalUnidadesPacoteInput.value = '';
                custoPorUnidadeInput.value = '';
            });

            totalCustoPacoteInput.addEventListener('input', calcularCustoUnitario);
            totalUnidadesPacoteInput.addEventListener('input', calcularCustoUnitario);

            // Estado Inicial da Calculadora
            toggleCalculadora();
        });
    </script>
</x-app-layout>
