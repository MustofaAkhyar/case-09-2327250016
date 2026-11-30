<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Pengguna yang sudah login dan membuka halaman tamu (misalnya /login)
        // diarahkan ke route "dashboard", yang kemudian memilih tujuan sesuai peran.
        $middleware->redirectUsersTo(fn () => route('dashboard'));

        // Nama singkat middleware yang dipakai di routes/web.php
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
            'employee' => \App\Http\Middleware\EnsureUserIsEmployee::class,
            'approved' => \App\Http\Middleware\EnsureEmployeeIsApproved::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
