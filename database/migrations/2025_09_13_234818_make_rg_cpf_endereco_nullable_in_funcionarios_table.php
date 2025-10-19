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
        Schema::table('funcionarios', function (Blueprint $table) {
            // Tornar campos de endereço nullable
            $table->string('endereco_rua', 200)->nullable()->change();
            $table->string('endereco_numero', 20)->nullable()->change();
            $table->string('endereco_bairro', 100)->nullable()->change();
            $table->string('endereco_cidade', 100)->nullable()->change();
            $table->string('endereco_estado', 2)->nullable()->change();
            $table->string('endereco_cep', 10)->nullable()->change();
            
            // Tornar campos de documentos nullable
            $table->string('cpf', 14)->nullable()->change();
            $table->string('rg', 20)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('funcionarios', function (Blueprint $table) {
            // Reverter campos de endereço para obrigatórios
            $table->string('endereco_rua', 200)->nullable(false)->change();
            $table->string('endereco_numero', 20)->nullable(false)->change();
            $table->string('endereco_bairro', 100)->nullable(false)->change();
            $table->string('endereco_cidade', 100)->nullable(false)->change();
            $table->string('endereco_estado', 2)->nullable(false)->change();
            $table->string('endereco_cep', 10)->nullable(false)->change();
            
            // Reverter campos de documentos para obrigatórios
            $table->string('cpf', 14)->nullable(false)->change();
            $table->string('rg', 20)->nullable(false)->change();
        });
    }
};
