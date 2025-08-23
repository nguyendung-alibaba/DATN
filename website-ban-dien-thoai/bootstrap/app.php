<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        // events: __DIR__ . '/../routes/events.php',
        channels: __DIR__ . '/../routes/channels.php',
        commands: __DIR__ . '/../routes/console.php',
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

// ✅ Đăng ký Console Kernel thủ công
$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

return $app;
