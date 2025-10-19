<?php

namespace Database\Seeders;

use App\Models\Treinamento;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Seeder para criar treinamentos básicos do sistema
 * 
 * Cria treinamentos essenciais de segurança e capacitação
 * profissional para diferentes áreas da empresa.
 */
class TreinamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Como a tabela treinamentos é para registros específicos de funcionários,
        // vamos criar alguns registros de exemplo para funcionários existentes
        
        // Primeiro, vamos verificar se existem funcionários
        $funcionarios = \App\Models\Funcionario::limit(3)->get();
        
        if ($funcionarios->isEmpty()) {
            $this->command->warn('Nenhum funcionário encontrado. Execute primeiro o seeder de funcionários.');
            return;
        }
        
        $treinamentos = [];
        
        foreach ($funcionarios as $funcionario) {
            $treinamentos[] = [
                'funcionario_id' => $funcionario->id,
                'nome_treinamento' => 'Segurança no Trabalho - NR 5',
                'descricao' => 'Treinamento básico sobre normas de segurança no trabalho, prevenção de acidentes e uso correto de EPIs.',
                'tipo' => 'interno',
                'instituicao' => 'Empresa ABC',
                'instrutor' => 'João Silva - Técnico em Segurança do Trabalho',
                'data_inicio' => now()->subDays(30),
                'data_conclusao' => now()->subDays(29),
                'carga_horaria' => 8,
                'status' => 'concluido',
                'nota_final' => 8.5,
                'certificado_emitido' => true,
                'numero_certificado' => 'NR5-' . str_pad($funcionario->id, 4, '0', STR_PAD_LEFT),
                'validade_certificado' => now()->addYear(),
                'obrigatorio' => true
            ];
             
             // Adicionar mais treinamentos para os funcionários
             $treinamentos[] = [
                 'funcionario_id' => $funcionario->id,
                 'nome_treinamento' => 'Primeiros Socorros',
                 'descricao' => 'Capacitação em técnicas básicas de primeiros socorros, RCP e atendimento de emergência.',
                 'tipo' => 'externo',
                 'instituicao' => 'Cruz Vermelha',
                 'instrutor' => 'Maria Santos - Enfermeira',
                 'data_inicio' => now()->subDays(60),
                 'data_conclusao' => now()->subDays(58),
                 'carga_horaria' => 16,
                 'status' => 'concluido',
                 'nota_final' => 9.0,
                 'certificado_emitido' => true,
                 'numero_certificado' => 'PS-' . str_pad($funcionario->id, 4, '0', STR_PAD_LEFT),
                 'validade_certificado' => now()->addYears(2),
                 'obrigatorio' => true
             ];
         }
         
         // Adicionar um treinamento em andamento para o primeiro funcionário
         if ($funcionarios->count() > 0) {
             $treinamentos[] = [
                 'funcionario_id' => $funcionarios->first()->id,
                 'nome_treinamento' => 'Integração de Novos Funcionários',
                 'descricao' => 'Programa de integração para novos colaboradores.',
                 'tipo' => 'interno',
                 'instituicao' => 'Empresa ABC',
                 'instrutor' => 'Recursos Humanos',
                 'data_inicio' => now()->subDays(5),
                 'data_conclusao' => null,
                 'carga_horaria' => 4,
                 'status' => 'em_andamento',
                 'nota_final' => null,
                 'certificado_emitido' => false,
                 'numero_certificado' => null,
                 'validade_certificado' => null,
                 'obrigatorio' => true
             ];
         }
        
        foreach ($treinamentos as $treinamentoData) {
            Treinamento::create($treinamentoData);
        }
        
        $this->command->info('Treinamentos criados com sucesso!');
    }
}