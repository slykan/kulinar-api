<?php

namespace App\Http\Controllers;

use App\Support\Oglasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\RateLimiter;

class OglasController extends Controller
{
    /** Banner je stvarno bio vidljiv na ekranu (javlja preglednik). */
    public function prikaz(Request $request, string $oglas, string $mjesto): Response
    {
        abort_unless(Oglasi::mjestoPostoji($mjesto) && Oglasi::url($oglas) !== null, 404);
        if (! Oglasi::jeBot($request->userAgent()) && $this->smijeBrojati($request, 'prikaz', 60)) {
            Oglasi::zabiljezi($oglas, $mjesto, 'prikazi');
        }

        return response()->noContent();
    }

    /** Klik se broji i posjetitelj odmah ide dalje, i kad je brojanje ograničeno. */
    public function klik(Request $request, string $oglas, string $mjesto): RedirectResponse
    {
        $url = Oglasi::url($oglas);
        abort_unless(Oglasi::mjestoPostoji($mjesto) && $url !== null, 404);
        if (! Oglasi::jeBot($request->userAgent()) && $this->smijeBrojati($request, 'klik', 20)) {
            Oglasi::zabiljezi($oglas, $mjesto, 'klikovi');
        }

        return redirect()->to($url)->withHeaders(['X-Robots-Tag' => 'noindex']);
    }

    private function smijeBrojati(Request $request, string $vrsta, int $uMinuti): bool
    {
        $kljuc = 'oglas-'.$vrsta.':'.sha1((string) $request->ip());
        if (RateLimiter::tooManyAttempts($kljuc, $uMinuti)) {
            return false;
        }
        RateLimiter::hit($kljuc, 60);

        return true;
    }
}
