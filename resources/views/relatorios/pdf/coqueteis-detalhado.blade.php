<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Coquetéis Detalhado - {{ $evento->nome }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            background: #fff;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #2563eb;
        }

        .header h1 {
            font-size: 24px;
            color: #1e40af;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .header .subtitle {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 15px;
        }

        .event-info {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid #2563eb;
        }

        .event-info h2 {
            font-size: 16px;
            color: #1e40af;
            margin-bottom: 10px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .info-item {
            display: flex;
            align-items: center;
        }

        .info-label {
            font-weight: bold;
            color: #374151;
            margin-right: 8px;
            min-width: 80px;
        }

        .info-value {
            color: #6b7280;
        }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
        }

        .summary-card h3 {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 8px;
        }

        .summary-card .value {
            font-size: 20px;
            font-weight: bold;
            color: #1f2937;
        }

        .cocktail-section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }

        .cocktail-header {
            background: #2563eb;
            color: white;
            padding: 12px 15px;
            border-radius: 8px 8px 0 0;
            margin-bottom: 0;
        }

        .cocktail-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .cocktail-meta {
            font-size: 11px;
            opacity: 0.9;
        }

        .cocktail-content {
            border: 1px solid #e5e7eb;
            border-top: none;
            border-radius: 0 0 8px 8px;
            padding: 15px;
            background: #fff;
        }

        .cocktail-description {
            margin-bottom: 15px;
            padding: 10px;
            background: #f8fafc;
            border-radius: 6px;
            font-style: italic;
            color: #4b5563;
        }

        .ingredients-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .ingredients-table th {
            background: #f3f4f6;
            padding: 8px 12px;
            text-align: left;
            font-weight: bold;
            color: #374151;
            border: 1px solid #d1d5db;
            font-size: 11px;
        }

        .ingredients-table td {
            padding: 8px 12px;
            border: 1px solid #e5e7eb;
            font-size: 11px;
        }

        .ingredients-table tr:nth-child(even) {
            background: #f9fafb;
        }

        .preparation-steps {
            background: #fef3c7;
            border: 1px solid #f59e0b;
            border-radius: 6px;
            padding: 12px;
            margin-top: 10px;
        }

        .preparation-steps h4 {
            color: #92400e;
            font-size: 12px;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .preparation-steps ol {
            margin-left: 20px;
            color: #78350f;
        }

        .preparation-steps li {
            margin-bottom: 4px;
            font-size: 11px;
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 10px;
        }

        .page-break {
            page-break-before: always;
        }

        @media print {
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
            
            .cocktail-section {
                page-break-inside: avoid;
            }
            
            .cocktail-header {
                page-break-after: avoid;
            }
        }
    </style>
</head>
<body>
    {{-- Cabeçalho --}}
    <div class="header">
        <h1>Relatório de Coquetéis Detalhado</h1>
        <div class="subtitle">Receitas completas e ingredientes necessários</div>
    </div>

    {{-- Informações do Evento --}}
    <div class="event-info">
        <h2>Informações do Evento</h2>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Evento:</span>
                <span class="info-value">{{ $evento->nome }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Data:</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($evento->data_evento)->format('d/m/Y') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Local:</span>
                <span class="info-value">{{ $evento->local ?? 'Não informado' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Convidados:</span>
                <span class="info-value">{{ $evento->numero_convidados ?? 'Não informado' }}</span>
            </div>
        </div>
    </div>

    {{-- Cards de Resumo --}}
    <div class="summary-cards">
        <div class="summary-card">
            <h3>Total de Coquetéis</h3>
            <div class="value">{{ count($coqueteis) }}</div>
        </div>
        <div class="summary-card">
            <h3>Total de Ingredientes</h3>
            <div class="value">
                {{ $coqueteis->sum(function($coquetel) { return count($coquetel->ingredientes); }) }}
            </div>
        </div>
        <div class="summary-card">
            <h3>Doses Estimadas</h3>
            <div class="value">{{ $coqueteis->sum('quantidade_estimada') }}</div>
        </div>
    </div>

    {{-- Lista de Coquetéis --}}
    @foreach($coqueteis as $index => $coquetel)
        @if($index > 0)
            <div class="page-break"></div>
        @endif
        
        <div class="cocktail-section">
            <div class="cocktail-header">
                <div class="cocktail-title">{{ $coquetel->nome }}</div>
                <div class="cocktail-meta">
                    Quantidade estimada: {{ $coquetel->quantidade_estimada }} doses
                    @if($coquetel->tempo_preparo)
                        | Tempo de preparo: {{ $coquetel->tempo_preparo }}
                    @endif
                </div>
            </div>
            
            <div class="cocktail-content">
                @if($coquetel->descricao)
                    <div class="cocktail-description">
                        {{ $coquetel->descricao }}
                    </div>
                @endif

                <h4 style="margin-bottom: 10px; color: #374151; font-size: 14px;">Ingredientes:</h4>
                <table class="ingredients-table">
                    <thead>
                        <tr>
                            <th>Ingrediente</th>
                            <th>Quantidade</th>
                            <th>Unidade</th>
                            <th>Total Necessário</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coquetel->ingredientes as $ingrediente)
                            <tr>
                                <td>{{ $ingrediente->nome }}</td>
                                <td>{{ $ingrediente->quantidade }}</td>
                                <td>{{ $ingrediente->unidade }}</td>
                                <td>
                                    {{ $ingrediente->quantidade * $coquetel->quantidade_estimada }} 
                                    {{ $ingrediente->unidade }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($coquetel->modo_preparo)
                    <div class="preparation-steps">
                        <h4>Modo de Preparo:</h4>
                        <div style="white-space: pre-line; font-size: 11px; color: #78350f;">{{ $coquetel->modo_preparo }}</div>
                    </div>
                @endif
            </div>
        </div>
    @endforeach

    {{-- Rodapé --}}
    <div class="footer">
        <p>Relatório gerado em {{ now()->format('d/m/Y H:i') }}</p>
        <p>Sistema de Gestão de Eventos</p>
    </div>
</body>
</html>