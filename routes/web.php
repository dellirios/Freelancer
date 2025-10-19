<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CoqueteiController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ModoPreparoController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\EstoqueController;
use App\Http\Controllers\MovimentacaoEstoqueController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\CargoController;
use App\Http\Controllers\ConfiguracaoController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\UniformeController;
use App\Http\Controllers\TreinamentoController;
use App\Http\Controllers\EpiController;
use App\Http\Controllers\ListaCompraController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\GaleriaController;
use App\Http\Controllers\DrinkController;
use App\Http\Controllers\ConfiguracaoSistemaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ConfiguracaoSistemaController::class, 'welcome'])->name('welcome');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Rotas protegidas para coquetéis
    Route::resource('coqueteis', CoqueteiController::class)->parameters([
        'coqueteis' => 'coquetel'
    ]);
    
    // Rota para impressão de receita
    Route::get('coqueteis/{coquetel}/print', [CoqueteiController::class, 'printReceita'])
        ->name('coqueteis.print');
    
    // Rota para impressão múltipla de receitas
    Route::post('coqueteis/print-multiple', [CoqueteiController::class, 'printMultiple'])
        ->name('coqueteis.print-multiple');
    
    // Rotas para gestão de insumos
    Route::resource('itens', ItemController::class)->parameters([
        'itens' => 'item'
    ]);
    
    // Rotas para gestão de categorias
    Route::resource('categorias', CategoryController::class)->parameters([
        'categorias' => 'categoria'
    ]);
    
    // Rotas para gestão de modos de preparo
    Route::resource('modos-preparo', ModoPreparoController::class)->parameters([
        'modos-preparo' => 'modoPreparo'
    ]);
    
    // Rotas adicionais para opções de modos de preparo
    Route::post('modos-preparo/opcoes', 
        [ModoPreparoController::class, 'storeOpcao']
    )->name('modo-preparo-opcoes.store');
    
    // Rotas para gestão de eventos
    Route::resource('eventos', EventoController::class)->parameters([
        'eventos' => 'evento'
    ]);
    
    // Rotas para gestão de estoque
    Route::resource('estoque', EstoqueController::class)->parameters([
        'estoque' => 'estoque'
    ]);
    
    // Rotas customizadas para movimentação de estoque
    Route::post('estoque/{estoque}/entrada', [EstoqueController::class, 'processarEntradaItem'])
        ->name('estoque.entrada.item');
    Route::post('estoque/{estoque}/saida', [EstoqueController::class, 'processarSaidaItem'])
        ->name('estoque.saida.item');
    
    // Rotas específicas de entrada e saída de estoque
    Route::get('/estoque/entrada', [EstoqueController::class, 'entrada'])->name('estoque.entrada');
    Route::post('/estoque/entrada', [EstoqueController::class, 'processarEntrada'])->name('estoque.processarEntrada');
    Route::get('/estoque/saida', [EstoqueController::class, 'saida'])->name('estoque.saida');
    Route::post('/estoque/saida', [EstoqueController::class, 'processarSaida'])->name('estoque.processarSaida');
    
    // Rota para atualização de estoque mínimo (parâmetro é o item_id)
    Route::patch('/estoque/{itemId}/estoque-minimo', [EstoqueController::class, 'atualizarEstoqueMinimo'])->name('estoque.atualizar-estoque-minimo');
    
    // API para dados de estoque
    Route::get('api/estoque', [EstoqueController::class, 'api'])
        ->name('api.estoque');
    
    // Rotas para movimentações de estoque
    Route::get('movimentacoes', [MovimentacaoEstoqueController::class, 'index'])
        ->name('movimentacoes.index');
    Route::get('movimentacoes/item/{itemId}', [MovimentacaoEstoqueController::class, 'showByItem'])
        ->name('movimentacoes.item.show');
    Route::get('movimentacoes/{movimentacaoEstoque}', [MovimentacaoEstoqueController::class, 'show'])
        ->name('movimentacoes.show');
    Route::get('movimentacoes/relatorio/gerar', [MovimentacaoEstoqueController::class, 'relatorio'])
        ->name('movimentacoes.relatorio');
    
    // Rotas para baixa de estoque por evento
    Route::post('eventos/{evento}/baixar-estoque', [MovimentacaoEstoqueController::class, 'baixarEstoquePorEvento'])
        ->name('eventos.baixar-estoque');
    
    // APIs para movimentações
    Route::get('api/movimentacoes', [MovimentacaoEstoqueController::class, 'api'])
        ->name('api.movimentacoes');
    Route::get('api/movimentacoes/estatisticas', [MovimentacaoEstoqueController::class, 'estatisticas'])
        ->name('api.movimentacoes.estatisticas');
    

    
    // Rotas para gestão de lista de compras
    Route::get('lista-compras', [ListaCompraController::class, 'index'])
        ->name('lista-compras.index');
    Route::get('lista-compras/evento/{evento}', [ListaCompraController::class, 'show'])
        ->name('lista-compras.show');
    Route::patch('lista-compras/{listaCompra}/comprado', [ListaCompraController::class, 'marcarComprado'])
        ->name('lista-compras.marcar-comprado');
    Route::patch('lista-compras/{listaCompra}/cancelar', [ListaCompraController::class, 'cancelar'])
        ->name('lista-compras.cancelar');
    Route::get('lista-compras/evento/{evento}/relatorio', [ListaCompraController::class, 'relatorioCompras'])
        ->name('lista-compras.relatorio');
    
    // Rotas para relatórios financeiros e operacionais
    Route::get('relatorios', [RelatorioController::class, 'index'])
        ->name('relatorios.index');
    Route::get('relatorios/evento/{evento}/financeiro', [RelatorioController::class, 'financeiro'])
        ->name('relatorios.financeiro');
    Route::get('relatorios/evento/{evento}/recursos', [RelatorioController::class, 'recursos'])
        ->name('relatorios.recursos');
    Route::get('relatorios/evento/{evento}/equipe', [RelatorioController::class, 'equipe'])
        ->name('relatorios.equipe');
    Route::get('relatorios/evento/{evento}/receitas-detalhadas', [RelatorioController::class, 'receitasDetalhadas'])
        ->name('relatorios.receitas-detalhadas');
    
    // Novas rotas para relatórios detalhados de eventos
    Route::get('relatorios/evento/{evento}/coqueteis-detalhado', [RelatorioController::class, 'coqueteisDetalhado'])
        ->name('relatorios.coqueteis-detalhado');
    Route::get('relatorios/evento/{evento}/itens-extras', [RelatorioController::class, 'itensExtras'])
        ->name('relatorios.itens-extras');
    Route::get('relatorios/evento/{evento}/itens-reposicao', [RelatorioController::class, 'itensReposicao'])
        ->name('relatorios.itens-reposicao');
    // Rota geral para alertas de estoque (sem evento específico)
    Route::get('relatorios/alertas-estoque', [RelatorioController::class, 'alertasEstoqueGeral'])
        ->name('relatorios.alertas-estoque');
    Route::get('relatorios/evento/{evento}/alertas-estoque', [RelatorioController::class, 'alertasEstoque'])
        ->name('relatorios.alertas-estoque-evento');
    
    // Rotas para exportação de relatórios em PDF
    Route::get('relatorios/evento/{evento}/itens-extras/pdf', [RelatorioController::class, 'exportarItensExtrasPdf'])
        ->name('relatorios.export.itens-extras.pdf');
    Route::get('relatorios/evento/{evento}/itens-reposicao/pdf', [RelatorioController::class, 'exportarItensReposicaoPdf'])
        ->name('relatorios.export.itens-reposicao.pdf');
    Route::get('relatorios/evento/{evento}/alertas-estoque/pdf', [RelatorioController::class, 'exportarAlertasEstoquePdf'])
        ->name('relatorios.export.alertas-estoque.pdf');
    Route::get('relatorios/evento/{evento}/coqueteis-detalhado/pdf', [RelatorioController::class, 'exportarCoqueteisDetalhadoPdf'])
        ->name('relatorios.export.coqueteis-detalhado.pdf');
    
    // Rotas para exportação de relatórios em Excel
    Route::get('relatorios/evento/{evento}/itens-extras/excel', [RelatorioController::class, 'exportarItensExtrasExcel'])
        ->name('relatorios.export.itens-extras.excel');
    Route::get('relatorios/evento/{evento}/itens-reposicao/excel', [RelatorioController::class, 'exportarItensReposicaoExcel'])
        ->name('relatorios.export.itens-reposicao.excel');
    Route::get('relatorios/evento/{evento}/alertas-estoque/excel', [RelatorioController::class, 'exportarAlertasEstoqueExcel'])
        ->name('relatorios.export.alertas-estoque.excel');
    Route::get('relatorios/evento/{evento}/coqueteis-detalhado/excel', [RelatorioController::class, 'exportarCoqueteisDetalhadoExcel'])
        ->name('relatorios.export.coqueteis-detalhado.excel');
    
    Route::delete('modos-preparo/{modoPreparo}/opcoes/{opcao}', 
        [ModoPreparoController::class, 'destroyOpcao']
    )->name('modo-preparo-opcoes.destroy');
    
    // Rotas para gestão de funcionários
    Route::get('funcionarios/dashboard', [FuncionarioController::class, 'dashboard'])
        ->name('funcionarios.dashboard');
    Route::resource('funcionarios', FuncionarioController::class)->parameters([
        'funcionarios' => 'funcionario'
    ]);
    
    // Rotas customizadas para funcionários
    Route::get('funcionarios/{funcionario}/uniformes-epis', [FuncionarioController::class, 'uniformesEpis'])
        ->name('funcionarios.uniformes-epis');
    Route::post('funcionarios/{funcionario}/entregar-item', [FuncionarioController::class, 'entregarItem'])
        ->name('funcionarios.entregar-item');
    Route::patch('funcionario-uniformes-epis/{item}/devolver', [FuncionarioController::class, 'devolverItem'])
        ->name('funcionarios.devolver-item');
    Route::get('funcionarios/relatorio/gerar', [FuncionarioController::class, 'relatorio'])
        ->name('funcionarios.relatorio');
    Route::get('funcionarios/relatorio/validades', [FuncionarioController::class, 'relatorioValidades'])
        ->name('funcionarios.relatorio-validades');
    Route::get('funcionarios/api/treinamentos-vencendo/{dias?}', [FuncionarioController::class, 'verificarTreinamentosVencendo'])
        ->name('funcionarios.api.treinamentos-vencendo');
    Route::get('funcionarios/api/epis-vencendo/{dias?}', [FuncionarioController::class, 'verificarEpisVencendo'])
        ->name('funcionarios.api.epis-vencendo');
    Route::put('funcionarios/{funcionario}/treinamento/{treinamento}/renovar', [FuncionarioController::class, 'renovarTreinamento'])
        ->name('funcionarios.renovar-treinamento');
    Route::put('funcionarios/{funcionario}/epi/{epi}/substituir', [FuncionarioController::class, 'substituirEpi'])
        ->name('funcionarios.substituir-epi');
    
    // Rotas para gestão de cargos
    Route::resource('cargos', CargoController::class)->parameters([
        'cargos' => 'cargo'
    ]);
    
    // Rotas para Configurações
    Route::get('configuracoes', [ConfiguracaoController::class, 'index'])->name('configuracoes.index');
    Route::get('configuracoes/edit', [ConfiguracaoController::class, 'edit'])->name('configuracoes.edit');
    Route::put('configuracoes', [ConfiguracaoController::class, 'update'])->name('configuracoes.update');
    Route::get('configuracoes/sistema', [ConfiguracaoController::class, 'sistema'])->name('configuracoes.sistema');
    Route::post('configuracoes/limpar-cache', [ConfiguracaoController::class, 'limparCache'])->name('configuracoes.limpar-cache');
    
    // Rotas para gerenciamento da landing page
    Route::get('configuracoes/landing-page', [LandingPageController::class, 'index'])->name('configuracoes.landing-page');
    Route::put('configuracoes/landing-page/drinks/{id}', [LandingPageController::class, 'updateDrink'])->name('configuracoes.landing-page.drinks.update');
    Route::put('configuracoes/landing-page/experiencias/{id}', [LandingPageController::class, 'updateExperiencia'])->name('configuracoes.landing-page.experiencias.update');
    
    // Rotas customizadas para cargos
    Route::patch('cargos/{cargo}/ativar', [CargoController::class, 'ativar'])
        ->name('cargos.ativar');
    Route::get('cargos/relatorio/gerar', [CargoController::class, 'relatorio'])
        ->name('cargos.relatorio');
    
    // APIs para funcionários e cargos
    Route::get('api/cargos', [CargoController::class, 'api'])
        ->name('api.cargos');
    
    // Rotas para modais de cadastro rápido
    Route::post('uniformes', [UniformeController::class, 'store'])
        ->name('uniformes.store');
    Route::post('treinamentos', [TreinamentoController::class, 'store'])
        ->name('treinamentos.store');
    Route::post('epis', [EpiController::class, 'store'])
        ->name('epis.store');
    
    // Rotas para galeria
    Route::resource('galerias', GaleriaController::class);
    
    // Rotas para drinks
    Route::resource('drinks', DrinkController::class);
    
    // Rotas para configurações do sistema
    Route::get('configuracoes', [ConfiguracaoSistemaController::class, 'index'])
        ->name('configuracoes.index');
    Route::get('configuracoes/landing-page', [ConfiguracaoSistemaController::class, 'landingPage'])
        ->name('configuracoes.landing-page');
    Route::post('configuracoes/logo', [ConfiguracaoSistemaController::class, 'atualizarLogo'])
        ->name('configuracoes.logo');
    Route::post('configuracoes/galeria', [ConfiguracaoSistemaController::class, 'adicionarImagem'])
        ->name('configuracoes.galeria.adicionar');
    Route::put('configuracoes/galeria/{id}', [ConfiguracaoSistemaController::class, 'atualizarImagem'])
        ->name('configuracoes.galeria.atualizar');
    Route::delete('configuracoes/galeria/{id}', [ConfiguracaoSistemaController::class, 'removerImagem'])
        ->name('configuracoes.galeria.remover');
    Route::patch('configuracoes/galeria/{id}/status', [ConfiguracaoSistemaController::class, 'alternarStatus'])
        ->name('configuracoes.galeria.status');
    
    // Rotas para drinks na configuração
    Route::post('configuracoes/drinks', [ConfiguracaoSistemaController::class, 'adicionarDrink'])
        ->name('configuracoes.drinks.adicionar');
    Route::put('configuracoes/drinks/{id}', [ConfiguracaoSistemaController::class, 'atualizarDrink'])
        ->name('configuracoes.drinks.atualizar');
    Route::delete('configuracoes/drinks/{id}', [ConfiguracaoSistemaController::class, 'removerDrink'])
        ->name('configuracoes.drinks.remover');
    Route::patch('configuracoes/drinks/{id}/status', [ConfiguracaoSistemaController::class, 'alternarStatusDrink'])
        ->name('configuracoes.drinks.status');
    
    // Rotas de API para uso em AJAX (removidas - agora estão em api.php)
    // Route::get('api/categorias', [CategoryController::class, 'api'])->name('api.categorias');
    // Route::get('api/modos-preparo', [ModoPreparoController::class, 'api'])->name('api.modos-preparo');
    // Rotas de API movidas para api.php
});

// API para eventos (para seleção em relatórios) - rota pública
Route::get('api/eventos', [EventoController::class, 'api'])
    ->name('api.eventos');

// API pública para galeria
Route::get('api/galerias', [GaleriaController::class, 'todasGalerias'])
    ->name('api.galerias.todas');
Route::get('api/galerias/{categoria}', [GaleriaController::class, 'porCategoria'])
    ->name('api.galerias');

// APIs adicionais para compatibilidade com o frontend
Route::get('api/cardapio', [GaleriaController::class, 'todasGalerias'])
    ->name('api.cardapio');
Route::get('api/fotos-eventos', [GaleriaController::class, 'todasGalerias'])
    ->name('api.fotos-eventos');
Route::get('api/imagens-fundo', [GaleriaController::class, 'todasGalerias'])
    ->name('api.imagens-fundo');

require __DIR__.'/auth.php';
