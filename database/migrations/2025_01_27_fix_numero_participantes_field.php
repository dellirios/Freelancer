<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Executa a migração para corrigir o nome do campo numero_convidados para numero_participantes
     * Esta migração corrige a inconsistência entre o model e o banco de dados
     */
    public function up(): void
    {
        Schema::table('eventos', function (Blueprint $table) {
            // Renomear numero_convidados de volta para numero_participantes
            $table->renameColumn('numero_convidados', 'numero_participantes');
        });
    }

    /**
     * Reverte a migração
     */
    public function down(): void
    {
        Schema::table('eventos', function (Blueprint $table) {
            // Reverter nome da coluna
            $table->renameColumn('numero_participantes', 'numero_convidados');
        });
    }
};