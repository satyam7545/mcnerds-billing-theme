<?php

use App\Http\Controllers\Admin\AuroraCustomizerController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('admin/aurora')
    ->name('admin.aurora.')
    ->group(function () {
        Route::get('/', [AuroraCustomizerController::class, 'index'])->name('index');
        Route::post('/', [AuroraCustomizerController::class, 'update'])->name('update');
        Route::get('/export', [AuroraCustomizerController::class, 'export'])->name('export');
        Route::post('/import', [AuroraCustomizerController::class, 'import'])->name('import');
        Route::post('/reset', [AuroraCustomizerController::class, 'reset'])->name('reset');
    });
