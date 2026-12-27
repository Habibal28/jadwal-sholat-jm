<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AlquranAktif
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless(config('quran.aktif'), 404);

        return $next($request);
    }
}
