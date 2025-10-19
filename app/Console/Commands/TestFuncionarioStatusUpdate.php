<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Funcionario;
use App\Services\FuncionarioLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Comando para testar o sistema de logs e atualizações automáticas
 * de funcionários quando o status muda
 * 
 * @author Sistema de Gestão
 * @version 1.0
 */
class TestFuncionarioStatusUpdate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'funcionario:test-status-update {funcionario_id?} {--status=ferias} {--simulate} {--yes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Testa o sistema de logs e atualizações automáticas quando o status do funcionário muda';

    /**
     * Service de logs do funcionário
     */
    private FuncionarioLogService $logService;

    /**
     * Construtor do comando
     */
    public function __construct(FuncionarioLogService $logService)
    {
        parent::__construct();
        $this->logService = $logService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== TESTE DO SISTEMA DE LOGS E ATUALIZAÇÕES AUTOMÁTICAS ===');
        $this->newLine();

        // Obter funcionário para teste
        $funcionarioId = $this->argument('funcionario_id');
        $novoStatus = $this->option('status');
        $simulate = $this->option('simulate');

        if (!$funcionarioId) {
             // Buscar Ana Paula Rodrigues ou primeiro funcionário ativo
             $funcionario = Funcionario::where('nome_completo', 'like', '%Ana Paula Rodrigues%')
                 ->orWhere('status', 'ativo')
                 ->first();
                
            if (!$funcionario) {
                $this->error('Nenhum funcionário encontrado para teste.');
                return 1;
            }
        } else {
            $funcionario = Funcionario::find($funcionarioId);
            if (!$funcionario) {
                $this->error("Funcionário com ID {$funcionarioId} não encontrado.");
                return 1;
            }
        }

        $this->info("Funcionário selecionado: {$funcionario->nome_completo} (ID: {$funcionario->id})");
        $this->info("Status atual: {$funcionario->status}");
        $this->info("Novo status: {$novoStatus}");
        $this->newLine();

        // Verificar itens relacionados antes da mudança
        $this->mostrarStatusAtual($funcionario);

        if ($simulate) {
            $this->warn('MODO SIMULAÇÃO - Nenhuma alteração será feita no banco de dados.');
            $this->newLine();
            return 0;
        }

        // Confirmar execução
        if (!$this->option('yes') && !$this->confirm('Deseja prosseguir com a mudança de status?')) {
            $this->info('Operação cancelada.');
            return 0;
        }

        try {
            DB::beginTransaction();

            $statusAnterior = $funcionario->status;
            
            // Log manual da tentativa
            $this->logService->logTentativaAtualizacao(
                $funcionario,
                'status_funcionario',
                'mudanca_status_teste',
                [
                    'status_anterior' => $statusAnterior,
                    'status_novo' => $novoStatus,
                    'executado_via' => 'comando_artisan'
                ]
            );

            // Atualizar status (isso deve disparar o Observer)
            $funcionario->update(['status' => $novoStatus]);

            DB::commit();

            $this->info('✅ Status atualizado com sucesso!');
            $this->newLine();

            // Aguardar um momento para os logs serem processados
            sleep(1);

            // Verificar itens relacionados após a mudança
            $funcionario->refresh();
            $this->mostrarStatusAtual($funcionario);

            // Mostrar logs recentes
            $this->mostrarLogsRecentes($funcionario);

        } catch (\Exception $e) {
            DB::rollback();
            $this->error('❌ Erro ao atualizar status: ' . $e->getMessage());
            Log::error('Erro no teste de status do funcionário', [
                'funcionario_id' => $funcionario->id,
                'erro' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }

        $this->info('=== TESTE CONCLUÍDO ===');
        return 0;
    }

    /**
     * Mostra o status atual dos itens relacionados
     */
    private function mostrarStatusAtual(Funcionario $funcionario): void
    {
        $this->info('📊 STATUS DOS ITENS RELACIONADOS:');
        $this->newLine();

        // Uniformes e EPIs
        $uniformesEpis = $funcionario->uniformesEpis()->get();
        $this->info("🔹 Uniformes/EPIs: {$uniformesEpis->count()} itens");
        foreach ($uniformesEpis->groupBy('status') as $status => $items) {
            $this->line("   - {$status}: {$items->count()} itens");
        }

        // Treinamentos
        $treinamentos = DB::table('funcionario_treinamentos')
            ->where('funcionario_id', $funcionario->id)
            ->get();
        $this->info("🔹 Treinamentos: {$treinamentos->count()} registros");
        foreach ($treinamentos->groupBy('status') as $status => $items) {
            $this->line("   - {$status}: {$items->count()} registros");
        }

        // Ocorrências
        $ocorrencias = $funcionario->ocorrencias()->get();
        $this->info("🔹 Ocorrências: {$ocorrencias->count()} registros");
        foreach ($ocorrencias->groupBy('status') as $status => $items) {
            $this->line("   - {$status}: {$items->count()} registros");
        }

        $this->newLine();
    }

    /**
     * Mostra os logs recentes do funcionário
     */
    private function mostrarLogsRecentes(Funcionario $funcionario): void
    {
        $this->info('📝 LOGS RECENTES (últimos 10):');
        $this->newLine();

        try {
            // Buscar logs recentes do Laravel
            $logPath = storage_path('logs/laravel.log');
            if (file_exists($logPath)) {
                $logs = file($logPath);
                $logsRecentes = array_slice($logs, -20); // Últimas 20 linhas
                
                foreach ($logsRecentes as $log) {
                    if (strpos($log, 'funcionario_' . $funcionario->id) !== false ||
                        strpos($log, 'FuncionarioLogService') !== false) {
                        $this->line(trim($log));
                    }
                }
            } else {
                $this->warn('Arquivo de log não encontrado.');
            }
        } catch (\Exception $e) {
            $this->warn('Erro ao ler logs: ' . $e->getMessage());
        }

        $this->newLine();
    }
}
