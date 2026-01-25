<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Modules\Core\Providers\CoreServiceProvider;
use App\Modules\LibrarySystemShell\Providers\LibrarySystemShellServiceProvider;
use App\Modules\ModuleManager\Providers\ModuleManagerServiceProvider;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withProviders([
        CoreServiceProvider::class,
        LibrarySystemShellServiceProvider::class,
        ModuleManagerServiceProvider::class,
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
