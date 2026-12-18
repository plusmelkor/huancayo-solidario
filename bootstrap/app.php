<?php

use App\Http\Middleware\EnsureRol;
use App\Http\Middleware\SecurityHeaders;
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
        // Alias para restringir rutas por rol: ->middleware('rol:admin')
        $middleware->alias([
            'rol' => EnsureRol::class,
        ]);

        // Cabeceras de seguridad en todas las respuestas web
        $middleware->web(append: [
            SecurityHeaders::class,
        ]);

        // Usuarios no autenticados van al login; autenticados que entran al login van al inicio
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('inicio'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
