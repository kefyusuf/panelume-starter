<?php

declare(strict_types=1);

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: dirname(__DIR__).'/routes/web.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(function (): string {
            return '/'.trim(config('fastpanel.prefix', 'admin'), '/').'/login';
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {})
    ->create();
