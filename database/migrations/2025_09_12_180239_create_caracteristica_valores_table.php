<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Executa as migrações para criar a tabela caracteristica_valores.
     * Armazena os valores possíveis para cada característica.
     */
    public function up(): void
    {
        Schema::create('caracteristica_valores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caracteristica_id')->constrained('caracteristicas')->onDelete('cascade');
            $table->string('valor'); // Ex: 'Batido', 'Esfera', 'Laranja Desidratada'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('caracteristica_valores');
    }
};
