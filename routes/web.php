<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Core\Support\ModuleManager;

$moduleManager = app(ModuleManager::class);

if (!$moduleManager->enabled('library-system-shell')) {
    Route::get('/', function () {
        return view('welcome');
    });
}
