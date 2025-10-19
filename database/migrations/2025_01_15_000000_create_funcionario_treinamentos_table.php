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
        Schema::create('funcionario_treinamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('funcionario_id')->constrained('funcionarios')->onDelete('cascade')
                  ->comment('Funcionário que participou do treinamento');
            $table->foreignId('treinamento_id')->constrained('treinamentos')->onDelete('cascade')
                  ->comment('Treinamento realizado');
            $table->date('data_realizacao')->comment('Data de realização do treinamento');
            $table->date('data_vencimento')->nullable()->comment('Data de vencimento do certificado');
            $table->enum('status', ['inscrito', 'em_andamento', 'concluido', 'cancelado', 'reprovado'])
                  ->default('inscrito')->comment('Status da participação');
            $table->decimal('nota', 4, 2)->nullable()->comment('Nota obtida pelo funcionário (0-10)');
            $table->text('observacoes')->nullable()->comment('Observações sobre a participação');
            $table->string('certificado_path')->nullable()->comment('Caminho do arquivo do certificado');
            $table->timestamps();
            
            // Índices para otimização
            $table->index('funcionario_id');
            $table->index('treinamento_id');
            $table->index('status');
            $table->index('data_realizacao');
            $table->unique(['funcionario_id', 'treinamento_id'], 'funcionario_treinamento_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('funcionario_treinamentos');
    }
};