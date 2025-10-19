<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Estoque;
use App\Models\Item;

/**
 * Notificação para alertas de estoque mínimo
 * 
 * Esta classe é responsável por enviar notificações quando um item
 * atinge ou fica abaixo do estoque mínimo configurado.
 */
class EstoqueMinimoNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Dados do estoque para a notificação
     * 
     * @var array
     */
    protected $estoqueData;

    /**
     * Tipo de alerta (minimo, critico, zerado)
     * 
     * @var string
     */
    protected $tipoAlerta;

    /**
     * Cria uma nova instância da notificação
     * 
     * @param array $estoqueData Dados do estoque (item, quantidade atual, estoque mínimo)
     * @param string $tipoAlerta Tipo do alerta (minimo|critico|zerado)
     */
    public function __construct(array $estoqueData, string $tipoAlerta = 'minimo')
    {
        $this->estoqueData = $estoqueData;
        $this->tipoAlerta = $tipoAlerta;
    }

    /**
     * Define os canais de notificação
     * 
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Constrói a mensagem de email
     * 
     * @param mixed $notifiable
     * @return MailMessage
     */
    public function toMail($notifiable)
    {
        $item = $this->estoqueData['item'];
        $quantidadeAtual = $this->estoqueData['quantidade_atual'];
        $estoqueMinimo = $this->estoqueData['estoque_minimo'];
        $unidadeMedida = $item['unidade_medida'] ?? 'un';

        $subject = $this->getSubjectByTipo();
        $greeting = $this->getGreetingByTipo();
        $actionText = 'Verificar Estoque';
        $actionUrl = route('estoque.index');

        $mailMessage = (new MailMessage)
            ->subject($subject)
            ->greeting($greeting)
            ->line("**Item:** {$item['nome']}")
            ->line("**Categoria:** {$item['categoria']['nome']}")
            ->line("**Quantidade Atual:** " . number_format($quantidadeAtual, 2, ',', '.') . " {$unidadeMedida}")
            ->line("**Estoque Mínimo:** " . number_format($estoqueMinimo, 2, ',', '.') . " {$unidadeMedida}");

        if ($this->tipoAlerta === 'zerado') {
            $mailMessage->line('⚠️ **ATENÇÃO:** Este item está com estoque ZERADO!');
        } elseif ($this->tipoAlerta === 'critico') {
            $mailMessage->line('🔴 **CRÍTICO:** Este item está com estoque muito baixo!');
        } else {
            $mailMessage->line('🟡 **ALERTA:** Este item atingiu o estoque mínimo.');
        }

        $mailMessage->action($actionText, $actionUrl)
            ->line('Recomendamos que você faça a reposição deste item o mais breve possível.')
            ->line('Esta é uma notificação automática do sistema de gestão de estoque.');

        return $mailMessage;
    }

    /**
     * Constrói os dados para notificação no banco
     * 
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'tipo' => 'estoque_minimo',
            'subtipo' => $this->tipoAlerta,
            'item_id' => $this->estoqueData['item']['id'],
            'item_nome' => $this->estoqueData['item']['nome'],
            'categoria_nome' => $this->estoqueData['item']['categoria']['nome'],
            'quantidade_atual' => $this->estoqueData['quantidade_atual'],
            'estoque_minimo' => $this->estoqueData['estoque_minimo'],
            'unidade_medida' => $this->estoqueData['item']['unidade_medida'] ?? 'un',
            'mensagem' => $this->getMensagemByTipo(),
            'data_alerta' => now()->toDateTimeString(),
            'prioridade' => $this->getPrioridadeByTipo()
        ];
    }

    /**
     * Retorna o assunto do email baseado no tipo de alerta
     * 
     * @return string
     */
    private function getSubjectByTipo(): string
    {
        switch ($this->tipoAlerta) {
            case 'zerado':
                return '🚨 URGENTE: Estoque Zerado - ' . $this->estoqueData['item']['nome'];
            case 'critico':
                return '🔴 CRÍTICO: Estoque Muito Baixo - ' . $this->estoqueData['item']['nome'];
            default:
                return '🟡 ALERTA: Estoque Mínimo Atingido - ' . $this->estoqueData['item']['nome'];
        }
    }

    /**
     * Retorna a saudação do email baseada no tipo de alerta
     * 
     * @return string
     */
    private function getGreetingByTipo(): string
    {
        switch ($this->tipoAlerta) {
            case 'zerado':
                return 'Alerta Urgente de Estoque!';
            case 'critico':
                return 'Alerta Crítico de Estoque!';
            default:
                return 'Alerta de Estoque Mínimo!';
        }
    }

    /**
     * Retorna a mensagem baseada no tipo de alerta
     * 
     * @return string
     */
    private function getMensagemByTipo(): string
    {
        $item = $this->estoqueData['item']['nome'];
        
        switch ($this->tipoAlerta) {
            case 'zerado':
                return "O item '{$item}' está com estoque ZERADO. Reposição urgente necessária!";
            case 'critico':
                return "O item '{$item}' está com estoque muito baixo. Reposição recomendada imediatamente.";
            default:
                return "O item '{$item}' atingiu o estoque mínimo. Considere fazer a reposição.";
        }
    }

    /**
     * Retorna a prioridade baseada no tipo de alerta
     * 
     * @return string
     */
    private function getPrioridadeByTipo(): string
    {
        switch ($this->tipoAlerta) {
            case 'zerado':
                return 'urgente';
            case 'critico':
                return 'alta';
            default:
                return 'media';
        }
    }
}