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
        Schema::table('movimentacao_estoques', function (Blueprint $table) {
            $table->string('motivo')->nullable()->comment('Motivo da movimentação (ex: producao, venda, perda)');
            $table->string('fornecedor')->nullable()->comment('Fornecedor da entrada (apenas para entradas)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movimentacao_estoques', function (Blueprint $table) {
            $table->dropColumn(['motivo', 'fornecedor']);
        });
    }
};
