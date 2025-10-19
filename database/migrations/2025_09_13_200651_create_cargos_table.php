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
     * Executa as migrations para criar a tabela de cargos.
     * Define categorias de trabalho com uniformes e EPIs associados.
     */
    public function up(): void
    {
        Schema::create('cargos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100)->comment('Nome do cargo (ex: Barman, Chef de Bar, Garçom)');
            $table->text('descricao')->nullable()->comment('Descrição detalhada das responsabilidades');
            $table->text('uniforme_padrao')->nullable()->comment('Descrição do uniforme exigido');
            $table->integer('quantidade_uniformes')->default(1)->comment('Quantidade de uniformes por funcionário');
            $table->text('epis_necessarios')->nullable()->comment('Lista de EPIs obrigatórios para o cargo');
            $table->decimal('salario_base', 10, 2)->nullable()->comment('Salário base sugerido para o cargo');
            $table->enum('nivel_acesso', ['basico', 'intermediario', 'avancado', 'gerencial'])->default('basico')->comment('Nível de acesso ao sistema');
            $table->boolean('ativo')->default(true)->comment('Status do cargo no sistema');
            $table->timestamps();
            
            // Índices para otimização
            $table->index('nome');
            $table->index('ativo');
            $table->index('nivel_acesso');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cargos');
    }
};
