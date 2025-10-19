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
        Schema::table('eventos', function (Blueprint $table) {
            $table->decimal('orcamento_estimado', 10, 2)->nullable()->after('observacoes')->comment('Orçamento estimado para o evento');
            $table->decimal('custo_total_real', 10, 2)->nullable()->after('orcamento_estimado')->comment('Custo total real calculado automaticamente');
            $table->integer('duracao_horas')->nullable()->after('data_evento')->comment('Duração do evento em horas');
            $table->integer('numero_participantes')->nullable()->after('duracao_horas')->comment('Número estimado de participantes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('eventos', function (Blueprint $table) {
            $table->dropColumn(['orcamento_estimado', 'custo_total_real', 'duracao_horas', 'numero_participantes']);
        });
    }
};
