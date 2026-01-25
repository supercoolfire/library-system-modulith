<?php

use Illuminate\Support\Facades\Route;
use App\Modules\LibrarySystemShell\Http\Controllers\Web\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/assets/core.png', function () {
    $path = base_path('documentation/core.png');
    if (file_exists($path)) {
        return response()->file($path);
    }
    abort(404);
});
