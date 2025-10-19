<?php

namespace Database\Seeders;

use App\Models\Uniforme;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Seeder para criar uniformes básicos do sistema
 * 
 * Cria peças de uniforme essenciais para diferentes
 * tipos de atividades profissionais.
 */
class UniformeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $uniformes = [
            [
                'nome' => 'Camisa Polo Masculina',
                'descricao' => 'Camisa polo masculina em piquet, manga curta, com bordado da empresa.',
                'categoria' => 'camisa',
                'tamanhos_disponiveis' => json_encode(['P', 'M', 'G', 'GG', 'XGG']),
                'cores_disponiveis' => json_encode(['Azul Marinho', 'Branco', 'Cinza']),
                'material' => 'Piquet 100% Algodão',
                'instrucoes_lavagem' => 'Lavagem até 40°C. Não usar alvejante. Passar a ferro em temperatura média.',
                'preco_unitario' => 35.90,
                'fornecedor' => 'Uniformes Brasil',
                'ativo' => true
            ],
            [
                'nome' => 'Camisa Polo Feminina',
                'descricao' => 'Camisa polo feminina em piquet, manga curta, com bordado da empresa.',
                'categoria' => 'camisa',
                'tamanhos_disponiveis' => json_encode(['PP', 'P', 'M', 'G', 'GG']),
                'cores_disponiveis' => json_encode(['Azul Marinho', 'Branco', 'Cinza']),
                'material' => 'Piquet 100% Algodão',
                'instrucoes_lavagem' => 'Lavagem até 40°C. Não usar alvejante. Passar a ferro em temperatura média.',
                'preco_unitario' => 35.90,
                'fornecedor' => 'Uniformes Brasil',
                'ativo' => true
            ],
            [
                'nome' => 'Calça Social Masculina',
                'descricao' => 'Calça social masculina em tecido tropical, corte reto.',
                'categoria' => 'calca',
                'tamanhos_disponiveis' => json_encode(['38', '40', '42', '44', '46', '48', '50']),
                'cores_disponiveis' => json_encode(['Preto', 'Azul Marinho', 'Cinza']),
                'material' => 'Tropical 67% Poliéster 33% Viscose',
                'instrucoes_lavagem' => 'Lavagem a seco recomendada. Passar a ferro em temperatura baixa.',
                'preco_unitario' => 89.90,
                'fornecedor' => 'Alfaiataria Premium',
                'ativo' => true
            ],
            [
                'nome' => 'Calça Social Feminina',
                'descricao' => 'Calça social feminina em tecido tropical, corte reto.',
                'categoria' => 'calca',
                'tamanhos_disponiveis' => json_encode(['36', '38', '40', '42', '44', '46', '48']),
                'cores_disponiveis' => json_encode(['Preto', 'Azul Marinho', 'Cinza']),
                'material' => 'Tropical 67% Poliéster 33% Viscose',
                'instrucoes_lavagem' => 'Lavagem a seco recomendada. Passar a ferro em temperatura baixa.',
                'preco_unitario' => 89.90,
                'fornecedor' => 'Alfaiataria Premium',
                'ativo' => true
            ],
            [
                'nome' => 'Sapato Social Masculino',
                'descricao' => 'Sapato social masculino em couro legítimo, solado de borracha.',
                'categoria' => 'sapato',
                'tamanhos_disponiveis' => json_encode(['38', '39', '40', '41', '42', '43', '44', '45']),
                'cores_disponiveis' => json_encode(['Preto', 'Marrom']),
                'material' => 'Couro Bovino Legítimo',
                'instrucoes_lavagem' => 'Limpar com pano úmido. Usar graxa para conservar o couro.',
                'preco_unitario' => 159.90,
                'fornecedor' => 'Calçados Executivo',
                'ativo' => true
            ],
            [
                'nome' => 'Sapato Social Feminino',
                'descricao' => 'Sapato social feminino em couro legítimo, salto baixo.',
                'categoria' => 'sapato',
                'tamanhos_disponiveis' => json_encode(['34', '35', '36', '37', '38', '39', '40']),
                'cores_disponiveis' => json_encode(['Preto', 'Marrom']),
                'material' => 'Couro Bovino Legítimo',
                'instrucoes_lavagem' => 'Limpar com pano úmido. Usar graxa para conservar o couro.',
                'preco_unitario' => 149.90,
                'fornecedor' => 'Calçados Executivo',
                'ativo' => true
            ],
            [
                'nome' => 'Avental de Cozinha',
                'descricao' => 'Avental de cozinha em tecido oxford, com bolso frontal.',
                'categoria' => 'avental',
                'tamanhos_disponiveis' => json_encode(['Único']),
                'cores_disponiveis' => json_encode(['Branco', 'Bege']),
                'material' => 'Oxford 100% Algodão',
                'instrucoes_lavagem' => 'Lavagem até 60°C. Pode usar alvejante. Passar a ferro em temperatura alta.',
                'preco_unitario' => 28.90,
                'fornecedor' => 'Têxtil Profissional',
                'ativo' => true
            ],
            [
                'nome' => 'Gravata Social',
                'descricao' => 'Gravata social em seda, padrão liso.',
                'categoria' => 'gravata',
                'tamanhos_disponiveis' => json_encode(['Único']),
                'cores_disponiveis' => json_encode(['Azul Marinho', 'Bordô', 'Cinza', 'Preta']),
                'material' => '100% Seda',
                'instrucoes_lavagem' => 'Lavagem a seco obrigatória. Não torcer.',
                'preco_unitario' => 45.90,
                'fornecedor' => 'Acessórios Elegante',
                'ativo' => true
            ],
            [
                'nome' => 'Colete Social Masculino',
                'descricao' => 'Colete social masculino em tecido tropical, 4 botões.',
                'categoria' => 'colete',
                'tamanhos_disponiveis' => json_encode(['P', 'M', 'G', 'GG', 'XGG']),
                'cores_disponiveis' => json_encode(['Preto', 'Azul Marinho', 'Cinza']),
                'material' => 'Tropical 67% Poliéster 33% Viscose',
                'instrucoes_lavagem' => 'Lavagem a seco recomendada. Passar a ferro em temperatura baixa.',
                'preco_unitario' => 69.90,
                'fornecedor' => 'Alfaiataria Premium',
                'ativo' => true
            ],
            [
                'nome' => 'Camiseta Básica',
                'descricao' => 'Camiseta básica em malha, gola redonda, manga curta.',
                'categoria' => 'outros',
                'tamanhos_disponiveis' => json_encode(['P', 'M', 'G', 'GG', 'XGG']),
                'cores_disponiveis' => json_encode(['Branco', 'Preto', 'Cinza', 'Azul Marinho']),
                'material' => '100% Algodão',
                'instrucoes_lavagem' => 'Lavagem até 40°C. Não usar alvejante. Passar a ferro em temperatura média.',
                'preco_unitario' => 19.90,
                'fornecedor' => 'Malhas Conforto',
                'ativo' => true
            ]
        ];
        
        foreach ($uniformes as $uniformeData) {
            Uniforme::create($uniformeData);
        }
        
        $this->command->info('Uniformes criados com sucesso!');
    }
}
