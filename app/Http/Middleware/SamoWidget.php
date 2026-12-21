<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Rute za Android widget nemaju CSRF token. Umjesto njega traže zaglavlje X-Kulinar-Widget:
 * obrazac ili slika s tuđe stranice ga ne može poslati, a fetch s tuđe stranice bi pao na CORS provjeri.
 */
class SamoWidget
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->header('X-Kulinar-Widget') === '1', 403);

        return $next($request);
    }
}
