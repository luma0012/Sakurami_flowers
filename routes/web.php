<?php

use App\Http\Controllers\FlowerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Página inicial pública
Route::view('/', 'pages.welcome')
    ->name('home');

// Jardim da comunidade
Route::get('/jardim', [FlowerController::class, 'index'])
    ->name('flowers.index');

// Área autenticada
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [FlowerController::class, 'home'])
        ->name('dashboard');

    // Meu jardim
    Route::get('/meu-jardim', [FlowerController::class, 'myGarden'])
        ->name('flowers.my-garden');

    // Cadastro de flores
    Route::get('/flores/cadastrar', [FlowerController::class, 'create'])
        ->name('flowers.create');

    Route::post('/flores', [FlowerController::class, 'store'])
        ->name('flowers.store');

    // Exclusão de flores
    Route::delete('/flores/{flower}', [FlowerController::class, 'destroy'])
        ->name('flowers.destroy');

    // Visualização individual
    Route::get('/flores/{flower}', [FlowerController::class, 'show'])
        ->name('flowers.show');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Painel administrativo
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminController::class, 'index'])
            ->name('index');
    });

// Rotas de autenticação
require __DIR__.'/auth.php';
