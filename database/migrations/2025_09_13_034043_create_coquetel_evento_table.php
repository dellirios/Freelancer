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
     * Executa as migrations para criar a tabela pivô coquetel_evento
     * Conecta coquetéis aos eventos e rastreia o volume de produção planejado
     */
    public function up(): void
    {
        Schema::create('coquetel_evento', function (Blueprint $table) {
            $table->foreignId('evento_id')->constrained('eventos')->onDelete('cascade');
            $table->foreignId('coquetel_id')->constrained('coqueteis')->onDelete('cascade');
            $table->decimal('quantidade_coquetel', 8, 2);
            $table->primary(['evento_id', 'coquetel_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coquetel_evento');
    }
};
