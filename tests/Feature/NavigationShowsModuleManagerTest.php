<?php

namespace Tests\Feature;

use App\Modules\Core\Tests\CoreTestCase;

class NavigationShowsModuleManagerTest extends CoreTestCase
{
    public function test_home_shows_module_manager_card_when_enabled(): void
    {
        $this->withoutAuth();
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Module Manager', false);
    }
}
