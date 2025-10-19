<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receita - {{ $coquetel->nome }}</title>
    <style>
        /* Reset básico */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background: white;
            padding: 20px;
        }

        /* Estilos para impressão */
        @media print {
            body {
                padding: 0;
                font-size: 12pt;
            }
            
            .no-print {
                display: none !important;
            }
            
            .page-break {
                page-break-before: always;
            }
            
            h1, h2, h3 {
                page-break-after: avoid;
            }
            
            .ingredient-item {
                page-break-inside: avoid;
            }
        }

        /* Cabeçalho */
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }

        .header h1 {
            font-size: 2.5em;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .header .subtitle {
            font-size: 1.2em;
            color: #7f8c8d;
            font-style: italic;
        }

        /* Seções */
        .section {
            margin-bottom: 30px;
        }

        .section h2 {
            font-size: 1.8em;
            color: #34495e;
            border-bottom: 1px solid #bdc3c7;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .section h3 {
            font-size: 1.4em;
            color: #2c3e50;
            margin-bottom: 10px;
            margin-top: 20px;
        }

        /* Lista de ingredientes */
        .ingredients-list {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .ingredient-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px dotted #ddd;
        }

        .ingredient-item:last-child {
            border-bottom: none;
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
            font-size: 0.9em;
            color: #7f8c8d;
        }

        /* Instruções de preparo */
        .preparation-steps {
            background: #fff;
            border-left: 4px solid #3498db;
            padding: 20px;
            margin: 20px 0;
        }

        .preparation-steps ol {
            padding-left: 20px;
        }

        .preparation-steps li {
            margin-bottom: 15px;
            line-height: 1.8;
        }

        /* Modo de preparo dos insumos */
        .ingredient-preparation {
            background: #f1f2f6;
            border-radius: 6px;
            padding: 15px;
            margin: 10px 0;
        }

        .ingredient-preparation h4 {
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 1.1em;
        }

        .ingredient-preparation p {
            color: #555;
            font-size: 0.95em;
            line-height: 1.6;
        }

        /* Custo total */
        .cost-summary {
            background: #e8f5e8;
            border: 2px solid #27ae60;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
        }

        .cost-summary .cost-value {
            font-size: 2em;
            font-weight: bold;
            color: #27ae60;
        }

        /* Botões de ação */
        .action-buttons {
            text-align: center;
            margin: 30px 0;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 0 10px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: all 0.3s ease;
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

        /* Rodapé */
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 0.9em;
            color: #7f8c8d;
            border-top: 1px solid #bdc3c7;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <!-- Botões de ação (não imprimem) -->
    <div class="action-buttons no-print">
        <button onclick="window.print()" class="btn btn-print">🖨️ Imprimir Receita</button>
        <a href="{{ route('coqueteis.show', $coquetel) }}" class="btn btn-back">← Voltar</a>
    </div>

    <!-- Cabeçalho -->
    <div class="header">
        <h1>{{ $coquetel->nome }}</h1>
        @if($coquetel->descricao)
            <div class="subtitle">{{ $coquetel->descricao }}</div>
        @endif
    </div>

    <!-- Lista de Ingredientes -->
    <div class="section">
        <h2>📋 Ingredientes</h2>
        <div class="ingredients-list">
            @forelse($coquetel->itens as $item)
                <div class="ingredient-item">
                    <div class="ingredient-name">{{ $item->nome }}</div>
                    <div class="ingredient-quantity">
                        {{ number_format($item->pivot->quantidade, 2, ',', '.') }} {{ $item->unidade_medida }}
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
            <h2>🍸 Modo de Preparo Principal</h2>
            <div class="preparation-steps">
                <h3>{{ $coquetel->modoPreparo->nome }}</h3>
                @if($coquetel->modoPreparo->descricao)
                    <p>{{ $coquetel->modoPreparo->descricao }}</p>
                @endif
            </div>
        </div>
    @endif

    <!-- Modos de Preparo dos Insumos -->
    <div class="section">
        <h2>🔧 Preparo dos Insumos</h2>
        @php $hasPreparationMethods = false; @endphp
        
        @foreach($coquetel->itens as $item)
            @if($item->modosPreparoOpcoes && $item->modosPreparoOpcoes->count() > 0)
                @php $hasPreparationMethods = true; @endphp
                <div class="ingredient-preparation">
                    <h4>{{ $item->nome }}</h4>
                    @foreach($item->modosPreparoOpcoes as $opcao)
                        <div style="margin-bottom: 10px;">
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

    <!-- Instruções Sequenciais -->
    <div class="section">
        <h2>📝 Instruções de Preparo</h2>
        <div class="preparation-steps">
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

    <!-- Custo Total -->
    <div class="cost-summary">
        <h3>💰 Custo Total Estimado</h3>
        <div class="cost-value">R$ {{ number_format($custoTotal, 2, ',', '.') }}</div>
    </div>

    <!-- Rodapé -->
    <div class="footer">
        <p>Receita gerada em {{ date('d/m/Y H:i') }} | Sistema de Gestão de Eventos</p>
    </div>

    <script>
        // Auto-foco no botão de impressão quando a página carrega
        document.addEventListener('DOMContentLoaded', function() {
            // Adicionar atalho de teclado para impressão
            document.addEventListener('keydown', function(e) {
                if (e.ctrlKey && e.key === 'p') {
                    e.preventDefault();
                    window.print();
                }
            });
        });
    </script>
</body>
</html>