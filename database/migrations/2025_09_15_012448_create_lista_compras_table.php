<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lista_compras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->onDelete('cascade')->comment('ID do evento que gerou a necessidade de compra');
            $table->foreignId('item_id')->constrained('itens')->onDelete('cascade')->comment('ID do item que precisa ser comprado');
            $table->decimal('quantidade_necessaria', 10, 3)->comment('Quantidade total necessária');
            $table->decimal('quantidade_estoque', 10, 3)->default(0)->comment('Quantidade disponível em estoque');
            $table->decimal('quantidade_comprar', 10, 3)->comment('Quantidade que precisa ser comprada');
            $table->decimal('custo_unitario', 8, 2)->comment('Custo unitário do item');
            $table->decimal('custo_total_compra', 10, 2)->comment('Custo total da compra (quantidade_comprar * custo_unitario)');
            $table->enum('status', ['pendente', 'comprado', 'cancelado'])->default('pendente')->comment('Status da compra');
            $table->text('observacoes')->nullable()->comment('Observações sobre a compra');
            $table->timestamps();
            
            // Índices para otimização
            $table->index(['evento_id', 'status']);
            $table->index(['item_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lista_compras');
    }
};
