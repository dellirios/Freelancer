<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Itens Extras - {{ $evento->nome }}</title>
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
            border-bottom: 2px solid #007bff;
            padding-bottom: 15px;
        }
        
        .header h1 {
            color: #007bff;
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
            background-color: #e3f2fd;
            padding: 15px;
            text-align: center;
            border: 1px solid #bbdefb;
            width: 33.33%;
        }
        
        .summary-card h3 {
            margin: 0 0 10px 0;
            color: #1976d2;
            font-size: 14px;
        }
        
        .summary-card .value {
            font-size: 18px;
            font-weight: bold;
            color: #0d47a1;
        }
        
        .section-title {
            background-color: #007bff;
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
        
        .currency {
            font-weight: bold;
            color: #28a745;
        }
        
        .category-section {
            margin-bottom: 25px;
        }
        
        .category-title {
            background-color: #6c757d;
            color: white;
            padding: 8px 12px;
            margin: 15px 0 5px 0;
            font-size: 14px;
            font-weight: bold;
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
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Itens Extras</h1>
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
        <div class="summary-card">
            <h3>Total de Itens</h3>
            <div class="value">{{ count($itensExtras) }}</div>
        </div>
        <div class="summary-card">
            <h3>Categorias</h3>
            <div class="value">{{ count($itensPorCategoria) }}</div>
        </div>
        <div class="summary-card">
            <h3>Custo Total</h3>
            <div class="value currency">R$ {{ number_format($custoTotal, 2, ',', '.') }}</div>
        </div>
    </div>

    @if(count($itensExtras) > 0)
        <div class="section-title">Lista Completa de Itens</div>
        
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 25%">Item</th>
                    <th style="width: 15%">Categoria</th>
                    <th style="width: 20%">Descrição</th>
                    <th style="width: 8%">Qtd</th>
                    <th style="width: 8%">Unidade</th>
                    <th style="width: 12%">Preço Unit.</th>
                    <th style="width: 12%">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($itensExtras as $item)
                <tr>
                    <td><strong>{{ $item['nome'] }}</strong></td>
                    <td>{{ $item['categoria'] }}</td>
                    <td>{{ $item['descricao'] ?: '-' }}</td>
                    <td class="text-center">{{ $item['quantidade'] }}</td>
                    <td class="text-center">{{ $item['unidade_medida'] }}</td>
                    <td class="text-right">R$ {{ number_format($item['preco_unitario'], 2, ',', '.') }}</td>
                    <td class="text-right currency">R$ {{ number_format($item['custo_total'], 2, ',', '.') }}</td>
                </tr>
                @if($item['observacoes'])
                <tr>
                    <td colspan="7" style="font-size: 9px; color: #666; font-style: italic;">
                        <strong>Observações:</strong> {{ $item['observacoes'] }}
                    </td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>

        @if(count($itensPorCategoria) > 1)
            <div class="section-title">Resumo por Categoria</div>
            
            @foreach($itensPorCategoria as $categoria => $itens)
                <div class="category-section">
                    <div class="category-title">{{ $categoria }} ({{ count($itens) }} itens)</div>
                    
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th style="width: 40%">Item</th>
                                <th style="width: 15%">Quantidade</th>
                                <th style="width: 15%">Preço Unit.</th>
                                <th style="width: 15%">Total</th>
                                <th style="width: 15%">% do Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $totalCategoria = 0; @endphp
                            @foreach($itens as $item)
                                @php $totalCategoria += $item['custo_total']; @endphp
                                <tr>
                                    <td>{{ $item['nome'] }}</td>
                                    <td class="text-center">{{ $item['quantidade'] }} {{ $item['unidade_medida'] }}</td>
                                    <td class="text-right">R$ {{ number_format($item['preco_unitario'], 2, ',', '.') }}</td>
                                    <td class="text-right currency">R$ {{ number_format($item['custo_total'], 2, ',', '.') }}</td>
                                    <td class="text-right">{{ $custoTotal > 0 ? number_format(($item['custo_total'] / $custoTotal) * 100, 1) : 0 }}%</td>
                                </tr>
                            @endforeach
                            <tr style="background-color: #f8f9fa; font-weight: bold;">
                                <td colspan="3">Subtotal da Categoria</td>
                                <td class="text-right currency">R$ {{ number_format($totalCategoria, 2, ',', '.') }}</td>
                                <td class="text-right">{{ $custoTotal > 0 ? number_format(($totalCategoria / $custoTotal) * 100, 1) : 0 }}%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endforeach
        @endif

        <div class="total-section">
            <h3>Custo Total do Evento</h3>
            <div class="total-value">R$ {{ number_format($custoTotal, 2, ',', '.') }}</div>
        </div>
    @else
        <div class="no-items">
            <h3>Nenhum item extra encontrado</h3>
            <p>Este evento não possui itens extras cadastrados.</p>
        </div>
    @endif

    <div class="footer">
        <p>Relatório gerado automaticamente pelo Sistema de Gestão de Eventos em {{ $dataGeracao }}</p>
        <p>Este documento contém informações confidenciais e deve ser tratado com sigilo.</p>
    </div>
</body>
</html>