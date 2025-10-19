<?php

namespace App\Observers;

use App\Models\Funcionario;
use App\Services\FuncionarioLogService;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * Observer para o modelo Funcionario
 * 
 * Responsável por automatizar atualizações de itens relacionados
 * quando o status do funcionário muda, especialmente para status
 * inativos como férias, licença, etc.
 * 
 * @author Sistema de Gestão
 * @version 1.0
 */
class FuncionarioObserver
{
    /**
     * Service de logs do funcionário
     */
    private FuncionarioLogService $logService;

    /**
     * Status que são considerados inativos
     */
    private const STATUS_INATIVOS = ['inativo', 'ferias', 'licenca', 'desligado'];

    /**
     * Construtor do Observer
     */
    public function __construct(FuncionarioLogService $logService)
    {
        $this->logService = $logService;
    }

    /**
     * Executado quando um funcionário é atualizado
     * 
     * @param Funcionario $funcionario
     * @return void
     */
    public function updated(Funcionario $funcionario): void
    {
        // Debug: Log que o Observer foi chamado
        \Log::info('FuncionarioObserver::updated chamado', [
            'funcionario_id' => $funcionario->id,
            'dirty_attributes' => $funcionario->getDirty(),
            'original_status' => $funcionario->getOriginal('status'),
            'new_status' => $funcionario->status
        ]);
        
        // Verifica se houve mudança no status
        if ($funcionario->isDirty('status')) {
            $statusAnterior = $funcionario->getOriginal('status');
            $statusNovo = $funcionario->status;

            // Log da mudança de status
            $this->logService->logMudancaStatus(
                $funcionario,
                $statusAnterior,
                $statusNovo,
                'Mudança automática detectada pelo Observer'
            );

            // Processa mudanças baseadas no novo status
            $this->processarMudancaStatus($funcionario, $statusAnterior, $statusNovo);
        }
    }

    /**
     * Processa as mudanças necessárias baseadas no novo status
     * 
     * @param Funcionario $funcionario
     * @param string $statusAnterior
     * @param string $statusNovo
     * @return void
     */
    private function processarMudancaStatus(
        Funcionario $funcionario,
        string $statusAnterior,
        string $statusNovo
    ): void {
        try {
            DB::beginTransaction();

            // Se mudou para status inativo
            if (in_array($statusNovo, self::STATUS_INATIVOS)) {
                $this->processarStatusInativo($funcionario, $statusNovo);
            }

            // Se retornou de status inativo para ativo
            if (in_array($statusAnterior, self::STATUS_INATIVOS) && $statusNovo === 'ativo') {
                $this->processarRetornoAtivo($funcionario, $statusAnterior);
            }

            DB::commit();

        } catch (\Exception $e) {
            DB::rollback();
            
            $this->logService->logErroAtualizacao(
                $funcionario,
                'geral',
                'processamento_mudanca_status',
                $e->getMessage(),
                [
                    'status_anterior' => $statusAnterior,
                    'status_novo' => $statusNovo,
                    'trace' => $e->getTraceAsString()
                ]
            );
        }
    }

    /**
     * Processa quando funcionário fica inativo
     * 
     * @param Funcionario $funcionario
     * @param string $statusNovo
     * @return void
     */
    private function processarStatusInativo(Funcionario $funcionario, string $statusNovo): void
    {
        // Log específico para férias
        if ($statusNovo === 'ferias') {
            $this->logService->logInicioFerias($funcionario, [
                'data_inicio_ferias' => Carbon::now()->toDateString(),
                'motivo' => 'Mudança automática de status'
            ]);
        }

        // Temporariamente comentado para debug
        $this->atualizarUniformesEpis($funcionario, 'suspender');
            $this->atualizarTreinamentos($funcionario, 'suspender');
            $this->atualizarOcorrencias($funcionario, 'suspender');
    }

    /**
     * Processa quando funcionário retorna ao status ativo
     * 
     * @param Funcionario $funcionario
     * @param string $statusAnterior
     * @return void
     */
    private function processarRetornoAtivo(Funcionario $funcionario, string $statusAnterior): void
    {
        // Log específico para retorno de férias
        if ($statusAnterior === 'ferias') {
            $this->logService->logRetornoFerias($funcionario);
        }

        // Temporariamente comentado para debug
        $this->atualizarUniformesEpis($funcionario, 'reativar');
            $this->atualizarTreinamentos($funcionario, 'reativar');
            $this->atualizarOcorrencias($funcionario, 'reativar');
    }

