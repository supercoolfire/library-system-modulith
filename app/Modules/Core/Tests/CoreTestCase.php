<?php

namespace App\Modules\Core\Tests;

use Tests\TestCase;
use Illuminate\Support\Facades\Config;
use App\Modules\Core\Support\ModuleManager;

class CoreTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->app->make(ModuleManager::class)->discover();
    }

    protected function withAuth(): void
    {
        Config::set('core.auth_enabled', true);
    }

    protected function withoutAuth(): void
    {
        Config::set('core.auth_enabled', false);
    }
}
