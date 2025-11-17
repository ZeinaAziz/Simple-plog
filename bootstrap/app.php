<?php

use Illuminate\Foundation\Application;
use App\Http\Middleware\V1\CheckBlockedIp;
use App\Http\Middleware\V1\SecurityHeaders;

use App\Http\Middleware\V1\CheckTokenExpiration;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // $middleware->alias('role', CheckRole::class);  
        $middleware->append(SecurityHeaders::class);  // append
        $middleware->prepend(CheckBlockedIp::class);
        $middleware->prependToGroup('api',CheckTokenExpiration::class);
    })
    ->withExceptions(require __DIR__ . '/../app/Exceptions/ExceptionHandler.php')->create();
