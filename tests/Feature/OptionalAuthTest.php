<?php

namespace Tests\Feature;

use App\Modules\Core\Tests\CoreTestCase;
use Illuminate\Support\Facades\Route;

class OptionalAuthTest extends CoreTestCase
{
    public function test_optional_auth_middleware_alias_exists(): void
    {
        Route::middleware('optional.auth')->get('/_optional_auth_test', function () {
            return response()->json(['ok' => true]);
        });

        $response = $this->get('/_optional_auth_test');
        $response->assertStatus(200)->assertJson(['ok' => true]);
    }
}
