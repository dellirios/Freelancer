<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Executa as migrações para criar a tabela pivô item_caracteristica.
     * Liga os itens aos seus atributos/características.
     */
    public function up(): void
    {
        Schema::create('item_caracteristica', function (Blueprint $table) {
            $table->foreignId('item_id')->constrained('itens')->onDelete('cascade');
            $table->foreignId('caracteristica_valor_id')->constrained('caracteristica_valores')->onDelete('cascade');
            $table->primary(['item_id', 'caracteristica_valor_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_caracteristica');
    }
};
