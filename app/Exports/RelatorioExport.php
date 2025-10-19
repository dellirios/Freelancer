<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

/**
 * Classe para exportação de relatórios em Excel
 * Suporta diferentes tipos de relatórios com formatação personalizada
 */
class RelatorioExport implements FromCollection, WithHeadings, WithStyles, WithTitle, WithColumnWidths
{
    protected $dados;
    protected $tipo;
    protected $evento;
    protected $cabecalhos;
    protected $titulo;

    /**
     * Construtor da classe de exportação
     * 
     * @param array $dados Dados do relatório
     * @param string $tipo Tipo do relatório (itens-extras, itens-reposicao, alertas-estoque)
     * @param object $evento Dados do evento
     */
    public function __construct($dados, $tipo, $evento)
    {
        $this->dados = collect($dados);
        $this->tipo = $tipo;
        $this->evento = $evento;
        $this->definirCabecalhos();
        $this->definirTitulo();
    }

    /**
     * Retorna a coleção de dados para exportação
     */
    public function collection()
    {
        return $this->dados->map(function ($item) {
            switch ($this->tipo) {
                case 'itens-extras':
                    return [
                        'nome' => $item['nome'] ?? '',
                        'categoria' => $item['categoria'] ?? '',
                        'descricao' => $item['descricao'] ?? '',
                        'quantidade' => $item['quantidade'] ?? 0,
                        'unidade_medida' => $item['unidade_medida'] ?? '',
                        'preco_unitario' => 'R$ ' . number_format($item['preco_unitario'] ?? 0, 2, ',', '.'),
                        'custo_total' => 'R$ ' . number_format($item['custo_total'] ?? 0, 2, ',', '.'),
                        'observacoes' => $item['observacoes'] ?? ''
                    ];

                case 'itens-reposicao':
                    return [
                        'nome' => $item['nome'] ?? '',
                        'categoria' => $item['categoria'] ?? '',
                        'estoque_atual' => $item['estoque_atual'] ?? 0,
                        'quantidade_necessaria' => $item['quantidade_necessaria'] ?? 0,
                        'quantidade_comprar' => $item['quantidade_comprar'] ?? 0,
                        'unidade_medida' => $item['unidade_medida'] ?? '',
                        'prioridade' => ucfirst($item['prioridade'] ?? ''),
                        'custo_estimado' => 'R$ ' . number_format($item['custo_estimado'] ?? 0, 2, ',', '.')
                    ];

                case 'alertas-estoque':
                    return [
                        'nome' => $item['nome'] ?? '',
                        'categoria' => $item['categoria'] ?? '',
                        'estoque_atual' => $item['estoque_atual'] ?? 0,
                        'quantidade_necessaria' => $item['quantidade_necessaria'] ?? 0,
                        'unidade_medida' => $item['unidade_medida'] ?? '',
                        'nivel_alerta' => ucfirst($item['nivel_alerta'] ?? ''),
                        'disponivel' => $item['disponivel'] ? 'Sim' : 'Não',
                        'acao_recomendada' => $item['acao_recomendada'] ?? ''
                    ];

                default:
                    return $item;
            }
        });
    }

    /**
     * Define os cabeçalhos das colunas
     */
    public function headings(): array
    {
        return $this->cabecalhos;
    }

    /**
     * Define o título da planilha
     */
    public function title(): string
    {
        return $this->titulo;
    }

    /**
     * Define a largura das colunas
     */
    public function columnWidths(): array
    {
        switch ($this->tipo) {
            case 'itens-extras':
                return [
                    'A' => 25, // Nome
                    'B' => 15, // Categoria
                    'C' => 30, // Descrição
                    'D' => 12, // Quantidade
                    'E' => 12, // Unidade
                    'F' => 15, // Preço Unit.
                    'G' => 15, // Custo Total
                    'H' => 25  // Observações
                ];

            case 'itens-reposicao':
                return [
                    'A' => 25, // Nome
                    'B' => 15, // Categoria
                    'C' => 12, // Estoque Atual
                    'D' => 15, // Qtd Necessária
                    'E' => 15, // Qtd Comprar
                    'F' => 12, // Unidade
                    'G' => 12, // Prioridade
                    'H' => 15  // Custo Estimado
                ];

            case 'alertas-estoque':
                return [
                    'A' => 25, // Nome
                    'B' => 15, // Categoria
                    'C' => 12, // Estoque Atual
                    'D' => 15, // Qtd Necessária
                    'E' => 12, // Unidade
                    'F' => 12, // Nível Alerta
                    'G' => 12, // Disponível
                    'H' => 20  // Ação Recomendada
                ];

            default:
                return [];
        }
    }

