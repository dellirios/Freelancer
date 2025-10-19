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
        Schema::create('evento_funcionario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->onDelete('cascade');
            $table->foreignId('funcionario_id')->constrained('funcionarios')->onDelete('cascade');
            $table->string('funcao_no_evento')->nullable()->comment('Função específica do funcionário no evento');
            $table->time('horario_entrada')->nullable()->comment('Horário de entrada do funcionário');
            $table->decimal('valor_pago', 10, 2)->nullable()->comment('Valor pago ao funcionário pelo evento');
            $table->timestamps();
            
            // Índices para performance
            $table->index(['evento_id', 'funcionario_id']);
            $table->unique(['evento_id', 'funcionario_id'], 'evento_funcionario_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evento_funcionario');
    }
};
