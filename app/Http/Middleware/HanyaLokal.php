<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class HanyaLokal
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless(app()->isLocal(), 404);

        return $next($request);
    }
}
