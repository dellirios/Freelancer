<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Services\EstoqueNotificationService;

/**
 * Job para verificação automática de estoque mínimo
 * 
 * Este job é responsável por verificar periodicamente todos os itens
 * do estoque e enviar notificações quando necessário.
 */
class VerificarEstoqueMinimoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Número máximo de tentativas
     * 
     * @var int
     */
    public $tries = 3;

    /**
     * Timeout em segundos
     * 
     * @var int
     */
    public $timeout = 300;

    /**
     * Indica se o job deve falhar silenciosamente
     * 
     * @var bool
     */
    public $failOnTimeout = false;

    /**
     * Cria uma nova instância do job
     */
    public function __construct()
    {
        // Configurar fila específica para jobs de estoque
        $this->onQueue('estoque');
    }

    /**
     * Executa o job
     * 
     * @param EstoqueNotificationService $notificationService
     * @return void
     */
    public function handle(EstoqueNotificationService $notificationService)
    {
        Log::info('VerificarEstoqueMinimoJob - Iniciando verificação automática de estoque');
        
        $inicioExecucao = microtime(true);
        
        try {
            // Executar verificação de todos os estoques
            $estatisticas = $notificationService->verificarTodosEstoques();
            
            $tempoExecucao = round((microtime(true) - $inicioExecucao) * 1000, 2);
            
            Log::info('VerificarEstoqueMinimoJob - Verificação concluída com sucesso', [
                'tempo_execucao_ms' => $tempoExecucao,
                'estatisticas' => $estatisticas
            ]);
            
            // Se houve muitos erros, registrar como warning
            if ($estatisticas['erros'] > 0) {
                Log::warning('VerificarEstoqueMinimoJob - Erros encontrados durante verificação', [
                    'total_erros' => $estatisticas['erros'],
                    'total_verificados' => $estatisticas['total_verificados']
                ]);
            }
            
            // Registrar métricas para monitoramento
            $this->registrarMetricas($estatisticas, $tempoExecucao);
            
        } catch (\Exception $e) {
            $tempoExecucao = round((microtime(true) - $inicioExecucao) * 1000, 2);
            
            Log::error('VerificarEstoqueMinimoJob - Erro durante execução', [
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'tempo_execucao_ms' => $tempoExecucao,
                'stack_trace' => $e->getTraceAsString()
            ]);
            
            // Re-lançar a exceção para que o job seja marcado como falhado
            throw $e;
        }
    }

    /**
     * Trata falhas do job
     * 
     * @param \Throwable $exception
     * @return void
     */
    public function failed(\Throwable $exception)
    {
        Log::critical('VerificarEstoqueMinimoJob - Job falhou após todas as tentativas', [
            'error_message' => $exception->getMessage(),
            'attempts' => $this->attempts(),
            'max_tries' => $this->tries
        ]);
        
        // Aqui poderia ser implementada uma notificação para administradores
        // sobre a falha do sistema de verificação de estoque
    }

    /**
     * Registra métricas para monitoramento
     * 
     * @param array $estatisticas
     * @param float $tempoExecucao
     * @return void
     */
    private function registrarMetricas(array $estatisticas, float $tempoExecucao)
    {
        // Registrar no log estruturado para possível integração com sistemas de monitoramento
        Log::channel('single')->info('METRICS_ESTOQUE_JOB', [
            'job' => 'VerificarEstoqueMinimoJob',
            'timestamp' => now()->toISOString(),
            'execution_time_ms' => $tempoExecucao,
            'items_checked' => $estatisticas['total_verificados'],
            'notifications_sent' => $estatisticas['notificacoes_enviadas'],
            'alerts_minimo' => $estatisticas['alertas_minimo'],
            'alerts_critico' => $estatisticas['alertas_critico'],
            'alerts_zerado' => $estatisticas['alertas_zerado'],
            'errors_count' => $estatisticas['erros'],
            'success_rate' => $estatisticas['total_verificados'] > 0 
                ? round((($estatisticas['total_verificados'] - $estatisticas['erros']) / $estatisticas['total_verificados']) * 100, 2)
                : 100
        ]);
    }

    /**
     * Determina o delay antes/**
     * Define os intervalos de retry em caso de falha
     * 
     * @return array
     */
    public function backoff()
    {
        // Delay exponencial: 1min, 5min, 15min
        return [60, 300, 900];
    }
    /**
     * Determina se o job deve ser tentado novamente
     * 
     * @param \Throwable $exception
     * @return bool
     */
    public function shouldRetry(\Throwable $exception)
    {
        // Não tentar novamente para erros de configuração
        if ($exception instanceof \InvalidArgumentException) {
            return false;
        }
        
        // Tentar novamente para outros tipos de erro
        return true;
    }
}