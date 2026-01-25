<?php

namespace App\Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class OptionalAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (config('core.auth_enabled')) {
            return $next($request);
        }

        return $next($request);
    }
}
