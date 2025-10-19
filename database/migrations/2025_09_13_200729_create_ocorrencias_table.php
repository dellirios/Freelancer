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
     * Executa as migrations para criar a tabela de ocorrências.
     * Registra faltas, atrasos, advertências e elogios dos funcionários.
     */
    public function up(): void
    {
        Schema::create('ocorrencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('funcionario_id')->constrained('funcionarios')->onDelete('cascade')
                  ->comment('Funcionário relacionado à ocorrência');
            $table->enum('tipo', ['falta', 'atraso', 'advertencia', 'elogio', 'suspensao', 'outros'])
                  ->comment('Tipo da ocorrência');
            $table->date('data_ocorrencia')->comment('Data em que a ocorrência aconteceu');
            $table->time('horario_previsto')->nullable()->comment('Horário previsto (para atrasos)');
            $table->time('horario_real')->nullable()->comment('Horário real de chegada (para atrasos)');
            $table->integer('minutos_atraso')->nullable()->comment('Minutos de atraso');
            $table->string('titulo', 200)->comment('Título resumido da ocorrência');
            $table->text('descricao')->comment('Descrição detalhada da ocorrência');
            $table->enum('gravidade', ['leve', 'moderada', 'grave', 'muito_grave'])
                  ->nullable()->comment('Gravidade da ocorrência (para advertências)');
            $table->text('medidas_tomadas')->nullable()->comment('Medidas disciplinares ou corretivas tomadas');
            $table->foreignId('registrado_por')->constrained('funcionarios')->onDelete('restrict')
                  ->comment('Funcionário que registrou a ocorrência');
            $table->boolean('funcionario_ciente')->default(false)->comment('Se o funcionário está ciente da ocorrência');
            $table->datetime('data_ciencia')->nullable()->comment('Data em que o funcionário tomou ciência');
            $table->text('justificativa_funcionario')->nullable()->comment('Justificativa apresentada pelo funcionário');
            $table->enum('status', ['aberta', 'em_analise', 'resolvida', 'arquivada'])
                  ->default('aberta')->comment('Status da ocorrência');
            $table->date('data_resolucao')->nullable()->comment('Data de resolução da ocorrência');
            $table->text('observacoes')->nullable()->comment('Observações adicionais');
            $table->json('anexos')->nullable()->comment('Caminhos de arquivos anexados');
            $table->boolean('impacta_avaliacao')->default(true)->comment('Se impacta na avaliação de desempenho');
            $table->timestamps();
            
            // Índices para otimização
            $table->index('funcionario_id');
            $table->index('tipo');
            $table->index('data_ocorrencia');
            $table->index('gravidade');
            $table->index('status');
            $table->index('registrado_por');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ocorrencias');
    }
};
