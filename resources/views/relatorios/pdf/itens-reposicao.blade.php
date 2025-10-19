<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Itens para Reposição - {{ $evento->nome }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #dc3545;
            padding-bottom: 15px;
        }
        
        .header h1 {
            color: #dc3545;
            margin: 0 0 10px 0;
            font-size: 24px;
        }
        
        .header h2 {
            color: #666;
            margin: 0;
            font-size: 18px;
            font-weight: normal;
        }
        
        .info-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .info-grid {
            display: table;
            width: 100%;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-label {
            display: table-cell;
            font-weight: bold;
            width: 30%;
            padding: 5px 10px 5px 0;
        }
        
        .info-value {
            display: table-cell;
            padding: 5px 0;
        }
        
        .summary-cards {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        
        .summary-card {
            display: table-cell;
            padding: 15px;
            text-align: center;
            border: 1px solid #ddd;
            width: 20%;
        }
        
        .summary-card.critico {
            background-color: #f8d7da;
            border-color: #dc3545;
        }
        
        .summary-card.alta {
            background-color: #fff3cd;
            border-color: #ffc107;
        }
        
        .summary-card.normal {
            background-color: #d1ecf1;
            border-color: #17a2b8;
        }
        
        .summary-card.total {
            background-color: #e2e3e5;
            border-color: #6c757d;
        }
        
        .summary-card.custo {
            background-color: #d4edda;
            border-color: #28a745;
        }
        
        .summary-card h3 {
            margin: 0 0 10px 0;
            font-size: 12px;
        }
        
        .summary-card .value {
            font-size: 18px;
            font-weight: bold;
        }
        
        .section-title {
            background-color: #dc3545;
            color: white;
            padding: 10px 15px;
            margin: 20px 0 10px 0;
            font-size: 16px;
            font-weight: bold;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .items-table th,
        .items-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        .items-table th {
            background-color: #f8f9fa;
            font-weight: bold;
            font-size: 11px;
        }
        
        .items-table td {
            font-size: 10px;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .priority-critico {
            background-color: #f8d7da !important;
            color: #721c24;
            font-weight: bold;
        }
        
        .priority-alta {
            background-color: #fff3cd !important;
            color: #856404;
            font-weight: bold;
        }
        
        .priority-normal {
            background-color: #d1ecf1 !important;
            color: #0c5460;
        }
        
        .currency {
            font-weight: bold;
            color: #28a745;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        
        .total-section {
            background-color: #d4edda;
            border: 2px solid #28a745;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }
        
        .total-section h3 {
            margin: 0 0 10px 0;
            color: #155724;
        }
        
        .total-value {
            font-size: 24px;
            font-weight: bold;
            color: #155724;
        }
        
        .no-items {
            text-align: center;
            padding: 40px;
            color: #666;
            font-style: italic;
            background-color: #d4edda;
            border: 1px solid #28a745;
            border-radius: 5px;
        }
        
        .alert-section {
            background-color: #f8d7da;
            border: 2px solid #dc3545;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        
        .alert-section h3 {
            margin: 0 0 10px 0;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Itens para Reposição</h1>
        <h2>{{ $evento->nome }}</h2>
    </div>

    <div class="info-section">
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Evento:</div>
                <div class="info-value">{{ $evento->nome }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Data do Evento:</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($evento->data_evento)->format('d/m/Y') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Local:</div>
                <div class="info-value">{{ $evento->local ?? 'Não informado' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Data de Geração:</div>
                <div class="info-value">{{ $dataGeracao }}</div>
            </div>
        </div>
    </div>

    <div class="summary-cards">
        <div class="summary-card critico">
            <h3>Prioridade Crítica</h3>
            <div class="value" style="color: #721c24;">{{ $contadores['critico'] }}</div>
        </div>
        <div class="summary-card alta">
            <h3>Prioridade Alta</h3>
            <div class="value" style="color: #856404;">{{ $contadores['alta'] }}</div>
        </div>
        <div class="summary-card normal">
            <h3>Prioridade Normal</h3>
            <div class="value" style="color: #0c5460;">{{ $contadores['normal'] }}</div>
        </div>
        <div class="summary-card total">
            <h3>Total de Itens</h3>
            <div class="value" style="color: #495057;">{{ $contadores['total'] }}</div>
        </div>
        <div class="summary-card custo">
            <h3>Custo Estimado</h3>
            <div class="value currency">R$ {{ number_format($custoTotal, 2, ',', '.') }}</div>
        </div>
    </div>

    @if(count($itensReposicao) > 0)
        @if($contadores['critico'] > 0)
            <div class="alert-section">
                <h3>⚠️ ATENÇÃO: {{ $contadores['critico'] }} item(ns) com prioridade crítica!</h3>
                <p>Estes itens precisam ser adquiridos com urgência para garantir o sucesso do evento.</p>
            </div>
        @endif

        <div class="section-title">Lista de Itens para Reposição (Ordenado por Prioridade)</div>
        
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 25%">Item</th>
                    <th style="width: 15%">Categoria</th>
                    <th style="width: 8%">Estoque</th>
                    <th style="width: 8%">Necessário</th>
                    <th style="width: 8%">Comprar</th>
                    <th style="width: 8%">Unidade</th>
                    <th style="width: 12%">Prioridade</th>
                    <th style="width: 16%">Custo Estimado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($itensReposicao as $item)
                <tr class="priority-{{ $item['prioridade'] }}">
                    <td><strong>{{ $item['nome'] }}</strong></td>
                    <td>{{ $item['categoria'] }}</td>
                    <td class="text-center">{{ $item['estoque_atual'] }}</td>
                    <td class="text-center">{{ $item['quantidade_necessaria'] }}</td>
                    <td class="text-center"><strong>{{ $item['quantidade_comprar'] }}</strong></td>
                    <td class="text-center">{{ $item['unidade_medida'] }}</td>
                    <td class="text-center">
                        @if($item['prioridade'] == 'critico')
                            🔴 CRÍTICA
                        @elseif($item['prioridade'] == 'alta')
                            🟡 ALTA
                        @else
                            🔵 NORMAL
                        @endif
                    </td>
                    <td class="text-right currency">R$ {{ number_format($item['custo_estimado'], 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Resumo por Prioridade -->
        @if($contadores['critico'] > 0)
            <div class="section-title">Itens de Prioridade Crítica</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Categoria</th>
                        <th>Quantidade a Comprar</th>
                        <th>Custo Estimado</th>
                        <th>Observações</th>
                    </tr>
                </thead>
                <tbody>
                    @php $custoCritico = 0; @endphp
                    @foreach($itensReposicao as $item)
                        @if($item['prioridade'] == 'critico')
                            @php $custoCritico += $item['custo_estimado']; @endphp
                            <tr class="priority-critico">
                                <td><strong>{{ $item['nome'] }}</strong></td>
                                <td>{{ $item['categoria'] }}</td>
                                <td class="text-center">{{ $item['quantidade_comprar'] }} {{ $item['unidade_medida'] }}</td>
                                <td class="text-right currency">R$ {{ number_format($item['custo_estimado'], 2, ',', '.') }}</td>
                                <td>
                                    @if($item['estoque_atual'] <= 0)
                                        Sem estoque disponível
                                    @else
                                        Estoque insuficiente
                                    @endif
                                </td>
                            </tr>
                        @endif
                    @endforeach
                    <tr style="background-color: #721c24; color: white; font-weight: bold;">
                        <td colspan="3">Subtotal Crítico</td>
                        <td class="text-right">R$ {{ number_format($custoCritico, 2, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        @endif

        <div class="total-section">
            <h3>Investimento Total Necessário</h3>
            <div class="total-value">R$ {{ number_format($custoTotal, 2, ',', '.') }}</div>
            <p style="margin: 10px 0 0 0; color: #155724;">
                Para {{ $contadores['total'] }} item(ns) que precisam ser repostos
            </p>
        </div>

        <!-- Recomendações -->
        <div class="section-title">Recomendações</div>
        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 5px;">
            <ul style="margin: 0; padding-left: 20px;">
                @if($contadores['critico'] > 0)
                    <li><strong>Urgente:</strong> Adquirir imediatamente os {{ $contadores['critico'] }} item(ns) de prioridade crítica.</li>
                @endif
                @if($contadores['alta'] > 0)
                    <li><strong>Importante:</strong> Programar a compra dos {{ $contadores['alta'] }} item(ns) de prioridade alta nos próximos dias.</li>
                @endif
                @if($contadores['normal'] > 0)
                    <li><strong>Planejamento:</strong> Os {{ $contadores['normal'] }} item(ns) de prioridade normal podem ser adquiridos conforme disponibilidade.</li>
                @endif
                <li><strong>Orçamento:</strong> Reservar R$ {{ number_format($custoTotal, 2, ',', '.') }} para as aquisições necessárias.</li>
                <li><strong>Fornecedores:</strong> Contatar fornecedores com antecedência para garantir disponibilidade e melhores preços.</li>
            </ul>
        </div>
    @else
        <div class="no-items">
            <h3>✅ Excelente! Nenhum item precisa de reposição</h3>
            <p>Todos os itens necessários para o evento estão com estoque adequado.</p>
        </div>
    @endif

    <div class="footer">
        <p>Relatório gerado automaticamente pelo Sistema de Gestão de Eventos em {{ $dataGeracao }}</p>
        <p>Este documento contém informações confidenciais e deve ser tratado com sigilo.</p>
    </div>
</body>
</html>