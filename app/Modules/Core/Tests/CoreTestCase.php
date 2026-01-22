<?php

namespace App\Modules\Core\Tests;

use Tests\TestCase;

abstract class CoreTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function setAuthEnabled($enabled)
    {
        config(['core.auth_enabled' => $enabled]);
    }
}
