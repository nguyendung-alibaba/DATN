<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
        'check.guard' => \App\Http\Middleware\CheckGuardMiddleware::class,
        'role' => \App\Http\Middleware\RoleMiddleware::class, // nếu bạn dùng role
    ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
