<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Executa as migrations para adicionar campos faltantes na tabela eventos
     * Adiciona orcamento_total e renomeia numero_participantes para numero_convidados
     */
    public function up(): void
    {
        Schema::table('eventos', function (Blueprint $table) {
            // Adicionar coluna orcamento_total
            $table->decimal('orcamento_total', 10, 2)->nullable()->after('custo_total_real')
                ->comment('Orçamento total aprovado para o evento');
            
            // Renomear numero_participantes para numero_convidados
            $table->renameColumn('numero_participantes', 'numero_convidados');
        });
    }

    /**
     * Reverte as migrations
     */
    public function down(): void
    {
        Schema::table('eventos', function (Blueprint $table) {
            // Remover coluna orcamento_total
            $table->dropColumn('orcamento_total');
            
            // Reverter nome da coluna
            $table->renameColumn('numero_convidados', 'numero_participantes');
        });
    }
};
