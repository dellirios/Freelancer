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
        Schema::table('treinamentos', function (Blueprint $table) {
            $table->boolean('ativo')->default(true)->comment('Status do treinamento no sistema');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('treinamentos', function (Blueprint $table) {
            $table->dropColumn('ativo');
        });
    }
};
