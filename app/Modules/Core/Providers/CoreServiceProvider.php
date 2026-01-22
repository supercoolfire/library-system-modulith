<?php

namespace App\Modules\Core\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modules\Core\Support\ModuleManager;

class CoreServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/../Config/core.php', 'core'
        );
    }

    public function boot()
    {
        ModuleManager::discover();
    }
}
