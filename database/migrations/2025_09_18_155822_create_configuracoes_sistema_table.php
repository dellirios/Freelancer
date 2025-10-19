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
        Schema::create('configuracoes_sistema', function (Blueprint $table) {
            $table->id();
            $table->string('nome_sistema')->default('Sistema de Gestão');
            $table->string('versao')->default('1.0.0');
            $table->string('ambiente')->default('desenvolvimento');
            $table->string('logo_path')->nullable();
            $table->string('favicon_path')->nullable();
            $table->string('cor_primaria')->default('#3B82F6');
            $table->string('cor_secundaria')->default('#64748B');
            $table->string('email_contato')->nullable();
            $table->string('telefone_contato')->nullable();
            $table->text('endereco')->nullable();
            $table->json('configuracoes_json')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuracoes_sistema');
    }
};
