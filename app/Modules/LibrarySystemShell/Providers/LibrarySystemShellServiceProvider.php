<?php

namespace App\Modules\LibrarySystemShell\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use App\Modules\Core\Support\ModuleManager;

class LibrarySystemShellServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(resource_path('views/library-system-shell'), 'library-system-shell');

        /** @var ModuleManager $mm */
        $mm = $this->app->make(ModuleManager::class);

        if ($mm->enabled('library-system-shell')) {
            Route::middleware(['web', 'optional.auth'])
                ->group(function () {
                    require app_path('Modules/LibrarySystemShell/Routes/web.php');
                });
        }
    }
}
