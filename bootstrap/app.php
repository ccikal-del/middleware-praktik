<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))

    // ✅ ROUTING
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )

    // ✅ MIDDLEWARE REGISTER
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->alias([
            'role' => \App\Http\Middleware\RoleCheck::class, // cek role admin/user
            'age'  => \App\Http\Middleware\AgeCheck::class,  // cek umur >= 17
            'cors' => \App\Http\Middleware\Cors::class,      // cors API
        ]);

    })

    // ✅ EXCEPTION HANDLER
    ->withExceptions(function (Exceptions $exceptions): void {
        // bisa kosong
    })

    // ✅ CREATE APP (HARUS PALING AKHIR)
    ->create();
