<?php

namespace App\Services;

use App\Models\Estoque;
use App\Models\User;
use App\Notifications\EstoqueMinimoNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

/**
 * Serviço para gerenciamento de notificações de estoque
 * 
 * Esta classe centraliza toda a lógica relacionada ao envio de notificações
 * de estoque mínimo, crítico e zerado.
 */
class EstoqueNotificationService
{
    /**
     * Verifica um item específico e retorna informações detalhadas
     * 
     * @param int $itemId ID do item a ser verificado
     * @return array Informações sobre a verificação
     * @throws \Exception Se o item não for encontrado
     */
    public function verificarItem(int $itemId): array
    {
        try {
            $estoque = Estoque::with(['item.categoria'])
                ->where('item_id', $itemId)
                ->first();

            if (!$estoque || !$estoque->item) {
                throw new \Exception("Item com ID {$itemId} não encontrado no estoque");
            }

            $notificacaoEnviada = $this->processarNotificacaoEstoque($estoque);
            $tipoAlerta = null;
            
            if ($notificacaoEnviada) {
                $tipoAlerta = $this->determinarTipoAlerta($estoque);
            }

            return [
                'notificacao_enviada' => $notificacaoEnviada,
                'tipo_alerta' => $tipoAlerta,
                'quantidade_atual' => $estoque->quantidade,
                'estoque_minimo' => $estoque->estoque_minimo,
                'item_nome' => $estoque->item->nome
            ];
        } catch (\Exception $e) {
            Log::error('EstoqueNotificationService - Erro ao verificar item', [
                'item_id' => $itemId,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Verifica e envia notificações para um item específico
     * 
     * @param int $itemId ID do item a ser verificado
     * @return bool True se notificação foi enviada, false caso contrário
     */
    public function verificarEEnviarNotificacao(int $itemId): bool
    {
        try {
            $estoque = Estoque::with(['item.categoria'])
                ->where('item_id', $itemId)
                ->first();

            if (!$estoque || !$estoque->item) {
                Log::warning('EstoqueNotificationService - Item não encontrado', [
                    'item_id' => $itemId
                ]);
                return false;
            }

            return $this->processarNotificacaoEstoque($estoque);
        } catch (\Exception $e) {
            Log::error('EstoqueNotificationService - Erro ao verificar notificação', [
                'item_id' => $itemId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Verifica todos os itens de estoque e envia notificações necessárias
     * 
     * @return array Estatísticas da verificação
     */
    public function verificarTodosEstoques(): array
    {
        Log::info('EstoqueNotificationService - Iniciando verificação de todos os estoques');
        
        $estatisticas = [
            'total_verificados' => 0,
            'notificacoes_enviadas' => 0,
            'alertas_minimo' => 0,
            'alertas_critico' => 0,
            'alertas_zerado' => 0,
            'erros' => 0,
            'itens_ok' => 0,
            'tempo_inicio' => microtime(true)
        ];
        
        try {
            // Buscar todos os estoques com itens
             $estoques = DB::table('estoques')
                 ->join('itens', 'estoques.item_id', '=', 'itens.id')
                 ->whereNotNull('estoques.estoque_minimo')
                 ->where('estoques.estoque_minimo', '>', 0)
                 ->select('estoques.*', 'itens.nome as item_nome')
                 ->get();
             
             Log::info('EstoqueNotificationService - Estoques encontrados para verificação', [
                 'total_estoques' => $estoques->count()
             ]);
             
             foreach ($estoques as $estoque) {
                 try {
                     $estatisticas['total_verificados']++;
                     
                     $notificacaoEnviada = $this->verificarEEnviarNotificacao($estoque->item_id);
                     
                     if ($notificacaoEnviada) {
                         $estatisticas['notificacoes_enviadas']++;
                         
                         // Determinar tipo de alerta para estatísticas
                         $estoqueObj = Estoque::find($estoque->id);
                         if ($estoqueObj) {
                             $tipoAlerta = $this->determinarTipoAlerta($estoqueObj);
                             
                             switch ($tipoAlerta) {
                                 case 'zerado':
                                     $estatisticas['alertas_zerado']++;
                                     break;
                                 case 'critico':
                                     $estatisticas['alertas_critico']++;
                                     break;
                                 case 'minimo':
                                     $estatisticas['alertas_minimo']++;
                                     break;
                             }
                         }
                         
                         Log::info('EstoqueNotificationService - Notificação enviada', [
                             'item_id' => $estoque->item_id,
                             'item_nome' => $estoque->item_nome,
                             'quantidade_atual' => $estoque->quantidade,
                             'estoque_minimo' => $estoque->estoque_minimo
                         ]);
                     } else {
                         $estatisticas['itens_ok']++;
                     }
                     
                 } catch (\Exception $e) {
                     $estatisticas['erros']++;
                     Log::error('EstoqueNotificationService - Erro ao verificar item', [
                         'item_id' => $estoque->item_id,
                         'item_nome' => $estoque->item_nome ?? 'N/A',
                         'error_message' => $e->getMessage(),
                         'error_file' => $e->getFile(),
                         'error_line' => $e->getLine()
                     ]);
                 }
             }
            
            $estatisticas['tempo_execucao'] = round((microtime(true) - $estatisticas['tempo_inicio']) * 1000, 2);
            unset($estatisticas['tempo_inicio']);
            
            Log::info('EstoqueNotificationService - Verificação concluída com sucesso', $estatisticas);
            
        } catch (\Exception $e) {
            $estatisticas['tempo_execucao'] = round((microtime(true) - $estatisticas['tempo_inicio']) * 1000, 2);
            unset($estatisticas['tempo_inicio']);
            
            Log::error('EstoqueNotificationService - Erro geral na verificação', [
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'estatisticas_parciais' => $estatisticas
            ]);
            throw $e;
        }
        
        return $estatisticas;
    }

    /**
     * Processa a notificação para um estoque específico
     * 
     * @param Estoque $estoque
     * @return bool
     */
    private function processarNotificacaoEstoque(Estoque $estoque): bool
    {
        if (!$this->precisaNotificacao($estoque)) {
            return false;
        }

        $tipoAlerta = $this->determinarTipoAlerta($estoque);
        $estoqueData = $this->prepararDadosEstoque($estoque);
        
        // Buscar usuários que devem receber notificações
        $usuarios = $this->obterUsuariosParaNotificacao();
        
        if ($usuarios->isEmpty()) {
            Log::warning('EstoqueNotificationService - Nenhum usuário encontrado para notificação');
            return false;
        }

        // Enviar notificação
        Notification::send($usuarios, new EstoqueMinimoNotification($estoqueData, $tipoAlerta));

        // Registrar log da notificação enviada
        Log::info('EstoqueNotificationService - Notificação enviada', [
            'item_id' => $estoque->item_id,
            'item_nome' => $estoque->item->nome,
            'tipo_alerta' => $tipoAlerta,
            'quantidade_atual' => $estoque->quantidade,
            'estoque_minimo' => $estoque->estoque_minimo,
            'usuarios_notificados' => $usuarios->count()
        ]);

        return true;
    }

    /**
     * Verifica se o estoque precisa de notificação
     * 
     * @param Estoque $estoque
     * @return bool
     */
    private function precisaNotificacao(Estoque $estoque): bool
    {
        // Verificar se quantidade está abaixo ou igual ao mínimo
        if ($estoque->quantidade > $estoque->estoque_minimo) {
            return false;
        }

        // Verificar se já foi enviada notificação recentemente (últimas 24h)
        $ultimaNotificacao = DB::table('notifications')
            ->where('type', EstoqueMinimoNotification::class)
            ->whereJsonContains('data->item_id', $estoque->item_id)
            ->where('created_at', '>=', Carbon::now()->subDay())
            ->first();

        return !$ultimaNotificacao;
    }

    /**
     * Determina o tipo de alerta baseado na quantidade
     * 
     * @param Estoque $estoque
     * @return string
     */
    private function determinarTipoAlerta(Estoque $estoque): string
    {
        if ($estoque->quantidade == 0) {
            return 'zerado';
        }
        
        // Crítico: menos de 50% do estoque mínimo
        $limiteCritico = $estoque->estoque_minimo * 0.5;
        if ($estoque->quantidade <= $limiteCritico) {
            return 'critico';
        }
        
        return 'minimo';
    }

    /**
     * Prepara os dados do estoque para a notificação
     * 
     * @param Estoque $estoque
     * @return array
     */
    private function prepararDadosEstoque(Estoque $estoque): array
    {
        return [
            'item' => [
                'id' => $estoque->item->id,
                'nome' => $estoque->item->nome,
                'unidade_medida' => $estoque->item->unidade_medida,
                'categoria' => [
                    'id' => $estoque->item->categoria->id ?? null,
                    'nome' => $estoque->item->categoria->nome ?? 'Sem categoria'
                ]
            ],
            'quantidade_atual' => $estoque->quantidade,
            'estoque_minimo' => $estoque->estoque_minimo
        ];
    }

    /**
     * Obtém os usuários que devem receber notificações de estoque
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function obterUsuariosParaNotificacao()
    {
        // Por enquanto, notificar todos os usuários ativos
        // Futuramente pode ser implementado um sistema de permissões/preferências
        return User::whereNotNull('email')
            ->get();
    }

    /**
     * Envia notificação imediata para um item específico (usado em saídas de estoque)
     * 
     * @param int $itemId
     * @param float $quantidadeAtual
     * @param float $estoqueMinimo
     * @return bool
     */
    public function enviarNotificacaoImediata(int $itemId, float $quantidadeAtual, float $estoqueMinimo): bool
    {
        try {
            if ($quantidadeAtual > $estoqueMinimo) {
                return false; // Não precisa notificar
            }

            $estoque = Estoque::with(['item.categoria'])
                ->where('item_id', $itemId)
                ->first();

            if (!$estoque) {
                return false;
            }

            return $this->processarNotificacaoEstoque($estoque);
        } catch (\Exception $e) {
            Log::error('EstoqueNotificationService - Erro na notificação imediata', [
                'item_id' => $itemId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
}