<?php

namespace App\Providers;

use App\Jadwal\Jadwal;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Jadwal::class);
    }

    public function boot(): void
    {
        // Di belakang proxy, permintaan sampai ke PHP sebagai http. Tanpa ini alamat aset ikut http dan diblokir peramban.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Longgar, karena banyak pelanggan seluler memakai satu IP bersama. IP hanya dipakai sebagai kunci acak sementara.
        RateLimiter::for('catat', fn (Request $r) => Limit::perMinute(300)->by(sha1('c'.$r->ip())));
        RateLimiter::for('statistik', fn (Request $r) => Limit::perMinute(30)->by(sha1('s'.$r->ip())));
    }
}
