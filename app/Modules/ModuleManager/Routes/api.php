<?php

use Illuminate\Support\Facades\Route;
use App\Modules\ModuleManager\Http\Controllers\Api\ModuleInspectorController;

Route::middleware(['api', \App\Modules\Core\Http\Middleware\OptionalAuth::class])
    ->prefix('api/system/modules')
    ->group(function () {
        Route::get('/', [ModuleInspectorController::class, 'index']);
        Route::post('/zip/validate', [ModuleInspectorController::class, 'validateZip']);
    });
