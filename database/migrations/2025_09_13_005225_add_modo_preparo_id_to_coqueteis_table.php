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
        Schema::table('coqueteis', function (Blueprint $table) {
            $table->foreignId('modo_preparo_id')->nullable()->constrained('modos_preparo')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('coqueteis', function (Blueprint $table) {
            $table->dropForeign(['modo_preparo_id']);
            $table->dropColumn('modo_preparo_id');
        });
    }
};
