<?php

namespace App\Modules\ModuleManager\Tests;

use App\Modules\Core\Tests\CoreTestCase;

class ModuleManagerWebTest extends CoreTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->setAuthEnabled(false);
    }

    public function test_can_load_module_manager_page()
    {
        $response = $this->get('/module-manager');
        
        $response->assertStatus(200);
        $response->assertSee('module-manager-root');
    }
}
