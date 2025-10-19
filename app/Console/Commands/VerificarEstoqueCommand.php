<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Console\Command\Command as SymfonyCommand;
use App\Jobs\VerificarEstoqueMinimoJob;
use App\Services\EstoqueNotificationService;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

/**
 * Comando para verificação de estoque mínimo
 * 
 * Este comando permite executar a verificação de estoque manualmente
 * ou via agendamento no cron.
 */
class VerificarEstoqueCommand extends Command
{
    /**
     * Nome e assinatura do comando
     * 
     * @var string
     */
    protected $signature = 'estoque:verificar 
                            {--sync : Executar sincronamente ao invés de usar fila}
                            {--force : Forçar execução mesmo se já foi executada recentemente}';

    /**
     * Descrição do comando
     * 
     * @var string
     */
    protected $description = 'Verifica itens com estoque mínimo e envia notificações';

    /**
     * Executa o comando
     * 
     * @param EstoqueNotificationService $notificationService
     * @return int
     */
    public function handle(EstoqueNotificationService $notificationService)
    {
        $inicioExecucao = microtime(true);
        
        $this->info('🔍 Iniciando verificação de estoque mínimo...');

        try {
            // Verificar se deve executar (evitar execuções muito frequentes)
            if (!$this->option('force') && $this->executadoRecentemente()) {
                $this->warn('⚠️  Verificação já foi executada recentemente. Use --force para forçar execução.');
                return SymfonyCommand::SUCCESS;
            }

            if ($this->option('sync')) {
                // Execução síncrona
                $estatisticas = $this->executarSincronamente($notificationService);
            } else {
                // Execução via fila
                $this->executarViaFila();
                $this->info('📋 Job de verificação adicionado à fila com sucesso!');
                return SymfonyCommand::SUCCESS;
            }

            $tempoExecucao = round((microtime(true) - $inicioExecucao) * 1000, 2);
            
            $this->exibirResultados($estatisticas, $tempoExecucao);

            // Registrar execução
            $this->registrarExecucao();

            return SymfonyCommand::SUCCESS;
            
        } catch (\Exception $e) {
            $tempoExecucao = round((microtime(true) - $inicioExecucao) * 1000, 2);
            
            Log::error('VerificarEstoqueCommand - Erro durante execução', [
                'error_message' => $e->getMessage(),
                'tempo_execucao_ms' => $tempoExecucao,
                'opcoes' => $this->options()
            ]);
            
            $this->error('❌ Erro durante verificação: ' . $e->getMessage());
            
            return SymfonyCommand::FAILURE;
        }
    }

    /**
     * Executa a verificação sincronamente
     * 
     * @param EstoqueNotificationService $notificationService
     * @return array
     */
    private function executarSincronamente(EstoqueNotificationService $notificationService): array
    {
        $this->info('⚡ Executando verificação síncrona...');
        
        return $notificationService->verificarTodosEstoques();
    }

    /**
     * Executa a verificação via fila
     * 
     * @return void
     */
    private function executarViaFila(): void
    {
        VerificarEstoqueMinimoJob::dispatch();
    }

    /**
     * Exibe os resultados da verificação
     * 
     * @param array $estatisticas
     * @param float $tempoExecucao
     * @return void
     */
    private function exibirResultados(array $estatisticas, float $tempoExecucao): void
    {
        $this->info('\n📊 Resultados da Verificação:');
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        $this->line(sprintf('⏱️  Tempo de execução: %s ms', number_format($tempoExecucao, 2)));
        $this->line(sprintf('🔍 Itens verificados: %d', $estatisticas['total_verificados']));
        $this->line(sprintf('📧 Notificações enviadas: %d', $estatisticas['notificacoes_enviadas']));
        
        if ($estatisticas['notificacoes_enviadas'] > 0) {
            $this->line('\n📋 Detalhamento dos Alertas:');
            $this->line(sprintf('  🟡 Estoque mínimo: %d', $estatisticas['alertas_minimo']));
            $this->line(sprintf('  🔴 Estoque crítico: %d', $estatisticas['alertas_critico']));
            $this->line(sprintf('  🚨 Estoque zerado: %d', $estatisticas['alertas_zerado']));
        }
        
        if ($estatisticas['erros'] > 0) {
            $this->warn(sprintf('\n⚠️  Erros encontrados: %d', $estatisticas['erros']));
            $this->line('   Verifique os logs para mais detalhes.');
        }
        
        if ($estatisticas['total_verificados'] === 0) {
            $this->info('\n✅ Todos os itens estão com estoque adequado!');
        } elseif ($estatisticas['notificacoes_enviadas'] === 0) {
            $this->info('\n✅ Nenhuma nova notificação foi necessária.');
        }
        
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
    }

    /**
     * Verifica se o comando foi executado recentemente
     * 
     * @return bool
     */
    private function executadoRecentemente(): bool
    {
        $cacheKey = 'estoque:verificar:ultima_execucao';
        $ultimaExecucao = cache($cacheKey);
        
        if (!$ultimaExecucao) {
            return false;
        }
        
        // Considerar "recentemente" como últimas 2 horas
        // Converter para Carbon se necessário
        if (is_numeric($ultimaExecucao)) {
            $ultimaExecucao = Carbon::createFromTimestamp($ultimaExecucao);
        } elseif (is_string($ultimaExecucao)) {
            $ultimaExecucao = Carbon::parse($ultimaExecucao);
        } elseif (!$ultimaExecucao instanceof Carbon) {
            return false; // Se não conseguir converter, considerar como não executado recentemente
        }
        
        return now()->diffInHours($ultimaExecucao) < 2;
    }

    /**
     * Registra a execução no cache
     * 
     * @return void
     */
    private function registrarExecucao(): void
    {
        $cacheKey = 'estoque:verificar:ultima_execucao';
        cache([$cacheKey => now()], 60 * 24); // 24 horas em minutos
    }
}