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
     * Executa as migrations para criar a tabela movimentacoes_estoque
     * Registra cada entrada e saída de itens do estoque
     */
    public function up(): void
    {
        Schema::create('movimentacoes_estoque', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('itens')->onDelete('cascade');
            $table->enum('tipo', ['entrada', 'saida']);
            $table->decimal('quantidade', 8, 2);
            $table->foreignId('referencia_evento_id')->nullable()->constrained('eventos')->onDelete('set null');
            $table->timestamp('data_movimentacao')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimentacoes_estoque');
    }
};
