<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CostController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ConsignedController;

/**
 * Entrada do site:
 * - deslogado -> /login
 * - logado -> /app
 */
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('app')
        : redirect()->route('login');
})->name('root');

/**
 * Login: somente para visitantes (guest).
 * Importante: se o guest do seu Laravel estiver com redirectUsersTo mal configurado,
 * esta rota ainda pode gerar loop — mas aqui está a configuração correta do lado das rotas.
 */
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('auth.login');
});

/**
 * App: somente autenticado.
 */
Route::middleware('auth')->group(function () {
    Route::get('/app', [SiteController::class, 'index'])->name('app');
    Route::post('/logout', [LoginController::class, 'logout'])->name('auth.logout');
});

// Primeiro a rota personalizada (GET /cars/search)
Route::post('cars/search', [CarController::class, 'search'])->name('cars.search');

// Depois o resource (que inclui GET /cars para index)
Route::resource('cars', CarController::class);

Route::resource('costs', CostController::class);

Route::resource('sales', SaleController::class);
Route::get('pdf/{sale}', [SaleController::class, 'generatePdf'])->name('sales.pdf');

Route::resource('consigneds', ConsignedController::class);
Route::get('consigneds/{consigned}/pdf', [ConsignedController::class, 'generatePdf'])->name('consigneds.pdf');

/**
 * Fallback: qualquer rota desconhecida volta para a raiz (evita cair em 404 durante testes).
 */
Route::fallback(fn () => redirect()->route('root'));
