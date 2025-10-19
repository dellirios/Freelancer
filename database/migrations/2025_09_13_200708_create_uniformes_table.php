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
     * Executa as migrations para criar a tabela de uniformes.
     * Cadastra peças de uniforme disponíveis no sistema.
     */
    public function up(): void
    {
        Schema::create('uniformes', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100)->comment('Nome da peça do uniforme (ex: Camisa Social, Calça Preta)');
            $table->text('descricao')->nullable()->comment('Descrição detalhada da peça');
            $table->enum('categoria', ['camisa', 'calca', 'sapato', 'avental', 'gravata', 'colete', 'outros'])
                  ->comment('Categoria da peça do uniforme');
            $table->json('tamanhos_disponiveis')->comment('Array com tamanhos disponíveis (P, M, G, GG, etc.)');
            $table->json('cores_disponiveis')->comment('Array com cores disponíveis');
            $table->string('material', 100)->nullable()->comment('Material da peça (algodão, poliéster, etc.)');
            $table->text('instrucoes_lavagem')->nullable()->comment('Instruções de cuidado e lavagem');
            $table->decimal('preco_unitario', 8, 2)->nullable()->comment('Preço unitário da peça');
            $table->string('fornecedor', 100)->nullable()->comment('Fornecedor da peça');
            $table->integer('estoque_minimo')->default(0)->comment('Estoque mínimo recomendado');
            $table->boolean('ativo')->default(true)->comment('Se a peça está ativa no sistema');
            $table->timestamps();
            
            // Índices para otimização
            $table->index('nome');
            $table->index('categoria');
            $table->index('ativo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('uniformes');
    }
};
