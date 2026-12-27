<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class KunciStatistik
{
    public function handle(Request $request, Closure $next)
    {
        $sandi = (string) config('statistik.sandi');
        if ($sandi === '') {
            abort_unless(app()->isLocal(), 404);
        } elseif (! hash_equals($sandi, (string) $request->getPassword())) {
            return response('Perlu kata sandi.', 401, ['WWW-Authenticate' => 'Basic realm="Statistik", charset="UTF-8"', 'Cache-Control' => 'no-store']);
        }

        return $next($request);
    }
}
