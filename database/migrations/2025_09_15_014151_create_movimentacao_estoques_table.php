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
        Schema::create('movimentacao_estoques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('itens')->onDelete('cascade');
            $table->enum('tipo', ['entrada', 'saida']);
            $table->decimal('quantidade', 10, 3);
            $table->datetime('data_movimentacao');
            $table->foreignId('referencia_evento_id')->nullable()->constrained('eventos')->onDelete('set null');
            $table->text('observacoes')->nullable();
            $table->timestamps();
            
            // Índices para otimização
            $table->index(['item_id', 'tipo']);
            $table->index('data_movimentacao');
            $table->index('referencia_evento_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimentacao_estoques');
    }
};
