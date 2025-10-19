<?php

namespace Database\Seeders;

use App\Models\Funcionario;
use App\Models\Cargo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder para criar funcionários básicos do sistema
 * 
 * Cria funcionários de exemplo para diferentes cargos
 * da empresa, incluindo informações pessoais e profissionais.
 */
class FuncionarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Verificar se existem cargos
        $cargos = Cargo::all();
        
        if ($cargos->isEmpty()) {
            $this->command->warn('Nenhum cargo encontrado. Execute primeiro o seeder de cargos.');
            return;
        }
        
        $funcionarios = [
            [
                'nome_completo' => 'João Silva Santos',
                'email' => 'joao.silva@empresa.com',
                'password' => Hash::make('123456'),
                'cpf' => '123.456.789-01',
                'rg' => '12.345.678-9',
                'rg_orgao_emissor' => 'SSP-SP',
                'data_nascimento' => '1985-03-15',
                'telefone_principal' => '(11) 99999-1234',
                'endereco_rua' => 'Rua das Flores',
                'endereco_numero' => '123',
                'endereco_bairro' => 'Centro',
                'endereco_cidade' => 'São Paulo',
                'endereco_estado' => 'SP',
                'endereco_cep' => '01234-567',
                'cargo_id' => $cargos->first()->id,
                'data_admissao' => '2020-01-15',
                'vinculo_empregaticio' => 'clt',
                'forma_pagamento' => 'mensal',
                'valor_base' => 5500.00,
                'status' => 'ativo',
                'pode_acessar_sistema' => true
            ],
            [                'nome_completo' => 'Maria Oliveira Costa',                'email' => 'maria.oliveira@empresa.com',                'password' => Hash::make('123456'),                'cpf' => '98765432109',                'rg' => '987654321',                'rg_orgao_emissor' => 'SSP-SP',                'data_nascimento' => '1990-07-22',                'telefone_principal' => '(11) 88888-5678',                'endereco_rua' => 'Av. Paulista',                'endereco_numero' => '456',                'endereco_bairro' => 'Bela Vista',                'endereco_cidade' => 'São Paulo',                'endereco_estado' => 'SP',                'endereco_cep' => '01310-100',                'cargo_id' => $cargos->count() > 1 ? $cargos->skip(1)->first()->id : $cargos->first()->id,                'data_admissao' => '2021-03-10',                'vinculo_empregaticio' => 'clt',                'forma_pagamento' => 'mensal',                'valor_base' => 4800.00,                'status' => 'ativo',                'pode_acessar_sistema' => true            ],
            [                'nome_completo' => 'Carlos Eduardo Ferreira',                'email' => 'carlos.ferreira@empresa.com',                'password' => Hash::make('123456'),                'cpf' => '11122233344',                'rg' => '111222333',                'rg_orgao_emissor' => 'SSP-SP',                'data_nascimento' => '1988-12-05',                'telefone_principal' => '(11) 77777-9012',                'endereco_rua' => 'Rua Augusta',                'endereco_numero' => '789',                'endereco_bairro' => 'Consolação',                'endereco_cidade' => 'São Paulo',                'endereco_estado' => 'SP',                'endereco_cep' => '01305-000',                'cargo_id' => $cargos->count() > 2 ? $cargos->skip(2)->first()->id : $cargos->first()->id,                'data_admissao' => '2019-08-20',                'vinculo_empregaticio' => 'clt',                'forma_pagamento' => 'mensal',                'valor_base' => 6200.00,                'status' => 'ativo',                'pode_acessar_sistema' => true            ],
            [                'nome_completo' => 'Ana Paula Rodrigues',                'email' => 'ana.rodrigues@empresa.com',                'password' => Hash::make('123456'),                'cpf' => '55566677788',                'rg' => '555666777',                'rg_orgao_emissor' => 'SSP-SP',                'data_nascimento' => '1992-04-18',                'telefone_principal' => '(11) 66666-3456',                'endereco_rua' => 'Rua Oscar Freire',                'endereco_numero' => '321',                'endereco_bairro' => 'Jardins',                'endereco_cidade' => 'São Paulo',                'endereco_estado' => 'SP',                'endereco_cep' => '01426-001',                'cargo_id' => $cargos->count() > 3 ? $cargos->skip(3)->first()->id : $cargos->first()->id,                'data_admissao' => '2022-01-05',                'vinculo_empregaticio' => 'clt',                'forma_pagamento' => 'mensal',                'valor_base' => 4200.00,                'status' => 'ativo',                'pode_acessar_sistema' => true            ],
            [                'nome_completo' => 'Roberto Lima Souza',                'email' => 'roberto.lima@empresa.com',                'password' => Hash::make('123456'),                'cpf' => '99988877766',                'rg' => '999888777',                'rg_orgao_emissor' => 'SSP-SP',                'data_nascimento' => '1983-09-30',                'telefone_principal' => '(11) 55555-7890',                'endereco_rua' => 'Rua Consolação',                'endereco_numero' => '654',                'endereco_bairro' => 'Consolação',                'endereco_cidade' => 'São Paulo',                'endereco_estado' => 'SP',                'endereco_cep' => '01302-000',                'cargo_id' => $cargos->count() > 4 ? $cargos->skip(4)->first()->id : $cargos->first()->id,                'data_admissao' => '2018-11-12',                'vinculo_empregaticio' => 'clt',                'forma_pagamento' => 'mensal',                'valor_base' => 7500.00,                'status' => 'ativo',                'pode_acessar_sistema' => true            ],
            [                'nome_completo' => 'Fernanda Santos Almeida',                'email' => 'fernanda.santos@empresa.com',                'password' => Hash::make('123456'),                'cpf' => '33344455566',                'rg' => '333444555',                'rg_orgao_emissor' => 'SSP-SP',                'data_nascimento' => '1995-06-12',                'telefone_principal' => '(11) 44444-2468',                'endereco_rua' => 'Rua Haddock Lobo',                'endereco_numero' => '987',                'endereco_bairro' => 'Cerqueira César',                'endereco_cidade' => 'São Paulo',                'endereco_estado' => 'SP',                'endereco_cep' => '01414-001',                'cargo_id' => $cargos->random()->id,                'data_admissao' => '2023-02-20',                'vinculo_empregaticio' => 'clt',                'forma_pagamento' => 'mensal',                'valor_base' => 3800.00,                'status' => 'ativo',                'pode_acessar_sistema' => true            ]
        ];
        
        foreach ($funcionarios as $funcionarioData) {
            Funcionario::create($funcionarioData);
        }
        
        $this->command->info('Funcionários criados com sucesso!');
    }
}