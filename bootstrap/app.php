<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request; // <-- PASTIKAN INI DI-IMPORT

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        
        // 1. MENGHENTIKAN LOOP (Middleware 'guest'):
        // Jika user sudah login dan mencoba mengakses route 'guest' (seperti /admin/login),
        // arahkan mereka ke dashboard (/admin/dashboard).
        $middleware->redirectGuestsTo(function (Request $request) {
            // Karena kita tahu dashboard Anda ada di /admin/dashboard
            return $request->expectsJson() ? null : '/admin/dashboard'; 
        });

        // 2. MENGARAHKAN USER BELUM LOGIN (Middleware 'auth'):
        // Jika user BELUM login dan mencoba mengakses route yang terproteksi (seperti /admin/dashboard),
        // arahkan mereka ke route login yang sudah dinamai (admin.login.form).
        $middleware->redirectTo(function (Request $request) {
            return route('admin.login.form'); 
        });

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();