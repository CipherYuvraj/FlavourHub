<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register custom middleware aliases
        $middleware->alias([
            'admin'   => \App\Http\Middleware\AdminMiddleware::class,
            'banned'  => \App\Http\Middleware\CheckBanned::class,
        ]);

        // Apply CheckBanned to every web request so banned users are
        // blocked no matter which page they try to access.
        $middleware->appendToGroup('web', \App\Http\Middleware\CheckBanned::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
