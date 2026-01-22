<?php

use Illuminate\Support\Facades\Route;
use App\Modules\ModuleManager\Http\Controllers\Web\ModuleManagerWebController;

Route::middleware(['web', \App\Modules\Core\Http\Middleware\OptionalAuth::class])
    ->group(function () {
        Route::get('/module-manager', [ModuleManagerWebController::class, 'index']);
    });
