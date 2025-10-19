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
     * Executa as migrations para criar a tabela de controle de uniformes e EPIs.
     * Registra entrega, uso e devolução de uniformes e EPIs aos funcionários.
     */
    public function up(): void
    {
        Schema::create('funcionario_uniformes_epis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('funcionario_id')->constrained('funcionarios')->onDelete('cascade')
                  ->comment('Funcionário que recebeu o item');
            $table->enum('tipo_item', ['uniforme', 'epi'])->comment('Tipo do item entregue');
            $table->foreignId('uniforme_id')->nullable()->constrained('uniformes')->onDelete('restrict')
                  ->comment('Uniforme entregue (quando aplicável)');
            $table->foreignId('epi_id')->nullable()->constrained('epis')->onDelete('restrict')
                  ->comment('EPI entregue (quando aplicável)');
            
            // Detalhes do item entregue
            $table->string('tamanho', 10)->nullable()->comment('Tamanho do item entregue');
            $table->string('cor', 50)->nullable()->comment('Cor do item entregue');
            $table->integer('quantidade')->default(1)->comment('Quantidade de itens entregues');
            $table->string('numero_serie', 100)->nullable()->comment('Número de série ou identificação única');
            
            // Controle de entrega
            $table->date('data_entrega')->comment('Data da entrega do item');
            $table->foreignId('entregue_por')->constrained('funcionarios')->onDelete('restrict')
                  ->comment('Funcionário que fez a entrega');
            $table->text('observacoes_entrega')->nullable()->comment('Observações na entrega');
            $table->enum('condicao_entrega', ['novo', 'usado_bom', 'usado_regular', 'danificado'])
                  ->default('novo')->comment('Condição do item na entrega');
            
            // Controle de devolução
            $table->date('data_devolucao')->nullable()->comment('Data da devolução do item');
            $table->foreignId('recebido_por')->nullable()->constrained('funcionarios')->onDelete('restrict')
                  ->comment('Funcionário que recebeu a devolução');
            $table->text('observacoes_devolucao')->nullable()->comment('Observações na devolução');
            $table->enum('condicao_devolucao', ['bom', 'regular', 'danificado', 'perdido'])
                  ->nullable()->comment('Condição do item na devolução');
            $table->decimal('valor_desconto', 8, 2)->nullable()->comment('Valor descontado por dano/perda');
            
            // Status e controle
            $table->enum('status', ['entregue', 'em_uso', 'devolvido', 'perdido', 'danificado'])
                  ->default('entregue')->comment('Status atual do item');
            $table->date('data_vencimento')->nullable()->comment('Data de vencimento (para EPIs)');
            $table->boolean('precisa_substituicao')->default(false)->comment('Se precisa de substituição');
            $table->text('motivo_substituicao')->nullable()->comment('Motivo da necessidade de substituição');
            
            // Campos de auditoria
            $table->json('historico_status')->nullable()->comment('Histórico de mudanças de status');
            $table->timestamps();
            
            // Índices para otimização
            $table->index('funcionario_id');
            $table->index('tipo_item');
            $table->index('uniforme_id');
            $table->index('epi_id');
            $table->index('status');
            $table->index('data_entrega');
            $table->index('data_devolucao');
            $table->index('data_vencimento');
            $table->index('entregue_por');
            $table->index('recebido_por');
            
            // Nota: Constraint para garantir que apenas um tipo seja preenchido será implementada no model
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('funcionario_uniformes_epis');
    }
};
