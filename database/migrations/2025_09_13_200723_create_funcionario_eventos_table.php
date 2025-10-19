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
     * Executa as migrations para criar a tabela de relacionamento funcionário-eventos.
     * Registra a participação de funcionários em eventos específicos.
     */
    public function up(): void
    {
        Schema::create('funcionario_eventos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('funcionario_id')->constrained('funcionarios')->onDelete('cascade')
                  ->comment('Funcionário participante do evento');
            $table->foreignId('evento_id')->constrained('eventos')->onDelete('cascade')
                  ->comment('Evento em que o funcionário participou');
            $table->enum('funcao_no_evento', ['barman', 'garcom', 'chef_bar', 'maitre', 'auxiliar', 'coordenador', 'outros'])
                  ->comment('Função exercida pelo funcionário no evento');
            $table->datetime('horario_entrada')->nullable()->comment('Horário de entrada no evento');
            $table->datetime('horario_saida')->nullable()->comment('Horário de saída do evento');
            $table->decimal('horas_trabalhadas', 5, 2)->nullable()->comment('Total de horas trabalhadas');
            $table->decimal('valor_pago', 10, 2)->nullable()->comment('Valor pago pela participação');
            $table->enum('forma_pagamento_evento', ['dinheiro', 'pix', 'transferencia', 'desconto_folha'])
                  ->nullable()->comment('Forma de pagamento do evento');
            $table->enum('status_participacao', ['confirmado', 'presente', 'ausente', 'cancelado'])
                  ->default('confirmado')->comment('Status da participação no evento');
            $table->text('observacoes')->nullable()->comment('Observações sobre a participação');
            $table->decimal('avaliacao_desempenho', 3, 1)->nullable()->comment('Avaliação do desempenho (1-5)');
            $table->text('feedback')->nullable()->comment('Feedback sobre o desempenho');
            $table->boolean('recomendado_novamente')->default(true)->comment('Se é recomendado para futuros eventos');
            $table->timestamps();
            
            // Índices para otimização
            $table->index('funcionario_id');
            $table->index('evento_id');
            $table->index('funcao_no_evento');
            $table->index('status_participacao');
            $table->index('horario_entrada');
            
            // Índice composto para evitar duplicatas
            $table->unique(['funcionario_id', 'evento_id'], 'funcionario_evento_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('funcionario_eventos');
    }
};
