<?php

use App\Http\Middleware\Check;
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
        $middleware->web(append: [
        ]);
        $middleware->alias([
            'check' => Check::class,
            'checkDoc' => \App\Http\Middleware\CheckDoc::class,
            'checkHosp' => \App\Http\Middleware\CheckHosp::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