    /**
     * Atualiza status dos uniformes e EPIs
     * 
     * @param Funcionario $funcionario
     * @param string $acao
     * @return void
     */
    private function atualizarUniformesEpis(Funcionario $funcionario, string $acao): void
    {
        try {
            $this->logService->logTentativaAtualizacao(
                $funcionario,
                'uniformes_epis',
                $acao
            );

            $query = $funcionario->uniformesEpis();

            if ($acao === 'suspender_uso') {
                // Marcar itens em uso como suspensos
                $itensAfetados = $query->where('status', 'entregue')
                    ->whereNull('data_devolucao')
                    ->update([
                        'status' => 'suspenso',
                        'observacoes_entrega' => DB::raw("CONCAT(COALESCE(observacoes_entrega, ''), ' - Suspenso automaticamente em ', NOW(), ' devido a mudança de status do funcionário')"),
                        'updated_at' => now()
                    ]);
            } else {
                // Reativar itens suspensos
                $itensAfetados = $query->where('status', 'suspenso')
                    ->update([
                        'status' => 'entregue',
                        'observacoes_entrega' => DB::raw("CONCAT(COALESCE(observacoes_entrega, ''), ' - Reativado automaticamente em ', NOW(), ' devido a retorno do funcionário')"),
                        'updated_at' => now()
                    ]);
            }

            $this->logService->logSucessoAtualizacao(
                $funcionario,
                'uniformes_epis',
                $acao,
                $itensAfetados
            );

        } catch (\Exception $e) {
            $this->logService->logErroAtualizacao(
                $funcionario,
                'uniformes_epis',
                $acao,
                $e->getMessage()
            );
            throw $e;
        }
    }

    /**
     * Atualiza status dos treinamentos
     * 
     * @param Funcionario $funcionario
     * @param string $acao
     * @return void
     */
    private function atualizarTreinamentos(Funcionario $funcionario, string $acao): void
    {
        try {
            $this->logService->logTentativaAtualizacao(
                $funcionario,
                'treinamentos',
                $acao
            );

            if ($acao === 'suspender') {
                // Suspender treinamentos em andamento
                $itensAfetados = DB::table('funcionario_treinamentos')
                    ->where('funcionario_id', $funcionario->id)
                    ->where('status', 'em_andamento')
                    ->update([
                        'status' => 'suspenso',
                        'observacoes' => DB::raw("CONCAT(COALESCE(observacoes, ''), ' - Suspenso automaticamente em ', NOW(), ' devido a mudança de status do funcionário')"),
                        'updated_at' => now()
                    ]);
            } else {
                // Reativar treinamentos suspensos
                $itensAfetados = DB::table('funcionario_treinamentos')
                    ->where('funcionario_id', $funcionario->id)
                    ->where('status', 'suspenso')
                    ->update([
                        'status' => 'em_andamento',
                        'observacoes' => DB::raw("CONCAT(COALESCE(observacoes, ''), ' - Reativado automaticamente em ', NOW(), ' devido a retorno do funcionário')"),
                        'updated_at' => now()
                    ]);
            }

            $this->logService->logSucessoAtualizacao(
                $funcionario,
                'treinamentos',
                $acao,
                $itensAfetados
            );

        } catch (\Exception $e) {
            $this->logService->logErroAtualizacao(
                $funcionario,
                'treinamentos',
                $acao,
                $e->getMessage()
            );
            throw $e;
        }
    }

    /**
     * Atualiza status das ocorrências
     * 
     * @param Funcionario $funcionario
     * @param string $acao
     * @return void
     */
    private function atualizarOcorrencias(Funcionario $funcionario, string $acao): void
    {
        try {
            $this->logService->logTentativaAtualizacao(
                $funcionario,
                'ocorrencias',
                $acao
            );

            $query = $funcionario->ocorrencias();

            if ($acao === 'suspender') {
                // Suspender ocorrências abertas
                $itensAfetados = $query->where('status', 'aberta')
                    ->update([
                        'status' => 'suspensa',
                        'medidas_tomadas' => DB::raw("CONCAT(COALESCE(medidas_tomadas, ''), ' - Suspensa automaticamente em ', NOW(), ' devido a mudança de status do funcionário')"),
                        'updated_at' => now()
                    ]);
            } else {
                // Reativar ocorrências suspensas
                $itensAfetados = $query->where('status', 'suspensa')
                    ->update([
                        'status' => 'aberta',
                        'medidas_tomadas' => DB::raw("CONCAT(COALESCE(medidas_tomadas, ''), ' - Reativada automaticamente em ', NOW(), ' devido a retorno do funcionário')"),
                        'updated_at' => now()
                    ]);
            }

            $this->logService->logSucessoAtualizacao(
                $funcionario,
                'ocorrencias',
                $acao,
                $itensAfetados
            );

        } catch (\Exception $e) {
            $this->logService->logErroAtualizacao(
                $funcionario,
                'ocorrencias',
                $acao,
                $e->getMessage()
            );
            throw $e;
        }
    }
}