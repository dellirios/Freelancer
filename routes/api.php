<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CoqueteiApiController;
use App\Http\Controllers\Api\ItemApiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\CategoryController;

// Rotas de autenticação (públicas)
Route::post('login', [AuthController::class, 'login'])->name('api.login');

// Rotas protegidas por autenticação Sanctum
Route::middleware('auth:sanctum')->group(function () {
    // Endpoints de autenticação
    Route::post('logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::post('logout-all', [AuthController::class, 'logoutAll'])->name('api.logout-all');
    Route::get('me', [AuthController::class, 'me'])->name('api.me');
    
    // Endpoint para obter usuário autenticado (compatibilidade)
    Route::get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'data' => $request->user()
        ]);
    });
    
    // Rotas de coquetéis
    Route::apiResource('coqueteis', CoqueteiApiController::class);
    Route::get('coqueteis/{coquetel}/receita', [CoqueteiApiController::class, 'printReceita'])
        ->name('api.coqueteis.receita');
    
    // Rotas de itens/ingredientes
    Route::apiResource('itens', ItemApiController::class);
});

// Rotas públicas (sem autenticação)
Route::get('categorias', [CategoryController::class, 'api'])->name('api.categorias.index');
Route::get('modos-preparo', [\App\Http\Controllers\ModoPreparoController::class, 'api'])->name('api.modos-preparo');
Route::get('itens/categoria/{categoria}', [ItemApiController::class, 'getByCategory'])
    ->name('api.itens.categoria');