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
     * Executa as migrations para criar a tabela de treinamentos.
     * Registra participação em treinamentos e certificações obtidas.
     */
    public function up(): void
    {
        Schema::create('treinamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('funcionario_id')->constrained('funcionarios')->onDelete('cascade')
                  ->comment('Funcionário que realizou o treinamento');
            $table->string('nome_treinamento', 200)->comment('Nome do treinamento ou certificação');
            $table->text('descricao')->nullable()->comment('Descrição do conteúdo do treinamento');
            $table->enum('tipo', ['interno', 'externo', 'online', 'presencial', 'certificacao'])
                  ->comment('Tipo do treinamento');
            $table->string('instituicao', 150)->nullable()->comment('Instituição que ministrou o treinamento');
            $table->string('instrutor', 100)->nullable()->comment('Nome do instrutor');
            $table->date('data_inicio')->comment('Data de início do treinamento');
            $table->date('data_conclusao')->nullable()->comment('Data de conclusão do treinamento');
            $table->integer('carga_horaria')->nullable()->comment('Carga horária em horas');
            $table->enum('status', ['em_andamento', 'concluido', 'cancelado', 'reprovado'])
                  ->default('em_andamento')->comment('Status do treinamento');
            $table->decimal('nota_final', 4, 2)->nullable()->comment('Nota final obtida (0-10)');
            $table->boolean('certificado_emitido')->default(false)->comment('Se foi emitido certificado');
            $table->string('numero_certificado', 100)->nullable()->comment('Número do certificado');
            $table->date('validade_certificado')->nullable()->comment('Data de validade do certificado');
            $table->string('arquivo_certificado')->nullable()->comment('Caminho do arquivo do certificado');
            $table->decimal('custo', 10, 2)->nullable()->comment('Custo do treinamento');
            $table->text('observacoes')->nullable()->comment('Observações adicionais');
            $table->boolean('obrigatorio')->default(false)->comment('Se é treinamento obrigatório para o cargo');
            $table->timestamps();
            
            // Índices para otimização
            $table->index('funcionario_id');
            $table->index('tipo');
            $table->index('status');
            $table->index('data_inicio');
            $table->index('data_conclusao');
            $table->index('validade_certificado');
            $table->index('obrigatorio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('treinamentos');
    }
};
