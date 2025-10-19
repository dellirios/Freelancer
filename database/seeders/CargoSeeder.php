<?php

namespace Database\Seeders;

use App\Models\Cargo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Seeder para criar cargos iniciais do sistema
 * 
 * Cria cargos básicos com diferentes níveis hierárquicos
 * e EPIs necessários para cada função.
 */
class CargoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cargos = [
            [
                'nome' => 'Auxiliar de Produção',
                'descricao' => 'Responsável por auxiliar nas atividades de produção, seguindo procedimentos e normas de segurança.',
                'uniforme_padrao' => 'Camisa polo, calça jeans, calçado de segurança',
                'quantidade_uniformes' => 2,
                'epis_necessarios' => 'Capacete de segurança, Óculos de proteção, Luvas de segurança, Calçado de segurança, Protetor auricular',
                'salario_base' => 1500.00,
                'nivel_acesso' => 'basico',
                'ativo' => true
            ],
            [
                'nome' => 'Operador de Máquinas',
                'descricao' => 'Opera equipamentos e máquinas industriais, realizando manutenção preventiva básica.',
                'uniforme_padrao' => 'Macacão de trabalho, calçado de segurança',
                'quantidade_uniformes' => 2,
                'epis_necessarios' => 'Capacete de segurança, Óculos de proteção, Luvas de segurança, Calçado de segurança, Protetor auricular, Cinto de segurança, Máscara respiratória',
                'salario_base' => 2200.00,
                'nivel_acesso' => 'intermediario',
                'ativo' => true
            ],
            [
                'nome' => 'Técnico de Segurança do Trabalho',
                'descricao' => 'Responsável pela implementação e fiscalização das normas de segurança e saúde ocupacional.',
                'uniforme_padrao' => 'Camisa polo, calça social, calçado de segurança',
                'quantidade_uniformes' => 2,
                'epis_necessarios' => 'Capacete de segurança, Óculos de proteção, Calçado de segurança, Colete refletivo',
                'salario_base' => 3500.00,
                'nivel_acesso' => 'avancado',
                'ativo' => true
            ],
            [
                'nome' => 'Auxiliar Administrativo',
                'descricao' => 'Executa atividades administrativas de apoio aos diversos departamentos da empresa.',
                'uniforme_padrao' => 'Camisa social, calça social, calçado social',
                'quantidade_uniformes' => 2,
                'epis_necessarios' => '',
                'salario_base' => 1800.00,
                'nivel_acesso' => 'basico',
                'ativo' => true
            ],
            [
                'nome' => 'Analista de RH',
                'descricao' => 'Responsável pelos processos de recursos humanos, incluindo recrutamento, seleção e desenvolvimento.',
                'uniforme_padrao' => 'Traje executivo',
                'quantidade_uniformes' => 3,
                'epis_necessarios' => '',
                'salario_base' => 4200.00,
                'nivel_acesso' => 'intermediario',
                'ativo' => true
            ],
            [
                'nome' => 'Supervisor de Produção',
                'descricao' => 'Supervisiona as atividades de produção, garantindo qualidade, produtividade e segurança.',
                'uniforme_padrao' => 'Camisa social, calça social, calçado social',
                'quantidade_uniformes' => 3,
                'epis_necessarios' => 'Capacete de segurança, Óculos de proteção, Calçado de segurança, Colete refletivo',
                'salario_base' => 5500.00,
                'nivel_acesso' => 'gerencial',
                'ativo' => true
            ],
            [
                'nome' => 'Gerente de Operações',
                'descricao' => 'Gerencia as operações da empresa, definindo estratégias e metas operacionais.',
                'uniforme_padrao' => 'Terno executivo, calçado social',
                'quantidade_uniformes' => 3,
                'epis_necessarios' => 'Calçado de segurança',
                'salario_base' => 8500.00,
                'nivel_acesso' => 'gerencial',
                'ativo' => true
            ],
            [
                'nome' => 'Soldador',
                'descricao' => 'Executa serviços de soldagem em estruturas metálicas e equipamentos industriais.',
                'uniforme_padrao' => 'Macacão de trabalho, calçado de segurança',
                'quantidade_uniformes' => 3,
                'epis_necessarios' => 'Capacete de segurança, Máscara de solda, Luvas de couro, Avental de couro, Calçado de segurança, Protetor auricular, Óculos de segurança',
                'salario_base' => 2800.00,
                'nivel_acesso' => 'intermediario',
                'ativo' => true
            ],
            [
                'nome' => 'Eletricista Industrial',
                'descricao' => 'Realiza instalação, manutenção e reparo de sistemas elétricos industriais.',
                'uniforme_padrao' => 'Macacão de trabalho, calçado isolante',
                'quantidade_uniformes' => 2,
                'epis_necessarios' => 'Capacete de segurança, Óculos de proteção, Luvas isolantes, Calçado de segurança, Cinto de segurança, Detector de tensão',
                'salario_base' => 3200.00,
                'nivel_acesso' => 'avancado',
                'ativo' => true
            ],
            [
                'nome' => 'Auxiliar de Limpeza',
                'descricao' => 'Responsável pela limpeza e organização das instalações da empresa.',
                'uniforme_padrao' => 'Camiseta, calça, calçado antiderrapante',
                'quantidade_uniformes' => 2,
                'epis_necessarios' => 'Luvas de borracha, Calçado antiderrapante, Avental impermeável',
                'salario_base' => 1320.00,
                'nivel_acesso' => 'basico',
                'ativo' => true
            ]
        ];
        
        foreach ($cargos as $cargoData) {
            Cargo::create($cargoData);
        }
        
        $this->command->info('Cargos criados com sucesso!');
    }
}
