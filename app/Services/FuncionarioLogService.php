<?php

namespace App\Services;

use App\Models\Funcionario;
use App\Models\FuncionarioLog;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

/**
 * Service para gerenciamento de logs detalhados de funcionários
 * 
 * Responsável por registrar todas as mudanças de status e ações
 * relacionadas aos funcionários, incluindo atualizações automáticas
 * de uniformes, EPIs, treinamentos e ocorrências.
 * 
 * @author Sistema de Gestão
 * @version 1.0
 */
class FuncionarioLogService
{
    /**
     * Canal de log específico para funcionários
     */
    private const LOG_CHANNEL = 'funcionarios';

    /**
     * Registra mudança de status do funcionário
     * 
     * @param Funcionario $funcionario
     * @param string $statusAnterior
     * @param string $statusNovo
     * @param string|null $observacoes
     * @return void
     */
    public function logMudancaStatus(
        Funcionario $funcionario, 
        string $statusAnterior, 
        string $statusNovo, 
        ?string $observacoes = null
    ): void {
        $logData = [
            'timestamp' => Carbon::now()->toISOString(),
            'funcionario_id' => $funcionario->id,
            'funcionario_nome' => $funcionario->nome_completo,
            'acao' => 'mudanca_status',
            'status_anterior' => $statusAnterior,
            'status_novo' => $statusNovo,
            'observacoes' => $observacoes,
            'user_id' => auth()->id(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ];

        // Salva no arquivo de log do Laravel
        Log::info(
            "Status do funcionário {$funcionario->nome_completo} alterado de '{$statusAnterior}' para '{$statusNovo}'",
            $logData
        );

        // Salva na tabela funcionario_logs
        FuncionarioLog::create([
            'funcionario_id' => $funcionario->id,
            'acao' => 'mudanca_status',
            'status_anterior' => $statusAnterior,
            'status_novo' => $statusNovo,
            'detalhes' => [
                'observacoes' => $observacoes,
                'timestamp' => $logData['timestamp'],
                'funcionario_nome' => $funcionario->nome_completo
            ],
            'usuario_id' => auth()->id(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
    }

    /**
     * Registra tentativa de atualização de itens relacionados
     * 
     * @param Funcionario $funcionario
     * @param string $tipoItem (uniformes, epis, treinamentos, ocorrencias)
     * @param string $acao
     * @param array $detalhes
     * @return void
     */
    public function logTentativaAtualizacao(
        Funcionario $funcionario,
        string $tipoItem,
        string $acao,
        array $detalhes = []
    ): void {
        $logData = [
            'timestamp' => Carbon::now()->toISOString(),
            'funcionario_id' => $funcionario->id,
            'funcionario_nome' => $funcionario->nome_completo,
            'acao' => 'tentativa_atualizacao',
            'tipo_item' => $tipoItem,
            'acao_executada' => $acao,
            'detalhes' => $detalhes,
            'status_funcionario' => $funcionario->status
        ];

        Log::info(
            "Tentativa de {$acao} em {$tipoItem} para funcionário {$funcionario->nome_completo}",
            $logData
        );
    }

    /**
     * Registra sucesso na atualização de itens relacionados
     * 
     * @param Funcionario $funcionario
     * @param string $tipoItem
     * @param string $acao
     * @param int $quantidadeAfetada
     * @param array $detalhes
     * @return void
     */
    public function logSucessoAtualizacao(
        Funcionario $funcionario,
        string $tipoItem,
        string $acao,
        int $quantidadeAfetada,
        array $detalhes = []
    ): void {
        $logData = [
            'timestamp' => Carbon::now()->toISOString(),
            'funcionario_id' => $funcionario->id,
            'funcionario_nome' => $funcionario->nome_completo,
            'acao' => 'sucesso_atualizacao',
            'tipo_item' => $tipoItem,
            'acao_executada' => $acao,
            'quantidade_afetada' => $quantidadeAfetada,
            'detalhes' => $detalhes,
            'status_funcionario' => $funcionario->status
        ];

        Log::info(
            "Sucesso: {$acao} em {$quantidadeAfetada} {$tipoItem} para funcionário {$funcionario->nome_completo}",
            $logData
        );
    }

    /**
     * Registra erro durante atualização de itens relacionados
     * 
     * @param Funcionario $funcionario
     * @param string $tipoItem
     * @param string $acao
     * @param string $mensagemErro
     * @param array $detalhes
     * @return void
     */
    public function logErroAtualizacao(
        Funcionario $funcionario,
        string $tipoItem,
        string $acao,
        string $mensagemErro,
        array $detalhes = []
    ): void {
        $logData = [
            'timestamp' => Carbon::now()->toISOString(),
            'funcionario_id' => $funcionario->id,
            'funcionario_nome' => $funcionario->nome_completo,
            'acao' => 'erro_atualizacao',
            'tipo_item' => $tipoItem,
            'acao_executada' => $acao,
            'erro' => $mensagemErro,
            'detalhes' => $detalhes,
            'status_funcionario' => $funcionario->status
        ];

        Log::error(
            "Erro: {$acao} em {$tipoItem} para funcionário {$funcionario->nome_completo} - {$mensagemErro}",
            $logData
        );
    }

    /**
     * Registra início do processo de férias
     * 
     * @param Funcionario $funcionario
     * @param array $dadosFerias
     * @return void
     */
    public function logInicioFerias(Funcionario $funcionario, array $dadosFerias = []): void
    {
        $logData = [
            'timestamp' => Carbon::now()->toISOString(),
            'funcionario_id' => $funcionario->id,
            'funcionario_nome' => $funcionario->nome_completo,
            'acao' => 'inicio_ferias',
            'dados_ferias' => $dadosFerias,
            'status_anterior' => $funcionario->getOriginal('status'),
            'status_novo' => $funcionario->status
        ];

        // Salva no arquivo de log do Laravel
        Log::info(
            "Funcionário {$funcionario->nome_completo} colocado em férias",
            $logData
        );

        // Salva na tabela funcionario_logs
        FuncionarioLog::create([
            'funcionario_id' => $funcionario->id,
            'acao' => 'inicio_ferias',
            'status_anterior' => $funcionario->getOriginal('status'),
            'status_novo' => $funcionario->status,
            'detalhes' => [
                'dados_ferias' => $dadosFerias,
                'timestamp' => $logData['timestamp'],
                'funcionario_nome' => $funcionario->nome_completo
            ],
            'usuario_id' => auth()->id(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
    }

    /**
     * Registra retorno de férias
     * 
     * @param Funcionario $funcionario
     * @return void
     */
    public function logRetornoFerias(Funcionario $funcionario): void
    {
        $logData = [
            'timestamp' => Carbon::now()->toISOString(),
            'funcionario_id' => $funcionario->id,
            'funcionario_nome' => $funcionario->nome_completo,
            'acao' => 'retorno_ferias',
            'status_anterior' => $funcionario->getOriginal('status'),
            'status_novo' => $funcionario->status
        ];

        // Salva no arquivo de log do Laravel
        Log::info(
            "Funcionário {$funcionario->nome_completo} retornou das férias",
            $logData
        );

        // Salva na tabela funcionario_logs
        FuncionarioLog::create([
            'funcionario_id' => $funcionario->id,
            'acao' => 'retorno_ferias',
            'status_anterior' => $funcionario->getOriginal('status'),
            'status_novo' => $funcionario->status,
            'detalhes' => [
                'timestamp' => $logData['timestamp'],
                'funcionario_nome' => $funcionario->nome_completo
            ],
            'usuario_id' => auth()->id(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
    }

    /**
     * Registra ação de auditoria geral
     * 
     * @param Funcionario $funcionario
     * @param string $acao
     * @param array $dados
     * @return void
     */
    public function logAuditoria(Funcionario $funcionario, string $acao, array $dados = []): void
    {
        $logData = [
            'timestamp' => Carbon::now()->toISOString(),
            'funcionario_id' => $funcionario->id,
            'funcionario_nome' => $funcionario->nome_completo,
            'acao' => $acao,
            'dados' => $dados,
            'user_id' => auth()->id(),
            'ip_address' => request()->ip()
        ];

        Log::info(
            "Auditoria: {$acao} para funcionário {$funcionario->nome_completo}",
            $logData
        );
    }
}