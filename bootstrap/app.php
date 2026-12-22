<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(\App\Http\Middleware\TokenFromQuery::class);
        // Brojanje prikaza oglasa (samo zbirni brojač, ograničen po IP-u) ne treba sesiju ni CSRF token.
        $middleware->validateCsrfTokens(except: ['oglas/*', 'popis/widget/*', 'prijava/apple/povratak', 'prijava/apple/obavijesti']);   // Apple vraća POST s appleid.apple.com   // widget: SamoWidget traži zaglavlje X-Kulinar-Widget
        // jedan poziv: redirectUsersTo() bi zasebno poništio preusmjeravanje gostiju
        $middleware->redirectTo(guests: fn (\Illuminate\Http\Request $r) => route('prijava', ['dalje' => $r->getRequestUri()]), users: '/moj-kulinar');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
