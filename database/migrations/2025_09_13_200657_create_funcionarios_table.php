<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    /**
     * Executa as migrations para criar a tabela de funcionários.
     * Armazena dados pessoais, profissionais e bancários dos colaboradores.
     */
    public function up(): void
    {
        Schema::create('funcionarios', function (Blueprint $table) {
            $table->id();
            
            // Relacionamento com cargo
            $table->foreignId('cargo_id')->constrained('cargos')->onDelete('restrict')->comment('Cargo do funcionário');
            
            // Dados pessoais básicos
            $table->string('nome_completo', 200)->comment('Nome completo do funcionário');
            $table->string('email')->unique()->comment('E-mail profissional para acesso ao sistema');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->comment('Senha criptografada para acesso');
            $table->string('foto_perfil')->nullable()->comment('Caminho da foto do perfil');
            
            // Contatos
            $table->string('telefone_principal', 20)->comment('Número de telefone principal');
            $table->json('telefones_adicionais')->nullable()->comment('Array com telefones adicionais');
            
            // Endereço completo
            $table->string('endereco_rua', 200)->comment('Rua do endereço');
            $table->string('endereco_numero', 20)->comment('Número do endereço');
            $table->string('endereco_complemento', 100)->nullable()->comment('Complemento do endereço');
            $table->string('endereco_bairro', 100)->comment('Bairro');
            $table->string('endereco_cidade', 100)->comment('Cidade');
            $table->string('endereco_estado', 2)->comment('Estado (UF)');
            $table->string('endereco_cep', 10)->comment('CEP');
            
            // Documentos
            $table->string('cpf', 14)->unique()->comment('CPF do funcionário');
            $table->string('rg', 20)->comment('RG do funcionário');
            $table->string('rg_orgao_emissor', 20)->nullable()->comment('Órgão emissor do RG');
            
            // Dados bancários
            $table->string('banco_nome', 100)->nullable()->comment('Nome do banco');
            $table->string('banco_agencia', 10)->nullable()->comment('Agência bancária');
            $table->string('banco_conta', 20)->nullable()->comment('Número da conta');
            $table->enum('banco_tipo_conta', ['corrente', 'poupanca'])->nullable()->comment('Tipo da conta bancária');
            $table->string('pix_chave')->nullable()->comment('Chave PIX para pagamentos');
            
            // Dados profissionais
            $table->date('data_admissao')->comment('Data de admissão na empresa');
            $table->date('data_nascimento')->comment('Data de nascimento');
            $table->enum('status', ['ativo', 'inativo', 'treinamento', 'ferias', 'licenca', 'desligado'])
                  ->default('ativo')->comment('Status atual do funcionário');
            $table->enum('vinculo_empregaticio', ['clt', 'pj', 'autonomo', 'temporario', 'estagiario'])
                  ->comment('Tipo de vínculo empregatício');
            
            // Informações de pagamento
            $table->enum('forma_pagamento', ['diaria', 'mensal', 'comissionado', 'misto'])
                  ->comment('Forma de pagamento do funcionário');
            $table->decimal('valor_base', 10, 2)->comment('Valor base (diária, salário ou % comissão)');
            $table->json('adicionais_pagamento')->nullable()->comment('Adicionais como noturno, periculosidade, etc.');
            
            // Controle de acesso
            $table->json('permissoes_sistema')->nullable()->comment('Permissões específicas no sistema');
            $table->boolean('pode_acessar_sistema')->default(false)->comment('Se pode acessar o sistema');
            
            // Campos de auditoria
            $table->timestamp('ultimo_acesso')->nullable()->comment('Último acesso ao sistema');
            $table->rememberToken();
            $table->timestamps();
            
            // Índices para otimização
            $table->index('cargo_id');
            $table->index('status');
            $table->index('vinculo_empregaticio');
            $table->index('forma_pagamento');
            $table->index('data_admissao');
            $table->index('cpf');
            $table->index('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('funcionarios');
    }
};
