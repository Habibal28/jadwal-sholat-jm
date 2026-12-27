<?php

namespace App\Providers;

use App\Jadwal\Jadwal;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Jadwal::class);
    }
}
