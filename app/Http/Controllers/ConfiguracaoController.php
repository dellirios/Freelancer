<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Controller para gerenciamento de configurações do sistema
 * 
 * Responsável por todas as operações relacionadas às configurações
 * gerais do sistema, incluindo parâmetros de negócio e preferências.
 */
class ConfiguracaoController extends Controller
{
    /**
     * Exibe a página principal de configurações
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Configurações básicas do sistema
        $configuracoes = [
            'sistema' => [
                'nome' => 'Drink it - Gestão de Eventos',
                'versao' => '1.0.0',
                'ambiente' => config('app.env'),
                'debug' => config('app.debug'),
            ],
            'estoque' => [
                'alerta_estoque_baixo' => 10,
                'alerta_estoque_critico' => 5,
                'dias_vencimento_alerta' => 30,
            ],
            'funcionarios' => [
                'dias_alerta_treinamento' => 30,
                'dias_alerta_epi' => 15,
            ],
            'eventos' => [
                'margem_seguranca_estoque' => 10, // Percentual
                'dias_antecedencia_preparacao' => 3,
            ]
        ];
        
        return view('configuracoes.index', compact('configuracoes'));
    }

    /**
     * Exibe o formulário para editar configurações
     * 
     * @return \Illuminate\View\View
     */
    public function edit()
    {
        return $this->index();
    }

    /**
     * Atualiza as configurações do sistema
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'alerta_estoque_baixo' => 'required|integer|min:1|max:100',
            'alerta_estoque_critico' => 'required|integer|min:1|max:50',
            'dias_vencimento_alerta' => 'required|integer|min:1|max:365',
            'dias_alerta_treinamento' => 'required|integer|min:1|max:365',
            'dias_alerta_epi' => 'required|integer|min:1|max:365',
            'margem_seguranca_estoque' => 'required|integer|min:0|max:50',
            'dias_antecedencia_preparacao' => 'required|integer|min:1|max:30',
        ]);

        try {
            // Aqui você pode salvar as configurações no banco de dados
            // ou em um arquivo de configuração personalizado
            
            // Por enquanto, vamos usar o cache para demonstração
            Cache::put('configuracoes_sistema', $validated, now()->addDays(30));
            
            return redirect()->route('configuracoes.index')
                ->with('success', 'Configurações atualizadas com sucesso!');
                
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Erro ao atualizar configurações. Tente novamente.');
        }
    }

    /**
     * Exibe informações do sistema
     * 
     * @return \Illuminate\View\View
     */
    public function sistema()
    {
        $info = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'database' => [
                'driver' => config('database.default'),
                'host' => config('database.connections.mysql.host'),
                'database' => config('database.connections.mysql.database'),
            ],
            'cache' => [
                'driver' => config('cache.default'),
            ],
            'storage' => [
                'disk_space' => $this->getDiskSpace(),
            ]
        ];
        
        return view('configuracoes.sistema', compact('info'));
    }

    /**
     * Limpa o cache do sistema
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function limparCache()
    {
        try {
            Cache::flush();
            
            return redirect()->route('configuracoes.index')
                ->with('success', 'Cache limpo com sucesso!');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao limpar cache.');
        }
    }

    /**
     * Obtém informações sobre espaço em disco
     * 
     * @return array
     */
    private function getDiskSpace()
    {
        $bytes = disk_free_space(storage_path());
        $total = disk_total_space(storage_path());
        
        return [
            'free' => $this->formatBytes($bytes),
            'total' => $this->formatBytes($total),
            'used_percent' => round((($total - $bytes) / $total) * 100, 2)
        ];
    }

    /**
     * Formata bytes em formato legível
     * 
     * @param int $bytes
     * @return string
     */
    private function formatBytes($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}