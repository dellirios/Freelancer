<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Dropar tabelas antigas se existirem
        Schema::dropIfExists('item_caracteristica');
        Schema::dropIfExists('caracteristica_valores');
        Schema::dropIfExists('caracteristicas');
        
        // Criar tabela modos_preparo
        if (!Schema::hasTable('modos_preparo')) {
            Schema::create('modos_preparo', function (Blueprint $table) {
                $table->id();
                $table->string('nome');
                $table->text('descricao')->nullable();
                $table->boolean('ativo')->default(true);
                $table->timestamps();
            });
        }
        
        // Criar tabela modo_preparo_opcoes
        if (!Schema::hasTable('modo_preparo_opcoes')) {
            Schema::create('modo_preparo_opcoes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('modo_preparo_id')->constrained('modos_preparo')->onDelete('cascade');
                $table->string('opcao');
                $table->text('descricao')->nullable();
                $table->boolean('ativo')->default(true);
                $table->timestamps();
            });
        }
        
        // Criar tabela item_modo_preparo_opcoes
        if (!Schema::hasTable('item_modo_preparo_opcoes')) {
            Schema::create('item_modo_preparo_opcoes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('item_id')->constrained('itens')->onDelete('cascade');
                $table->foreignId('modo_preparo_opcao_id')->constrained('modo_preparo_opcoes')->onDelete('cascade');
                $table->timestamps();
                
                $table->unique(['item_id', 'modo_preparo_opcao_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_modo_preparo_opcoes');
        Schema::dropIfExists('modo_preparo_opcoes');
        Schema::dropIfExists('modos_preparo');
    }
};
