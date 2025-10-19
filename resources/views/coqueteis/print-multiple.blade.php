<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receitas Selecionadas - {{ $coqueteis->count() }} Coquetéis</title>
    <style>
        /* Reset básico */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.4;
            color: #333;
            background: white;
            padding: 15px;
        }

        /* Estilos para impressão */
        @media print {
            body {
                padding: 0;
                font-size: 10pt;
                line-height: 1.2;
            }
            
            .no-print {
                display: none !important;
            }
            
            .page-break {
                page-break-before: always;
            }
            
            .recipe-card {
                page-break-inside: avoid;
                margin-bottom: 15px;
                padding: 12px;
            }
            
            .main-header {
                margin-bottom: 15px;
                padding-bottom: 10px;
            }
            
            .main-header h1 {
                font-size: 1.6em;
                margin-bottom: 5px;
            }
            
            .main-header .subtitle {
                font-size: 0.9em;
            }
            
            h1, h2, h3 {
                page-break-after: avoid;
            }
        }

        /* Cabeçalho geral */
        .main-header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }

        .main-header h1 {
            font-size: 2.2em;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .main-header .subtitle {
            font-size: 1.1em;
            color: #7f8c8d;
            font-style: italic;
        }

        /* Card de receita */
        .recipe-card {
            border: 1px solid #bdc3c7;
            border-radius: 6px;
            margin-bottom: 20px;
            padding: 15px;
            background: #fdfdfd;
        }

        .recipe-header {
            text-align: left;
            margin-bottom: 12px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
        }

        .recipe-header h2 {
            font-size: 1.4em;
            color: #2c3e50;
            margin-bottom: 4px;
        }

        .recipe-header .description {
            color: #7f8c8d;
            font-style: italic;
            font-size: 0.9em;
        }

        /* Seções */
        .section {
            margin-bottom: 12px;
        }

        .section h3 {
            font-size: 1.1em;
            color: #34495e;
            border-bottom: 1px solid #ecf0f1;
            padding-bottom: 4px;
            margin-bottom: 8px;
        }

        /* Lista de ingredientes compacta */
        .ingredients-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 6px;
            margin-bottom: 10px;
        }

        .ingredient-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 4px 8px;
            background: #f8f9fa;
            border-radius: 3px;
            border-left: 2px solid #3498db;
            font-size: 0.85em;
        }

        .ingredient-name {
            font-weight: bold;
            flex: 2;
        }

        .ingredient-quantity {
            flex: 1;
            text-align: center;
            color: #e74c3c;
            font-weight: bold;
        }

        .ingredient-category {
            flex: 1;
            text-align: right;
            font-size: 0.8em;
            color: #7f8c8d;
            font-style: italic;
        }

        /* Modo de preparo dos insumos compacto */
        .ingredient-preparation {
            background: #f1f2f6;
            border-radius: 3px;
            padding: 6px 8px;
            margin: 4px 0;
        }

        .ingredient-preparation h4 {
            color: #2c3e50;
            margin-bottom: 3px;
            font-size: 0.9em;
        }

        .ingredient-preparation p {
            color: #555;
            font-size: 0.8em;
            line-height: 1.3;
        }

        /* Instruções de preparo */
        .preparation-steps {
            background: #fff;
            border-left: 2px solid #3498db;
            padding: 8px 10px;
            margin: 8px 0;
        }

        .preparation-steps ol {
            padding-left: 15px;
        }

        .preparation-steps li {
            margin-bottom: 6px;
            line-height: 1.3;
            font-size: 0.85em;
        }

        /* Rodapé */
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #bdc3c7;
            color: #7f8c8d;
            font-size: 0.9em;
        }

        /* Botões de ação */
        .action-buttons {
            text-align: center;
            margin: 20px 0;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 0 8px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-print {
            background: #3498db;
            color: white;
        }

        .btn-print:hover {
            background: #2980b9;
        }

        .btn-back {
            background: #95a5a6;
            color: white;
        }

        .btn-back:hover {
            background: #7f8c8d;
        }
    </style>
</head>
<body>
    <!-- Cabeçalho Principal -->
    <div class="main-header">
        <h1>📋 Receitas Selecionadas</h1>
        <div class="subtitle">{{ $coqueteis->count() }} {{ $coqueteis->count() === 1 ? 'Receita' : 'Receitas' }} para Impressão</div>
    </div>

    <!-- Botões de Ação -->
    <div class="action-buttons no-print">
        <button onclick="window.print()" class="btn btn-print">🖨️ Imprimir Receitas</button>
        <a href="{{ route('coqueteis.index') }}" class="btn btn-back">← Voltar</a>
    </div>

    <!-- Loop das Receitas -->
    @foreach($coqueteis as $index => $coquetel)
        <div class="recipe-card {{ $index > 0 && $index % 2 === 0 ? 'page-break' : '' }}">
            <!-- Cabeçalho da Receita -->
            <div class="recipe-header">
                <h2>{{ $coquetel->nome }} @if($coquetel->quantidade_solicitada > 1)<span class="text-blue-600">({{ $coquetel->quantidade_solicitada }} unidades)</span>@endif</h2>
                @if($coquetel->descricao)
                    <div class="description">{{ $coquetel->descricao }}</div>
                @endif
            </div>

            <!-- Ingredientes -->
            <div class="section">
                <h3>🥃 Ingredientes</h3>
                <div class="ingredients-grid">
                    @forelse($coquetel->itens_calculados as $item)
                        <div class="ingredient-item">
                            <div class="ingredient-name">
                                {{ $item->nome }}
                            </div>
                            <div class="ingredient-quantity">
                                {{ number_format($item->quantidade_calculada, 2) }} {{ $item->unidade_medida }}
                                @if($coquetel->quantidade_solicitada > 1)
                                    <span class="text-gray-500 text-xs">({{ number_format($item->quantidade_original, 2) }} × {{ $coquetel->quantidade_solicitada }})</span>
                                @endif
                            </div>
                            <div class="ingredient-category">
                                {{ $item->categoria ? $item->categoria->nome : 'Sem categoria' }}
                            </div>
                        </div>
                    @empty
                        <p>Nenhum ingrediente cadastrado para este coquetel.</p>
                    @endforelse
                </div>
            </div>

            <!-- Modo de Preparo Principal -->
            @if($coquetel->modoPreparo)
                <div class="section">
                    <h3>🍸 Modo de Preparo Principal</h3>
                    <div class="preparation-steps">
                        <strong>{{ $coquetel->modoPreparo->nome }}</strong>
                        @if($coquetel->modoPreparo->descricao)
                            <p>{{ $coquetel->modoPreparo->descricao }}</p>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Modos de Preparo dos Insumos -->
            <div class="section">
                <h3>🔧 Preparo dos Insumos</h3>
                @php $hasPreparationMethods = false; @endphp
                
                @foreach($coquetel->itens as $item)
                    @if($item->modosPreparoOpcoes && $item->modosPreparoOpcoes->count() > 0)
                        @php $hasPreparationMethods = true; @endphp
                        <div class="ingredient-preparation">
                            <h4>{{ $item->nome }}</h4>
                            @foreach($item->modosPreparoOpcoes as $opcao)
                                <div style="margin-bottom: 8px;">
                                    <strong>{{ $opcao->modoPreparo->nome ?? 'Modo de Preparo' }}:</strong>
                                    {{ $opcao->opcao }}
                                    @if($opcao->descricao)
                                        <br><em>{{ $opcao->descricao }}</em>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                @endforeach
                
                @if(!$hasPreparationMethods)
                    <p style="color: #7f8c8d; font-style: italic;">Nenhum modo de preparo específico cadastrado para os insumos.</p>
                @endif
            </div>

            <!-- Custo Total -->
            @if($coquetel->custo_total_calculado > 0)
                <div class="section">
                    <h3>💰 Custo Total</h3>
                    <div class="cost-summary">
                        <div class="total-cost">
                            R$ {{ number_format($coquetel->custo_total_calculado, 2, ',', '.') }}
                            @if($coquetel->quantidade_solicitada > 1)
                                @php
                                    $custoUnitario = $coquetel->custo_total_calculado / $coquetel->quantidade_solicitada;
                                @endphp
                                <span class="text-gray-500 text-sm">(R$ {{ number_format($custoUnitario, 2, ',', '.') }} × {{ $coquetel->quantidade_solicitada }})</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Instruções Sequenciais -->
            <div class="section">
                <h3>📝 Instruções de Preparo</h3>
                <div class="preparation-steps">
                    @if($coquetel->instrucoes_preparo)
                        <div style="margin-bottom: 15px;">
                            <strong>Instruções Específicas:</strong>
                            <p>{{ $coquetel->instrucoes_preparo }}</p>
                        </div>
                    @endif
                    
                    <ol>
                        <li><strong>Preparação dos Insumos:</strong> Prepare todos os ingredientes conforme os modos de preparo específicos listados acima.</li>
                        
                        @if($coquetel->modoPreparo)
                            <li><strong>Execução Principal:</strong> Siga o método "{{ $coquetel->modoPreparo->nome }}" para combinar os ingredientes.</li>
                        @endif
                        
                        <li><strong>Finalização:</strong> Verifique a consistência e sabor antes de servir.</li>
                        
                        <li><strong>Apresentação:</strong> Sirva conforme as especificações do coquetel.</li>
                    </ol>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Rodapé -->
    <div class="footer">
        <p>Receitas geradas em {{ date('d/m/Y H:i') }} | Sistema de Gestão de Eventos</p>
        <p>Total de {{ $coqueteis->count() }} {{ $coqueteis->count() === 1 ? 'receita impressa' : 'receitas impressas' }}</p>
    </div>

    <script>
        /**
         * Configurações para impressão automática e atalhos de teclado
         */
        document.addEventListener('DOMContentLoaded', function() {
            // Adicionar atalho de teclado para impressão
            document.addEventListener('keydown', function(e) {
                if (e.ctrlKey && e.key === 'p') {
                    e.preventDefault();
                    window.print();
                }
                
                // Atalho ESC para voltar
                if (e.key === 'Escape') {
                    window.location.href = '{{ route("coqueteis.index") }}';
                }
            });
            
            // Foco automático no botão de impressão
            const printButton = document.querySelector('.btn-print');
            if (printButton) {
                printButton.focus();
            }
        });
    </script>
</body>
</html>