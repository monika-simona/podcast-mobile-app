<?php

use Illuminate\Foundation\Application;
use App\Http\Middleware\Cors;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'auth:sanctum' => EnsureFrontendRequestsAreStateful::class,
            
        ]);
        // Globalni middleware
        $middleware->append(Cors::class,
    );

        // Middleware za grupu 'api'
        $middleware->appendToGroup('api', [
            Cors::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
