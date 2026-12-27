<?php

namespace App\Http\Middleware;

use App\Jadwal\SkripAwal;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;

class HeaderKeamanan
{
    public function handle(Request $request, Closure $next)
    {
        $respons = $next($request);
        $respons->headers->add([
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), geolocation=(), microphone=(), payment=()',
        ]);
        // Server dev Vite dan halaman galat debug memakai skrip sendiri.
        if (! Vite::isRunningHot() && ! (config('app.debug') && $respons->getStatusCode() >= 500)) {
            $respons->headers->set('Content-Security-Policy', implode('; ', [
                "default-src 'none'", "script-src 'self' ".SkripAwal::hash(), "style-src 'self'", "font-src 'self'",
                "img-src 'self' data:", "connect-src 'self'", "manifest-src 'self'", "worker-src 'self'", "base-uri 'none'",
                "form-action 'self'", "frame-ancestors 'none'",
            ]));
        }

        return $respons;
    }
}
