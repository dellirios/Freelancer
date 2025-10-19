<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Executa as migrações para criar a tabela pivô coquetel_item.
     * Define os ingredientes de cada coquetel, incluindo a quantidade.
     */
    public function up(): void
    {
        Schema::create('coquetel_item', function (Blueprint $table) {
            $table->foreignId('coquetel_id')->constrained('coqueteis')->onDelete('cascade');
            $table->foreignId('item_id')->constrained('itens')->onDelete('cascade');
            $table->decimal('quantidade', 8, 2);
            $table->primary(['coquetel_id', 'item_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coquetel_item');
    }
};
