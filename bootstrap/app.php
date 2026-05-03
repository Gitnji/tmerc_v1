<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Per Group F (three-layer defense): role + active checks + term-lock
        $middleware->alias([
            'role'   => \App\Http\Middleware\EnsureRole::class,
            'active' => \App\Http\Middleware\EnsureUserActive::class,
        ]);

        // Per Group F section F.3 — production cookie security
        $middleware->web(append: [
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Custom error views per Group G — 403/404/419/500
        $exceptions->render(function (HttpException $e, $request) {
            $status = $e->getStatusCode();
            if (in_array($status, [403, 404, 419, 500], true)
                && view()->exists("errors.{$status}")) {
                return response()->view("errors.{$status}", [], $status);
            }
            return null;
        });
    })
    ->create();
