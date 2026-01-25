<?php

namespace Tests\Feature;

use App\Modules\Core\Tests\CoreTestCase;
use App\Modules\Core\Support\ModuleManager;

class ModuleManagerTest extends CoreTestCase
{
    public function test_core_and_shell_discovery_and_enablement(): void
    {
        $mm = $this->app->make(ModuleManager::class);
        $all = $mm->all();
        $this->assertArrayHasKey('core', $all);
        $this->assertArrayHasKey('library-system-shell', $all);

        $this->assertTrue($mm->enabled('core'));
        $this->assertTrue($mm->enabled('library-system-shell'));
    }
}
