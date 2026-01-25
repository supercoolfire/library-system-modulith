<?php

namespace App\Modules\Core\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modules\Core\Support\ModuleManager;
use App\Modules\Core\Http\Middleware\OptionalAuth;

class CoreServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../Config/core.php', 'core');

        $this->app->singleton(ModuleManager::class, function ($app) {
            return new ModuleManager($app);
        });
    }

    public function boot(): void
    {
        $this->app->make(ModuleManager::class)->discover();

        $this->app['router']->aliasMiddleware('optional.auth', OptionalAuth::class);
    }
}
