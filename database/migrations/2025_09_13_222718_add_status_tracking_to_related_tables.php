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
        // Verificar se a coluna status já existe na tabela funcionario_uniformes_epis
        if (!Schema::hasColumn('funcionario_uniformes_epis', 'status')) {
            Schema::table('funcionario_uniformes_epis', function (Blueprint $table) {
                $table->enum('status', ['entregue', 'devolvido', 'suspenso', 'perdido', 'danificado'])
                      ->default('entregue')
                      ->after('data_devolucao')
                      ->comment('Status do item: entregue, devolvido, suspenso, perdido, danificado');
            });
        }

        // Verificar se a coluna status já existe na tabela funcionario_treinamentos
        if (!Schema::hasColumn('funcionario_treinamentos', 'status')) {
            Schema::table('funcionario_treinamentos', function (Blueprint $table) {
                $table->enum('status', ['pendente', 'em_andamento', 'concluido', 'suspenso', 'cancelado'])
                      ->default('pendente')
                      ->after('data_conclusao')
                      ->comment('Status do treinamento: pendente, em_andamento, concluido, suspenso, cancelado');
            });
        }

        // Verificar se a coluna status já existe na tabela ocorrencias
        if (!Schema::hasColumn('ocorrencias', 'status')) {
            Schema::table('ocorrencias', function (Blueprint $table) {
                $table->enum('status', ['aberta', 'em_andamento', 'resolvida', 'suspensa', 'fechada'])
                      ->default('aberta')
                      ->after('medidas_tomadas')
                      ->comment('Status da ocorrência: aberta, em_andamento, resolvida, suspensa, fechada');
            });
        }

        // Adicionar índices para melhor performance nas consultas
        try {
            Schema::table('funcionario_uniformes_epis', function (Blueprint $table) {
                $table->index(['funcionario_id', 'status'], 'idx_funcionario_status');
            });
        } catch (\Exception $e) {
            // Índice já existe, continuar
        }

        try {
            Schema::table('funcionario_treinamentos', function (Blueprint $table) {
                $table->index(['funcionario_id', 'status'], 'idx_funcionario_treinamento_status');
            });
        } catch (\Exception $e) {
            // Índice já existe, continuar
        }

        try {
            Schema::table('ocorrencias', function (Blueprint $table) {
                $table->index(['funcionario_id', 'status'], 'idx_funcionario_ocorrencia_status');
            });
        } catch (\Exception $e) {
            // Índice já existe, continuar
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remover índices
        try {
            Schema::table('funcionario_uniformes_epis', function (Blueprint $table) {
                $table->dropIndex('idx_funcionario_status');
            });
        } catch (\Exception $e) {
            // Índice não existe, continuar
        }

        try {
            Schema::table('funcionario_treinamentos', function (Blueprint $table) {
                $table->dropIndex('idx_funcionario_treinamento_status');
            });
        } catch (\Exception $e) {
            // Índice não existe, continuar
        }

        try {
            Schema::table('ocorrencias', function (Blueprint $table) {
                $table->dropIndex('idx_funcionario_ocorrencia_status');
            });
        } catch (\Exception $e) {
            // Índice não existe, continuar
        }

        // Remover colunas de status (apenas se foram adicionadas por esta migration)
        Schema::table('funcionario_uniformes_epis', function (Blueprint $table) {
            if (Schema::hasColumn('funcionario_uniformes_epis', 'status')) {
                $table->dropColumn('status');
            }
        });

        Schema::table('funcionario_treinamentos', function (Blueprint $table) {
            if (Schema::hasColumn('funcionario_treinamentos', 'status')) {
                $table->dropColumn('status');
            }
        });

        Schema::table('ocorrencias', function (Blueprint $table) {
            if (Schema::hasColumn('ocorrencias', 'status')) {
                $table->dropColumn('status');
            }
        });
    }


};
