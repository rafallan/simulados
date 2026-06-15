<?php

use App\Http\Controllers\Admin\RelatorioSimuladoRespondidoController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SimuladoController as AdminSimuladoController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SimuladoController;
use App\Http\Controllers\SimuladoRespostaController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('simulados', [SimuladoController::class, 'index'])
        ->name('simulados.index');

    Route::middleware('role:Admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::inertia('documentacao', 'admin/Documentacao')->name('documentacao.index');
            Route::resource('simulados', AdminSimuladoController::class);
            Route::resource('users', UserController::class)->except('show');
            Route::resource('roles', RoleController::class)->except('show');
            Route::resource('permissions', PermissionController::class)->except('show');

            Route::get('relatorios/simulados-respondidos', RelatorioSimuladoRespondidoController::class)
                ->name('relatorios.simulados-respondidos');
        });

    Route::get('simulados/{simulado}/responder', [SimuladoRespostaController::class, 'create'])
        ->name('simulados.responder');
    Route::post('simulados/{simulado}/responder', [SimuladoRespostaController::class, 'store'])
        ->name('simulados.responder.store');
    Route::get('tentativas-simulado/{tentativaSimulado}', [SimuladoRespostaController::class, 'show'])
        ->name('tentativas-simulado.show');
});

require __DIR__.'/settings.php';
