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
     * Executa as migrations para criar a tabela de EPIs.
     * Cadastra equipamentos de proteção individual disponíveis.
     */
    public function up(): void
    {
        Schema::create('epis', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100)->comment('Nome do EPI (ex: Luvas Antiderrapantes, Óculos de Proteção)');
            $table->text('descricao')->nullable()->comment('Descrição detalhada do EPI');
            $table->enum('categoria', ['luvas', 'oculos', 'mascara', 'protetor_auricular', 'avental_protecao', 'calcado_seguranca', 'outros'])
                  ->comment('Categoria do EPI');
            $table->string('certificacao', 50)->nullable()->comment('Certificação do EPI (CA, ISO, etc.)');
            $table->json('tamanhos_disponiveis')->nullable()->comment('Array com tamanhos disponíveis quando aplicável');
            $table->text('instrucoes_uso')->nullable()->comment('Instruções de uso e cuidados');
            $table->integer('validade_dias')->nullable()->comment('Validade em dias após entrega');
            $table->decimal('preco_unitario', 8, 2)->nullable()->comment('Preço unitário do EPI');
            $table->string('fornecedor', 100)->nullable()->comment('Fornecedor do EPI');
            $table->integer('estoque_minimo')->default(0)->comment('Estoque mínimo recomendado');
            $table->boolean('obrigatorio_por_lei')->default(false)->comment('Se é obrigatório por legislação');
            $table->text('riscos_protegidos')->nullable()->comment('Riscos que o EPI protege');
            $table->boolean('ativo')->default(true)->comment('Se o EPI está ativo no sistema');
            $table->timestamps();
            
            // Índices para otimização
            $table->index('nome');
            $table->index('categoria');
            $table->index('obrigatorio_por_lei');
            $table->index('ativo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('epis');
    }
};
