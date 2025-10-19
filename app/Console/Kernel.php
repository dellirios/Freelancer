<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

/**
 * Kernel do console para agendamento de comandos
 * 
 * Este arquivo configura o agendamento automático de comandos
 * e registra os comandos personalizados da aplicação.
 */
class Kernel extends ConsoleKernel
{
    /**
     * Comandos Artisan personalizados da aplicação
     * 
     * @var array
     */
    protected $commands = [
        Commands\VerificarEstoqueCommand::class,
    ];

    /**
     * Define o agendamento de comandos da aplicação
     * 
     * @param Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Verificação de estoque mínimo - executar a cada 2 horas
        $schedule->command('estoque:verificar --sync')
                 ->everyTwoHours()
                 ->withoutOverlapping()
                 ->runInBackground()
                 ->appendOutputTo(storage_path('logs/estoque-verificacao.log'))
                 ->onSuccess(function () {
                     Log::info('Agendamento - Verificação de estoque executada com sucesso');
                 })
                 ->onFailure(function () {
                     Log::error('Agendamento - Falha na verificação de estoque');
                 });

        // Verificação mais frequente durante horário comercial (8h às 18h)
        $schedule->command('estoque:verificar --sync')
                 ->hourly()
                 ->between('08:00', '18:00')
                 ->weekdays()
                 ->withoutOverlapping()
                 ->runInBackground()
                 ->skip(function () {
                     // Pular se a verificação geral já foi executada na última hora
                     $ultimaExecucao = cache('estoque:verificar:ultima_execucao');
                     return $ultimaExecucao && now()->diffInMinutes($ultimaExecucao) < 60;
                 });

        // Limpeza de logs antigos - executar semanalmente
        $schedule->command('log:clear')
                 ->weekly()
                 ->sundays()
                 ->at('02:00')
                 ->appendOutputTo(storage_path('logs/maintenance.log'));

        // Limpeza de cache de notificações antigas - executar diariamente
        $schedule->call(function () {
            Cache::forget('estoque:notificacoes:*');
            Log::info('Cache de notificações de estoque limpo');
        })->daily()->at('03:00');

        // Backup de dados críticos - executar diariamente
        $schedule->command('backup:run')
                 ->daily()
                 ->at('01:00')
                 ->withoutOverlapping()
                 ->onSuccess(function () {
                     Log::info('Backup diário executado com sucesso');
                 })
                 ->onFailure(function () {
                     Log::error('Falha no backup diário');
                 });
    }

    /**
     * Registra os comandos para a aplicação
     * 
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }

    /**
     * Define o timezone para os agendamentos
     * 
     * @return string|null
     */
    protected function scheduleTimezone()
    {
        return 'America/Sao_Paulo';
    }
}