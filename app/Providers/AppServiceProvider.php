<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Funcionario;
use App\Observers\FuncionarioObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Registrar Observer do Funcionario para automação de atualizações
        Funcionario::observe(FuncionarioObserver::class);
    }
}
