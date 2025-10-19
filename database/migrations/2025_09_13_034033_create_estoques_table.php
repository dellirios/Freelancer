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
     * Executa as migrations para criar a tabela estoques
     * Gerencia o inventário de cada item com controle de estoque mínimo
     */
    public function up(): void
    {
        Schema::create('estoques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->unique()->constrained('itens')->onDelete('cascade');
            $table->decimal('quantidade', 8, 2)->default(0.00);
            $table->decimal('estoque_minimo', 8, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estoques');
    }
};
