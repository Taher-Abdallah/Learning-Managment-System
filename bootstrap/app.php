<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Application;
use App\Http\Middleware\CheckRoleMiddleware;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
    $middleware->redirectGuestsTo(function () {

        if (request()->routeIs('admin.*')) {
            return route('admin.login');
        }

        return route('login');
    });
        $middleware->redirectUsersTo(function () {
        if (Auth::guard('admin')->check() )
            return route('admin.dashboard');
        else {
            return route('user.dashboard');
        }
        });

        $middleware->alias([
            'checkRole' => CheckRoleMiddleware::class
            ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
