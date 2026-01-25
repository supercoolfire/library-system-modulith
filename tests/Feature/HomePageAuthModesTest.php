<?php

namespace Tests\Feature;

use App\Modules\Core\Tests\CoreTestCase;

class HomePageAuthModesTest extends CoreTestCase
{
    public function test_home_page_with_auth_enabled(): void
    {
        $this->withAuth();
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_home_page_with_auth_disabled(): void
    {
        $this->withoutAuth();
        $response = $this->get('/');
        $response->assertStatus(200);
    }
}
