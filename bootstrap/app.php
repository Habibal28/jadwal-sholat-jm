<?php

use App\Http\Middleware\HeaderKeamanan;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        then: fn () => Route::group([], __DIR__.'/../routes/web.php'),
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(HeaderKeamanan::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
