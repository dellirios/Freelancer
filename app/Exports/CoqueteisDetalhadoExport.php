<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

/**
 * Classe responsável pela exportação do relatório de coquetéis detalhado para Excel
 * 
 * Esta classe implementa as interfaces necessárias do Laravel Excel para gerar
 * uma planilha formatada com os dados dos coquetéis e seus ingredientes
 */
class CoqueteisDetalhadoExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $evento;
    protected $coqueteis;

    /**
     * Construtor da classe de exportação
     * 
     * @param mixed $evento Dados do evento
     * @param mixed $coqueteis Coleção de coquetéis com ingredientes
     */
    public function __construct($evento, $coqueteis)
    {
        $this->evento = $evento;
        $this->coqueteis = $coqueteis;
    }

    /**
     * Retorna a coleção de dados para exportação
     * 
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $data = collect();
        
        // Adiciona informações do evento
        $data->push([
            'INFORMAÇÕES DO EVENTO',
            '',
            '',
            '',
            '',
            '',
            ''
        ]);
        
        $data->push([
            'Nome do Evento:',
            $this->evento->nome,
            '',
            '',
            '',
            '',
            ''
        ]);
        
        $data->push([
            'Data:',
            \Carbon\Carbon::parse($this->evento->data_evento)->format('d/m/Y'),
            '',
            '',
            '',
            '',
            ''
        ]);
        
        $data->push([
            'Local:',
            $this->evento->local ?? 'Não informado',
            '',
            '',
            '',
            '',
            ''
        ]);
        
        $data->push([
            'Número de Convidados:',
            $this->evento->numero_convidados ?? 'Não informado',
            '',
            '',
            '',
            '',
            ''
        ]);
        
        // Linha em branco
        $data->push(['', '', '', '', '', '', '']);
        
        // Resumo
        $data->push([
            'RESUMO GERAL',
            '',
            '',
            '',
            '',
            '',
            ''
        ]);
        
        $data->push([
            'Total de Coquetéis:',
            count($this->coqueteis),
            '',
            '',
            '',
            '',
            ''
        ]);
        
        $totalIngredientes = $this->coqueteis->sum(function($coquetel) {
            return count($coquetel->ingredientes);
        });
        
        $data->push([
            'Total de Ingredientes:',
            $totalIngredientes,
            '',
            '',
            '',
            '',
            ''
        ]);
        
        $data->push([
            'Total de Doses Estimadas:',
            $this->coqueteis->sum('quantidade_estimada'),
            '',
            '',
            '',
            '',
            ''
        ]);
        
        // Duas linhas em branco
        $data->push(['', '', '', '', '', '', '']);
        $data->push(['', '', '', '', '', '', '']);
        
        // Cabeçalho dos coquetéis
        $data->push([
            'DETALHAMENTO DOS COQUETÉIS',
            '',
            '',
            '',
            '',
            '',
            ''
        ]);
        
        // Linha em branco
        $data->push(['', '', '', '', '', '', '']);

        // Dados dos coquetéis
        foreach ($this->coqueteis as $coquetel) {
            // Nome do coquetel
            $data->push([
                'COQUETEL: ' . strtoupper($coquetel->nome),
                '',
                '',
                '',
                '',
                '',
                ''
            ]);
            
            // Informações do coquetel
            $data->push([
                'Quantidade Estimada:',
                $coquetel->quantidade_estimada . ' doses',
                '',
                '',
                '',
                '',
                ''
            ]);
            
            if ($coquetel->tempo_preparo) {
                $data->push([
                    'Tempo de Preparo:',
                    $coquetel->tempo_preparo,
                    '',
                    '',
                    '',
                    '',
                    ''
                ]);
            }
            
            if ($coquetel->descricao) {
                $data->push([
                    'Descrição:',
                    $coquetel->descricao,
                    '',
                    '',
                    '',
                    '',
                    ''
                ]);
            }
            
            // Linha em branco
            $data->push(['', '', '', '', '', '', '']);
            
            // Cabeçalho dos ingredientes
            $data->push([
                'Ingrediente',
                'Quantidade por Dose',
                'Unidade',
                'Total Necessário',
                'Observações',
                '',
                ''
            ]);
            
            // Ingredientes
            foreach ($coquetel->ingredientes as $ingrediente) {
                $totalNecessario = $ingrediente->quantidade * $coquetel->quantidade_estimada;
                
                $data->push([
                    $ingrediente->nome,
                    $ingrediente->quantidade,
                    $ingrediente->unidade,
                    $totalNecessario . ' ' . $ingrediente->unidade,
                    $ingrediente->observacoes ?? '',
                    '',
                    ''
                ]);
            }
            
            // Modo de preparo
            if ($coquetel->modo_preparo) {
                $data->push(['', '', '', '', '', '', '']);
                $data->push([
                    'MODO DE PREPARO:',
                    '',
                    '',
                    '',
                    '',
                    '',
                    ''
                ]);
                
                // Quebra o modo de preparo em linhas
                $linhasPreparo = explode("\n", $coquetel->modo_preparo);
                foreach ($linhasPreparo as $linha) {
                    if (trim($linha)) {
                        $data->push([
                            trim($linha),
                            '',
                            '',
                            '',
                            '',
                            '',
                            ''
                        ]);
                    }
                }
            }
            
            // Duas linhas em branco entre coquetéis
            $data->push(['', '', '', '', '', '', '']);
            $data->push(['', '', '', '', '', '', '']);
        }
        
        return $data;
    }

    /**
     * Define os cabeçalhos da planilha
     * 
     * @return array
     */
    public function headings(): array
    {
        return [
            'Relatório de Coquetéis Detalhado - ' . $this->evento->nome,
            '',
            '',
            '',
            '',
            'Gerado em: ' . now()->format('d/m/Y H:i'),
            ''
        ];
    }

    /**
     * Define as larguras das colunas
     * 
     * @return array
     */
    public function columnWidths(): array
    {
        return [
            'A' => 25,
            'B' => 20,
            'C' => 15,
            'D' => 20,
            'E' => 25,
            'F' => 15,
            'G' => 15,
        ];
    }

    /**
     * Define o título da planilha
     * 
     * @return string
     */
    public function title(): string
    {
        return 'Coquetéis Detalhado';
    }

    /**
     * Aplica estilos à planilha
     * 
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        // Estilo do cabeçalho principal
        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 14,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2563EB']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);

        // Mescla o cabeçalho principal
        $sheet->mergeCells('A1:E1');
        $sheet->mergeCells('F1:G1');

        // Aplica estilos condicionais baseados no conteúdo
        $highestRow = $sheet->getHighestRow();
        
        for ($row = 2; $row <= $highestRow; $row++) {
            $cellValue = $sheet->getCell('A' . $row)->getValue();
            
            // Títulos de seções
            if (strpos($cellValue, 'INFORMAÇÕES DO EVENTO') !== false ||
                strpos($cellValue, 'RESUMO GERAL') !== false ||
                strpos($cellValue, 'DETALHAMENTO DOS COQUETÉIS') !== false) {
                
                $sheet->getStyle('A' . $row . ':G' . $row)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                        'color' => ['rgb' => 'FFFFFF']
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '1E40AF']
                    ]
                ]);
                
                $sheet->mergeCells('A' . $row . ':G' . $row);
            }
            
            // Nomes dos coquetéis
            if (strpos($cellValue, 'COQUETEL:') !== false) {
                $sheet->getStyle('A' . $row . ':G' . $row)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 11,
                        'color' => ['rgb' => 'FFFFFF']
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '7C3AED']
                    ]
                ]);
                
                $sheet->mergeCells('A' . $row . ':G' . $row);
            }
            
            // Cabeçalhos de ingredientes
            if ($cellValue === 'Ingrediente') {
                $sheet->getStyle('A' . $row . ':E' . $row)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => '374151']
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F3F4F6']
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'D1D5DB']
                        ]
                    ]
                ]);
            }
            
            // Modo de preparo
            if (strpos($cellValue, 'MODO DE PREPARO') !== false) {
                $sheet->getStyle('A' . $row . ':G' . $row)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => '92400E']
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FEF3C7']
                    ]
                ]);
                
                $sheet->mergeCells('A' . $row . ':G' . $row);
            }
        }

        return [];
    }
}