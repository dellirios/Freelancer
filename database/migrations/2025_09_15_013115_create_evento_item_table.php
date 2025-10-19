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
        Schema::create('evento_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->onDelete('cascade');
            $table->foreignId('item_id')->constrained('itens')->onDelete('cascade');
            $table->decimal('quantidade_item', 10, 3)->comment('Quantidade do item necessária para o evento');
            $table->decimal('custo_unitario', 10, 2)->comment('Custo unitário do item no momento do evento');
            $table->decimal('custo_total', 10, 2)->comment('Custo total calculado (quantidade * custo_unitario)');
            $table->timestamps();
            
            // Índices para performance
            $table->index(['evento_id', 'item_id']);
            $table->unique(['evento_id', 'item_id'], 'evento_item_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evento_item');
    }
};
