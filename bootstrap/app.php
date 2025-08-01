<?php

use App\Http\Middleware\IsRevisor;
use App\Http\Middleware\SetLocaleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Middleware globale applicato a tutte le rotte web
        $middleware->web(append: [
            SetLocaleMiddleware::class,
        ]);

        // Alias per middleware da usare nelle rotte
        $middleware->alias([
            'isRevisor' => IsRevisor::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Gestione personalizzata delle eccezioni, se necessaria
    })
    ->create();