    /**
     * Aplica estilos à planilha
     */
    public function styles(Worksheet $sheet)
    {
        // Estilo do cabeçalho
        $sheet->getStyle('A1:' . $sheet->getHighestColumn() . '1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F46E5']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        // Estilo das células de dados
        $lastRow = $sheet->getHighestRow();
        $lastColumn = $sheet->getHighestColumn();
        
        $sheet->getStyle('A2:' . $lastColumn . $lastRow)->applyFromArray([
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC']
                ]
            ]
        ]);

        // Aplicar cores baseadas no tipo de relatório
        if ($this->tipo === 'alertas-estoque') {
            $this->aplicarCoresAlertas($sheet, $lastRow);
        } elseif ($this->tipo === 'itens-reposicao') {
            $this->aplicarCoresPrioridade($sheet, $lastRow);
        }

        // Auto-ajustar altura das linhas
        for ($i = 1; $i <= $lastRow; $i++) {
            $sheet->getRowDimension($i)->setRowHeight(-1);
        }

        return $sheet;
    }

    /**
     * Define os cabeçalhos baseados no tipo de relatório
     */
    private function definirCabecalhos()
    {
        switch ($this->tipo) {
            case 'itens-extras':
                $this->cabecalhos = [
                    'Nome do Item',
                    'Categoria',
                    'Descrição',
                    'Quantidade',
                    'Unidade',
                    'Preço Unitário',
                    'Custo Total',
                    'Observações'
                ];
                break;

            case 'itens-reposicao':
                $this->cabecalhos = [
                    'Nome do Item',
                    'Categoria',
                    'Estoque Atual',
                    'Qtd Necessária',
                    'Qtd a Comprar',
                    'Unidade',
                    'Prioridade',
                    'Custo Estimado'
                ];
                break;

            case 'alertas-estoque':
                $this->cabecalhos = [
                    'Nome do Item',
                    'Categoria',
                    'Estoque Atual',
                    'Qtd Necessária',
                    'Unidade',
                    'Nível de Alerta',
                    'Disponível',
                    'Ação Recomendada'
                ];
                break;

            default:
                $this->cabecalhos = [];
        }
    }

    /**
     * Define o título da planilha baseado no tipo
     */
    private function definirTitulo()
    {
        $nomeEvento = $this->evento->nome ?? 'Evento';
        
        switch ($this->tipo) {
            case 'itens-extras':
                $this->titulo = 'Itens Extras - ' . $nomeEvento;
                break;
            case 'itens-reposicao':
                $this->titulo = 'Itens Reposição - ' . $nomeEvento;
                break;
            case 'alertas-estoque':
                $this->titulo = 'Alertas Estoque - ' . $nomeEvento;
                break;
            default:
                $this->titulo = 'Relatório - ' . $nomeEvento;
        }
    }

    /**
     * Aplica cores baseadas no nível de alerta
     */
    private function aplicarCoresAlertas($sheet, $lastRow)
    {
        for ($i = 2; $i <= $lastRow; $i++) {
            $nivelAlerta = $sheet->getCell('F' . $i)->getValue();
            
            $cor = '';
            switch (strtolower($nivelAlerta)) {
                case 'crítico':
                case 'critico':
                    $cor = 'FFEBEE'; // Vermelho claro
                    break;
                case 'alerta':
                    $cor = 'FFF8E1'; // Amarelo claro
                    break;
                case 'adequado':
                    $cor = 'E8F5E8'; // Verde claro
                    break;
            }
            
            if ($cor) {
                $sheet->getStyle('A' . $i . ':H' . $i)->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => $cor]
                    ]
                ]);
            }
        }
    }

    /**
     * Aplica cores baseadas na prioridade
     */
    private function aplicarCoresPrioridade($sheet, $lastRow)
    {
        for ($i = 2; $i <= $lastRow; $i++) {
            $prioridade = $sheet->getCell('G' . $i)->getValue();
            
            $cor = '';
            switch (strtolower($prioridade)) {
                case 'crítico':
                case 'critico':
                    $cor = 'FFEBEE'; // Vermelho claro
                    break;
                case 'alta':
                    $cor = 'FFF8E1'; // Amarelo claro
                    break;
                case 'normal':
                    $cor = 'E8F5E8'; // Verde claro
                    break;
            }
            
            if ($cor) {
                $sheet->getStyle('A' . $i . ':H' . $i)->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => $cor]
                    ]
                ]);
            }
        }
    }
}