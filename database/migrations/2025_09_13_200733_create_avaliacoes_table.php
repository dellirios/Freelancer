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
     * Executa as migrations para criar a tabela de avaliações.
     * Registra avaliações periódicas de desempenho dos funcionários.
     */
    public function up(): void
    {
        Schema::create('avaliacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('funcionario_id')->constrained('funcionarios')->onDelete('cascade')
                  ->comment('Funcionário sendo avaliado');
            $table->foreignId('avaliador_id')->constrained('funcionarios')->onDelete('restrict')
                  ->comment('Funcionário que realizou a avaliação');
            $table->enum('tipo_avaliacao', ['experiencia', 'periodica', 'promocao', 'desligamento', 'especial'])
                  ->comment('Tipo da avaliação');
            $table->date('periodo_inicio')->comment('Início do período avaliado');
            $table->date('periodo_fim')->comment('Fim do período avaliado');
            $table->date('data_avaliacao')->comment('Data em que a avaliação foi realizada');
            
            // Critérios de avaliação (escala 1-5)
            $table->decimal('pontualidade', 2, 1)->nullable()->comment('Nota para pontualidade (1-5)');
            $table->decimal('qualidade_trabalho', 2, 1)->nullable()->comment('Nota para qualidade do trabalho (1-5)');
            $table->decimal('relacionamento_equipe', 2, 1)->nullable()->comment('Nota para relacionamento com equipe (1-5)');
            $table->decimal('atendimento_cliente', 2, 1)->nullable()->comment('Nota para atendimento ao cliente (1-5)');
            $table->decimal('iniciativa', 2, 1)->nullable()->comment('Nota para iniciativa e proatividade (1-5)');
            $table->decimal('organizacao', 2, 1)->nullable()->comment('Nota para organização (1-5)');
            $table->decimal('conhecimento_tecnico', 2, 1)->nullable()->comment('Nota para conhecimento técnico (1-5)');
            $table->decimal('lideranca', 2, 1)->nullable()->comment('Nota para liderança (1-5)');
            $table->decimal('adaptabilidade', 2, 1)->nullable()->comment('Nota para adaptabilidade (1-5)');
            $table->decimal('cumprimento_normas', 2, 1)->nullable()->comment('Nota para cumprimento de normas (1-5)');
            
            $table->decimal('nota_geral', 3, 1)->comment('Nota geral da avaliação (1-5)');
            $table->text('pontos_fortes')->nullable()->comment('Pontos fortes identificados');
            $table->text('pontos_melhoria')->nullable()->comment('Pontos que precisam de melhoria');
            $table->text('metas_proxima_avaliacao')->nullable()->comment('Metas para a próxima avaliação');
            $table->text('plano_desenvolvimento')->nullable()->comment('Plano de desenvolvimento profissional');
            $table->text('comentarios_avaliador')->nullable()->comment('Comentários do avaliador');
            $table->text('comentarios_funcionario')->nullable()->comment('Comentários do funcionário');
            
            $table->enum('resultado', ['excelente', 'bom', 'satisfatorio', 'insatisfatorio', 'inadequado'])
                  ->comment('Resultado final da avaliação');
            $table->boolean('recomenda_promocao')->default(false)->comment('Se recomenda promoção');
            $table->boolean('recomenda_treinamento')->default(false)->comment('Se recomenda treinamento adicional');
            $table->decimal('aumento_sugerido', 5, 2)->nullable()->comment('Percentual de aumento sugerido');
            
            $table->boolean('funcionario_assinou')->default(false)->comment('Se o funcionário assinou a avaliação');
            $table->datetime('data_assinatura_funcionario')->nullable()->comment('Data da assinatura do funcionário');
            $table->enum('status', ['rascunho', 'finalizada', 'assinada', 'arquivada'])
                  ->default('rascunho')->comment('Status da avaliação');
            
            $table->timestamps();
            
            // Índices para otimização
            $table->index('funcionario_id');
            $table->index('avaliador_id');
            $table->index('tipo_avaliacao');
            $table->index('data_avaliacao');
            $table->index('resultado');
            $table->index('status');
            $table->index('periodo_inicio');
            $table->index('periodo_fim');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avaliacoes');
    }
};
