<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        // Rutas web (todas las páginas de la aplicación).
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        // Ruta de salud que usa Render para saber si la app responde.
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Render termina TLS en su proxy y reenvía la petición por HTTP; confiar en sus
        // cabeceras X-Forwarded-* permite a Laravel detectar el esquema HTTPS y el host reales.
        $middleware->trustProxies(at: '*');

        // Middleware de Inertia en todas las rutas web (props compartidas y versión de assets).
        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Los errores se devuelven como JSON solo en peticiones API o que esperan JSON.
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
