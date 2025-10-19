<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Alertas de Estoque - {{ $evento->nome }}</title>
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
            border-bottom: 2px solid #ffc107;
            padding-bottom: 15px;
        }
        
        .header h1 {
            color: #ffc107;
            margin: 0 0 10px 0;
            font-size: 24px;
        }
        
        .header h2 {
            color: #666;
            margin: 0;
            font-size: 18px;
            font-weight: normal;
        }
        
        .status-banner {
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
            border-radius: 5px;
            font-weight: bold;
            font-size: 16px;
        }
        
        .status-critico {
            background-color: #f8d7da;
            border: 2px solid #dc3545;
            color: #721c24;
        }
        
        .status-alerta {
            background-color: #fff3cd;
            border: 2px solid #ffc107;
            color: #856404;
        }
        
        .status-adequado {
            background-color: #d4edda;
            border: 2px solid #28a745;
            color: #155724;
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
            width: 25%;
        }
        
        .summary-card.criticos {
            background-color: #f8d7da;
            border-color: #dc3545;
        }
        
        .summary-card.alertas {
            background-color: #fff3cd;
            border-color: #ffc107;
        }
        
        .summary-card.adequados {
            background-color: #d4edda;
            border-color: #28a745;
        }
        
        .summary-card.total {
            background-color: #e2e3e5;
            border-color: #6c757d;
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
            background-color: #ffc107;
            color: #212529;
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
        
        .nivel-critico {
            background-color: #f8d7da !important;
            color: #721c24;
            font-weight: bold;
        }
        
        .nivel-alerta {
            background-color: #fff3cd !important;
            color: #856404;
            font-weight: bold;
        }
        
        .nivel-adequado {
            background-color: #d4edda !important;
            color: #155724;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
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
        
        .critical-alert {
            background-color: #f8d7da;
            border: 2px solid #dc3545;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        
        .critical-alert h3 {
            margin: 0 0 15px 0;
            color: #721c24;
            font-size: 16px;
        }
        
        .critical-items {
            display: table;
            width: 100%;
        }
        
        .critical-item {
            display: table-row;
            border-bottom: 1px solid #dc3545;
        }
        
        .critical-item div {
            display: table-cell;
            padding: 8px;
            vertical-align: top;
        }
        
        .item-name {
            font-weight: bold;
            width: 30%;
        }
        
        .item-details {
            width: 70%;
            font-size: 11px;
        }
        
        .recommendations {
            background-color: #e3f2fd;
            border: 1px solid #2196f3;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        
        .recommendations h3 {
            margin: 0 0 10px 0;
            color: #1976d2;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Alertas de Estoque</h1>
        <h2>{{ $evento->nome }}</h2>
    </div>

    <div class="status-banner status-{{ $statusGeral }}">
        @if($statusGeral == 'critico')
            🔴 STATUS CRÍTICO - Ação Imediata Necessária
        @elseif($statusGeral == 'alerta')
            🟡 STATUS DE ALERTA - Atenção Requerida
        @else
            ✅ STATUS ADEQUADO - Estoque Controlado
        @endif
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
        <div class="summary-card criticos">
            <h3>Alertas Críticos</h3>
            <div class="value" style="color: #721c24;">{{ $contadores['criticos'] }}</div>
        </div>
        <div class="summary-card alertas">
            <h3>Em Alerta</h3>
            <div class="value" style="color: #856404;">{{ $contadores['alertas'] }}</div>
        </div>
        <div class="summary-card adequados">
            <h3>Adequados</h3>
            <div class="value" style="color: #155724;">{{ $contadores['adequados'] }}</div>
        </div>
        <div class="summary-card total">
            <h3>Total de Itens</h3>
            <div class="value" style="color: #495057;">{{ $contadores['total'] }}</div>
        </div>
    </div>

    @if(count($alertasCriticos) > 0)
        <div class="critical-alert">
            <h3>🚨 ALERTAS CRÍTICOS - Ação Imediata Necessária</h3>
            <div class="critical-items">
                @foreach($alertasCriticos as $item)
                    <div class="critical-item">
                        <div class="item-name">{{ $item['nome'] }}</div>
                        <div class="item-details">
                            <strong>Categoria:</strong> {{ $item['categoria'] }}<br>
                            <strong>Estoque:</strong> {{ $item['estoque_atual'] }} {{ $item['unidade_medida'] }} | 
                            <strong>Necessário:</strong> {{ $item['quantidade_necessaria'] }} {{ $item['unidade_medida'] }}<br>
                            <strong>Ação:</strong> {{ $item['acao_recomendada'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if(count($alertas) > 0)
        <div class="section-title">Situação Detalhada do Estoque</div>
        
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 25%">Item</th>
                    <th style="width: 15%">Categoria</th>
                    <th style="width: 10%">Estoque</th>
                    <th style="width: 10%">Necessário</th>
                    <th style="width: 8%">Unidade</th>
                    <th style="width: 12%">Nível</th>
                    <th style="width: 20%">Ação Recomendada</th>
                </tr>
            </thead>
            <tbody>
                @foreach($alertas as $item)
                <tr class="nivel-{{ $item['nivel_alerta'] }}">
                    <td><strong>{{ $item['nome'] }}</strong></td>
                    <td>{{ $item['categoria'] }}</td>
                    <td class="text-center">{{ $item['estoque_atual'] }}</td>
                    <td class="text-center">{{ $item['quantidade_necessaria'] }}</td>
                    <td class="text-center">{{ $item['unidade_medida'] }}</td>
                    <td class="text-center">
                        @if($item['nivel_alerta'] == 'critico')
                            🔴 CRÍTICO
                        @elseif($item['nivel_alerta'] == 'alerta')
                            🟡 ALERTA
                        @else
                            ✅ ADEQUADO
                        @endif
                    </td>
                    <td>{{ $item['acao_recomendada'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Resumo por Nível de Alerta -->
        @if($contadores['criticos'] > 0)
            <div class="section-title">Detalhamento dos Alertas Críticos</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Categoria</th>
                        <th>Situação</th>
                        <th>Déficit</th>
                        <th>Prioridade</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($alertas as $item)
                        @if($item['nivel_alerta'] == 'critico')
                            <tr class="nivel-critico">
                                <td><strong>{{ $item['nome'] }}</strong></td>
                                <td>{{ $item['categoria'] }}</td>
                                <td>
                                    @if($item['estoque_atual'] <= 0)
                                        Sem estoque
                                    @else
                                        Estoque insuficiente
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{ $item['quantidade_necessaria'] - $item['estoque_atual'] }} {{ $item['unidade_medida'] }}
                                </td>
                                <td class="text-center">🔴 URGENTE</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        @endif

        @if($contadores['alertas'] > 0)
            <div class="section-title">Itens em Estado de Alerta</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Categoria</th>
                        <th>Estoque Atual</th>
                        <th>Necessário</th>
                        <th>Déficit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($alertas as $item)
                        @if($item['nivel_alerta'] == 'alerta')
                            <tr class="nivel-alerta">
                                <td><strong>{{ $item['nome'] }}</strong></td>
                                <td>{{ $item['categoria'] }}</td>
                                <td class="text-center">{{ $item['estoque_atual'] }} {{ $item['unidade_medida'] }}</td>
                                <td class="text-center">{{ $item['quantidade_necessaria'] }} {{ $item['unidade_medida'] }}</td>
                                <td class="text-center">{{ $item['quantidade_necessaria'] - $item['estoque_atual'] }} {{ $item['unidade_medida'] }}</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        @endif

        <div class="recommendations">
            <h3>📋 Recomendações de Ação</h3>
            <ul style="margin: 0; padding-left: 20px;">
                @if($contadores['criticos'] > 0)
                    <li><strong>Prioridade Máxima:</strong> Adquirir imediatamente os {{ $contadores['criticos'] }} item(ns) em situação crítica.</li>
                @endif
                @if($contadores['alertas'] > 0)
                    <li><strong>Ação Necessária:</strong> Programar reposição dos {{ $contadores['alertas'] }} item(ns) em alerta nos próximos dias.</li>
                @endif
                @if($contadores['adequados'] > 0)
                    <li><strong>Monitoramento:</strong> Manter acompanhamento dos {{ $contadores['adequados'] }} item(ns) com estoque adequado.</li>
                @endif
                <li><strong>Revisão:</strong> Realizar nova verificação de estoque em 24-48 horas.</li>
                <li><strong>Fornecedores:</strong> Manter contato ativo com fornecedores para garantir disponibilidade.</li>
            </ul>
        </div>
    @else
        <div class="no-items">
            <h3>✅ Situação Ideal!</h3>
            <p>Todos os itens estão com estoque adequado para o evento.</p>
            <p>Continue monitorando regularmente para manter este status.</p>
        </div>
    @endif

    <div class="footer">
        <p>Relatório gerado automaticamente pelo Sistema de Gestão de Eventos em {{ $dataGeracao }}</p>
        <p>Este documento contém informações confidenciais e deve ser tratado com sigilo.</p>
        <p><strong>Próxima verificação recomendada:</strong> {{ \Carbon\Carbon::now()->addDays(1)->format('d/m/Y') }}</p>
    </div>
</body>
</html>