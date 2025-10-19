<?php

namespace Database\Seeders;

use App\Models\Epi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Seeder para criar EPIs básicos do sistema
 * 
 * Cria equipamentos de proteção individual essenciais
 * para diferentes tipos de atividades industriais.
 */
class EpiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $epis = [
            [
                'nome' => 'Capacete de Segurança',
                'descricao' => 'Capacete de proteção contra impactos, fabricado em polietileno de alta densidade.',
                'categoria' => 'outros',
                'certificacao' => 'CA 12345',
                'tamanhos_disponiveis' => json_encode(['Único']),
                'instrucoes_uso' => 'Verificar integridade antes do uso. Substituir em caso de rachaduras.',
                'validade_dias' => 1825, // 5 anos
                'preco_unitario' => 25.90,
                'fornecedor' => 'SafetyPro',
                'obrigatorio_por_lei' => true,
                'riscos_protegidos' => 'Impactos na cabeça, quedas de objetos',
                'ativo' => true
            ],
            [
                'nome' => 'Óculos de Proteção',
                'descricao' => 'Óculos de segurança com lentes em policarbonato, proteção UV.',
                'categoria' => 'oculos',
                'certificacao' => 'CA 23456',
                'tamanhos_disponiveis' => json_encode(['Único']),
                'instrucoes_uso' => 'Lentes antiembaçantes e antirrisco.',
                'validade_dias' => 1095, // 3 anos
                'preco_unitario' => 15.50,
                'fornecedor' => 'VisionSafe',
                'obrigatorio_por_lei' => true,
                'riscos_protegidos' => 'Proteção contra partículas e radiação UV',
                'ativo' => true
            ],
            [
                'nome' => 'Luvas de Segurança',
                'descricao' => 'Luvas de proteção em couro bovino, punho de 7cm.',
                'categoria' => 'luvas',
                'certificacao' => 'CA 34567',
                'tamanhos_disponiveis' => json_encode(['P', 'M', 'G', 'GG']),
                'instrucoes_uso' => 'Verificar integridade antes do uso.',
                'validade_dias' => 1460, // 4 anos
                'preco_unitario' => 12.80,
                'fornecedor' => 'HandProtect',
                'obrigatorio_por_lei' => true,
                'riscos_protegidos' => 'Cortes, abrasões e perfurações nas mãos',
                'ativo' => true
            ],
            [
                'nome' => 'Calçado de Segurança',
                'descricao' => 'Botina de segurança com biqueira de aço, solado antiderrapante.',
                'categoria' => 'calcado_seguranca',
                'certificacao' => 'CA 45678',
                'tamanhos_disponiveis' => json_encode(['34', '35', '36', '37', '38', '39', '40', '41', '42', '43', '44', '45', '46', '47', '48']),
                'instrucoes_uso' => 'Verificar solado e biqueira antes do uso.',
                'validade_dias' => 1825, // 5 anos
                'preco_unitario' => 89.90,
                'fornecedor' => 'FootSafe',
                'obrigatorio_por_lei' => true,
                'riscos_protegidos' => 'Impactos nos pés, perfurações, escorregões',
                'ativo' => true
            ],
            [
                'nome' => 'Protetor Auricular',
                'descricao' => 'Protetor auricular tipo concha, atenuação de 25dB.',
                'categoria' => 'protetor_auricular',
                'certificacao' => 'CA 56789',
                'tamanhos_disponiveis' => json_encode(['Único']),
                'instrucoes_uso' => 'Ajustar corretamente sobre as orelhas.',
                'validade_dias' => 1095, // 3 anos
                'preco_unitario' => 18.70,
                'fornecedor' => 'HearSafe',
                'obrigatorio_por_lei' => true,
                'riscos_protegidos' => 'Ruído excessivo, perda auditiva',
                'ativo' => true
            ],
            [
                'nome' => 'Cinto de Segurança',
                'descricao' => 'Cinto de segurança tipo paraquedista com 4 pontos de ancoragem.',
                'categoria' => 'outros',
                'certificacao' => 'CA 67890',
                'tamanhos_disponiveis' => json_encode(['P', 'M', 'G', 'GG']),
                'instrucoes_uso' => 'Inspeção obrigatória a cada 6 meses.',
                'validade_dias' => 1825, // 5 anos
                'preco_unitario' => 145.00,
                'fornecedor' => 'HeightSafe',
                'obrigatorio_por_lei' => true,
                'riscos_protegidos' => 'Quedas de altura',
                'ativo' => true
            ],
            [
                'nome' => 'Máscara Respiratória',
                'descricao' => 'Respirador semifacial com filtro P2, proteção contra poeiras e névoas.',
                'categoria' => 'mascara',
                'certificacao' => 'CA 78901',
                'tamanhos_disponiveis' => json_encode(['P', 'M', 'G']),
                'instrucoes_uso' => 'Teste de vedação obrigatório antes do uso.',
                'validade_dias' => 730, // 2 anos
                'preco_unitario' => 35.60,
                'fornecedor' => 'BreathSafe',
                'obrigatorio_por_lei' => true,
                'riscos_protegidos' => 'Inalação de poeiras e névoas tóxicas',
                'ativo' => true
            ],
            [
                'nome' => 'Colete Refletivo',
                'descricao' => 'Colete de sinalização com faixas refletivas, alta visibilidade.',
                'categoria' => 'outros',
                'certificacao' => 'CA 89012',
                'tamanhos_disponiveis' => json_encode(['P', 'M', 'G', 'GG']),
                'instrucoes_uso' => 'Usar sempre em áreas de trânsito de veículos.',
                'validade_dias' => 1460, // 4 anos
                'preco_unitario' => 22.30,
                'fornecedor' => 'VisibilitySafe',
                'obrigatorio_por_lei' => true,
                'riscos_protegidos' => 'Atropelamentos, baixa visibilidade',
                'ativo' => true
            ],
            [
                'nome' => 'Máscara de Solda',
                'descricao' => 'Máscara de solda com visor escurecimento automático, filtro DIN 9-13.',
                'categoria' => 'outros',
                'certificacao' => 'CA 90123',
                'tamanhos_disponiveis' => json_encode(['Único']),
                'instrucoes_uso' => 'Verificar funcionamento do escurecimento automático.',
                'validade_dias' => 1825, // 5 anos
                'preco_unitario' => 185.00,
                'fornecedor' => 'WeldSafe',
                'obrigatorio_por_lei' => true,
                'riscos_protegidos' => 'Radiação de solda, respingos metálicos',
                'ativo' => true
            ],
            [
                'nome' => 'Luvas de Couro para Solda',
                'descricao' => 'Luvas de couro para soldagem, manga longa 35cm.',
                'categoria' => 'luvas',
                'certificacao' => 'CA 01234',
                'tamanhos_disponiveis' => json_encode(['P', 'M', 'G', 'GG']),
                'instrucoes_uso' => 'Verificar integridade do couro antes do uso.',
                'validade_dias' => 1460, // 4 anos
                'preco_unitario' => 28.90,
                'fornecedor' => 'WeldProtect',
                'obrigatorio_por_lei' => true,
                'riscos_protegidos' => 'Queimaduras por solda, respingos metálicos',
                'ativo' => true
            ]
        ];
        
        foreach ($epis as $epiData) {
            Epi::create($epiData);
        }
        
        $this->command->info('EPIs criados com sucesso!');
    }
}
