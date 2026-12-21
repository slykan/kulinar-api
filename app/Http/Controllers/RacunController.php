<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\MobileGoogleLogin;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\Response;

/**
 * Prijava, registracija, Google prijava (web i Android aplikacija) i zaboravljena lozinka.
 * Android aplikacija je WebView oko ovih stranica; Google prijava iz aplikacije ide preko preglednika
 * i jednokratnog koda (MobileGoogleLogin), isto kao u AgroLogu.
 */
class RacunController extends Controller
{
    public function prijava(Request $request): View
    {
        if ($request->filled('dalje') && str_starts_with((string) $request->query('dalje'), '/') && ! str_starts_with((string) $request->query('dalje'), '//')) {
            $request->session()->put('url.intended', url((string) $request->query('dalje')));
        }

        return view('site.racun.prijava');
    }

    public function prijaviSe(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [], ['email' => 'e-mail', 'password' => 'lozinka']);

        if (! Auth::attempt(['email' => $data['email'], 'password' => $data['password']], remember: true)) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Pogrešan e-mail ili lozinka. Ako si se registrirao Googleom, odaberi „Nastavi s Googleom”.']);
        }
        $request->session()->regenerate();

        return redirect()->intended(route('moj-kulinar'));
    }

    public function registracija(Request $request): View
    {
        $request->session()->put('registracija_od', time());

        return view('site.racun.registracija');
    }

    public function registrirajSe(Request $request): RedirectResponse
    {
        // zamka za robote: skriveno polje mora ostati prazno, a obrazac se ne šalje u prve 3 sekunde
        $od = (int) $request->session()->pull('registracija_od', 0);
        if ($request->filled('web_stranica') || ! $od || time() - $od < 3) {
            return redirect()->route('registracija')->withErrors(['email' => 'Registracija nije uspjela. Pričekaj nekoliko sekundi i pokušaj ponovno.']);
        }

        $data = $request->validate([
            'name' => 'required|string|max:80',
            'email' => 'required|email|max:190|unique:users,email',
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
            'uvjeti' => 'accepted',
        ], [
            'email.unique' => 'Već postoji račun s tim e-mailom. Prijavi se ili zatraži novu lozinku.',
            'uvjeti.accepted' => 'Potrebno je prihvatiti pravila privatnosti.',
        ], ['name' => 'ime', 'email' => 'e-mail', 'password' => 'lozinka']);

        $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password'])]);
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->route('moj-kulinar')->with('poruka', 'Dobro došao na Kulinar! Sad možeš objavljivati, ocjenjivati i spremati recepte.');
    }

    public function odjava(Request $request): RedirectResponse
    {
        // push token ove sesije (ovog mobitela) se briše, ostali uređaji ostaju prijavljeni
        \App\Models\MobilePushDevice::where('user_id', $request->user()->id)
            ->where('session_hash', hash('sha256', $request->session()->getId()))->delete();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    // ---- Google prijava ----

    /** Web: preusmjeri na Google. Callback je /api/auth/google/callback (adresa upisana u Google konzoli). */
    public function google(Request $request)
    {
        $request->session()->forget('mobile_google_browser_state');
        // povratak na stranicu s koje je pokrenuta prijava (npr. recept na kojem je gost kliknuo „Spremi”)
        $dalje = (string) $request->query('dalje');
        if ($dalje !== '' && str_starts_with($dalje, '/') && ! str_starts_with($dalje, '//')) {
            $request->session()->put('url.intended', url($dalje));
        }

        return Socialite::driver('google')->redirect();
    }

    /**
     * Zajednički callback. Stara Flutter aplikacija šalje state=mobile/web (stateless, token u URL-u) i ide u
     * Api\AuthController; sve ostalo je prijava u sesiju (web) ili predaja koda Android aplikaciji.
     */
    public function googleCallback(Request $request)
    {
        if (in_array($request->query('state'), ['mobile', 'web'], true)) {
            return app(Api\AuthController::class)->googleCallback($request);
        }

        $mobileState = $request->session()->pull('mobile_google_browser_state');
        $greska = fn (string $poruka) => $mobileState
            ? $this->mobilniKraj(null, null)
            : redirect()->route('prijava')->withErrors(['email' => $poruka]);

        if ($request->has('error')) {
            return $greska('Google prijava nije dovršena. Pokušaj ponovno.');
        }
        try {
            $g = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return $greska('Google prijava je istekla. Pokušaj ponovno.');
        }

        $user = User::where('google_id', $g->getId())->first()
            ?? User::where('email', $g->getEmail())->first();
        if ($user) {
            $user->forceFill(['google_id' => $g->getId(), 'avatar' => $user->avatar ?: $g->getAvatar(), 'email_verified_at' => $user->email_verified_at ?? now()])->save();
        } else {
            $user = User::create([
                'name' => $g->getName() ?: Str::before((string) $g->getEmail(), '@'),
                'email' => $g->getEmail(),
                'google_id' => $g->getId(),
                'avatar' => $g->getAvatar(),
                'email_verified_at' => now(),
            ]);
        }

        if ($mobileState) {
            return $this->mobilniKraj(MobileGoogleLogin::issue($user, $mobileState), $mobileState);
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended(route('moj-kulinar'));
    }

    /** Aplikacija (WebView): veže prijavu na ovu sesiju i otvara Google u vanjskom pregledniku. */
    public function mobilnoPripremi(Request $request): Response
    {
        $state = bin2hex(random_bytes(32));
        $request->session()->put('mobile_google_pending', ['state' => $state, 'expires_at' => now()->addMinutes(10)->timestamp]);
        $launch = URL::temporarySignedRoute('google.mobilno.pokreni', now()->addMinutes(10), ['state' => $state]);

        return response()->view('site.racun.mobilno-pripremi', compact('launch'))
            ->header('Cache-Control', 'no-store')->header('Referrer-Policy', 'no-referrer');
    }

    /** Preglednik: zapamti state aplikacije i kreni na Google. */
    public function mobilnoPokreni(Request $request)
    {
        $data = $request->validate(['state' => ['required', 'regex:/\A[a-f0-9]{64}\z/']]);
        $request->session()->put('mobile_google_browser_state', $data['state']);

        return Socialite::driver('google')->redirect();
    }

    /** Aplikacija: kod stiže u fragmentu (#code=…), stranica ga POST-om šalje u complete. */
    public function mobilnoPovratak(Request $request): Response
    {
        abort_unless($this->mobilnoNaCekanju($request), 419, 'Prijava je istekla. Ponovno odaberi Google prijavu.');

        return response()->view('site.racun.mobilno-povratak')
            ->header('Cache-Control', 'no-store')->header('Referrer-Policy', 'no-referrer');
    }

    public function mobilnoDovrsi(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'regex:/\A[a-f0-9]{64}\z/'],
            'state' => ['required', 'regex:/\A[a-f0-9]{64}\z/'],
        ]);
        $pending = $this->mobilnoNaCekanju($request);
        abort_unless($pending && hash_equals($pending['state'], $data['state']), 419, 'Ova prijava ne pripada aplikaciji koja ju je pokrenula.');
        $user = MobileGoogleLogin::redeem($data['code'], $data['state']);
        abort_unless($user, 419, 'Prijava je istekla ili je već iskorištena. Pokušaj ponovno.');

        $request->session()->forget(['mobile_google_pending', 'url.intended']);
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->route('moj-kulinar');
    }

    private function mobilnoNaCekanju(Request $request): ?array
    {
        $p = $request->session()->get('mobile_google_pending');

        return is_array($p) && ($p['expires_at'] ?? 0) > now()->timestamp && isset($p['state']) ? $p : null;
    }

    private function mobilniKraj(?string $code, ?string $state): Response
    {
        return response()->view('site.racun.mobilno-kraj', compact('code', 'state'))
            ->header('Cache-Control', 'no-store')->header('Referrer-Policy', 'no-referrer');
    }

    // ---- Zaboravljena lozinka ----

    public function lozinka(): View
    {
        return view('site.racun.lozinka');
    }

    public function posaljiLozinku(Request $request): RedirectResponse
    {
        $request->validate(['email' => 'required|email'], [], ['email' => 'e-mail']);
        Password::sendResetLink($request->only('email'));

        // isti odgovor postoji li račun ili ne, da se ne može provjeravati tko je registriran
        return back()->with('poruka', 'Ako postoji račun s tom adresom, poslali smo poveznicu za novu lozinku. Provjeri i neželjenu poštu.');
    }

    public function novaLozinka(Request $request, string $token): View
    {
        return view('site.racun.nova-lozinka', ['token' => $token, 'email' => (string) $request->query('email')]);
    }

    public function spremiLozinku(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ], [], ['email' => 'e-mail', 'password' => 'lozinka']);

        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function (User $user, string $password) {
            $user->forceFill(['password' => Hash::make($password), 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($user));
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('prijava')->with('poruka', 'Lozinka je promijenjena. Prijavi se novom lozinkom.')
            : back()->withInput($request->only('email'))->withErrors(['email' => 'Poveznica je istekla ili je već iskorištena. Zatraži novu.']);
    }
}
