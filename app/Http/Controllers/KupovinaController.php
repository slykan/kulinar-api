<?php

namespace App\Http\Controllers;

use App\Mail\PopisPozivMail;
use App\Models\Izracun;
use App\Models\Popis;
use App\Models\PopisClan;
use App\Models\PopisStavka;
use App\Models\Post;
use App\Models\User;
use App\Support\MobilePush;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/** Popisi za kupnju (više popisa, dijeljenje s drugim korisnicima, push članovima, widget) i spremljeni izračuni kalkulatora. */
class KupovinaController extends Controller
{
    private const MAX_STAVKI = 400;

    private const MAX_POPISA = 20;

    // ---------- pomoćno ----------

    private function popis(Request $request, ?int $id = null): Popis
    {
        $id ??= $request->integer('popis') ?: null;
        $p = Popis::aktivni($request->user(), $id);
        abort_if($id && $p->id !== $id, 404);

        return $p;
    }

    private function stavka(Request $request, PopisStavka $stavka): Popis
    {
        $p = Popis::find($stavka->popis_id);
        abort_unless($p && $p->smije($request->user()), 404);

        return $p;
    }

    private function url(Popis $p): string
    {
        return route('moj-kulinar', ['tab' => 'popis', 'popis' => $p->id]);
    }

    /** Push ostalim članovima popisa (nakon odgovora, da korisnik ne čeka FCM); autoru samo tiho osvježi widget. */
    private function javi(Popis $p, User $tko, string $tekst): void
    {
        $this->osvjeziWidget($p, [$tko]);
        $primatelji = $p->korisnici()->where('id', '!=', $tko->id);
        if ($primatelji->isEmpty()) {
            return;
        }
        $ime = trim(strtok((string) $tko->name, ' ')) ?: 'Netko';
        $naslov = '🛒 '.$p->naziv;
        $url = $this->url($p);
        app()->terminating(function () use ($primatelji, $naslov, $tekst, $ime, $url, $p) {
            foreach ($primatelji as $u) {
                MobilePush::korisniku($u, $naslov, $tekst.' · '.$ime, $url, ['popis' => $p->id]);
            }
        });
    }

    /** Tiha poruka: widget popisa na mobitelima (bez obavijesti); bez popisa korisnika = svi članovi. */
    private function osvjeziWidget(Popis $p, ?array $korisnici = null): void
    {
        app()->terminating(fn () => MobilePush::osvjeziWidget($korisnici ?? $p->korisnici(), $p->id));
    }

    /** Tekst stavke: jedan red, ispravan UTF-8 (neispravni bajtovi se izbace). */
    private static function tekst(string $t): string
    {
        if (! mb_check_encoding($t, 'UTF-8')) {
            $t = mb_scrub($t, 'UTF-8');
        }

        return mb_substr(trim(preg_replace('/\s+/u', ' ', $t) ?? ''), 0, 300);
    }

    private function puno(Popis $p, int $dodaj): bool
    {
        return PopisStavka::where('popis_id', $p->id)->count() + $dodaj > self::MAX_STAVKI;
    }

    // ---------- stavke ----------

    /** Sastojci recepta u popis (tekstovi kakve korisnik vidi, već preračunati za broj osoba). */
    public function dodajRecept(Request $request, Post $post): JsonResponse
    {
        $data = $request->validate([
            'stavke' => 'required|array|min:1|max:80',
            'stavke.*' => 'required|string|max:300',
            'osobe' => 'nullable|integer|min:1|max:500',
        ]);
        $user = $request->user();
        $p = $this->popis($request);
        $naslov = mb_substr($post->title, 0, 160).(! empty($data['osobe']) ? ' · '.SiteController::osobe((int) $data['osobe'], true) : '');

        // isti recept dodan ponovno: zamijeni nekupljene stavke tog recepta (npr. drugi broj osoba)
        PopisStavka::where('popis_id', $p->id)->where('post_id', $post->id)->where('kupljeno', false)->delete();
        if ($this->puno($p, count($data['stavke']))) {
            return response()->json(['poruka' => 'Popis je prepun. Očisti kupljene stavke pa pokušaj ponovno.'], 422);
        }
        foreach ($data['stavke'] as $t) {
            PopisStavka::create(['user_id' => $user->id, 'popis_id' => $p->id, 'post_id' => $post->id, 'recept' => $naslov, 'tekst' => self::tekst($t)]);
        }
        $this->javi($p, $user, 'Dodano '.count($data['stavke']).' sastojaka: '.$post->title);

        return response()->json(['poruka' => 'Sastojci su u popisu „'.$p->naziv.'” ('.count($data['stavke']).').', 'url' => $this->url($p)]);
    }

    /** Vlastita stavka (npr. „kruh”). */
    public function dodajStavku(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate(['tekst' => 'required|string|max:300'] + self::PRAVILA_ROKA);
        $user = $request->user();
        $p = $this->popis($request);
        if ($this->puno($p, 1)) {
            return $request->wantsJson()
                ? response()->json(['poruka' => 'Popis je prepun. Očisti kupljene stavke.'], 422)
                : back()->withErrors(['tekst' => 'Popis je prepun. Očisti kupljene stavke.']);
        }
        $s = PopisStavka::create(['user_id' => $user->id, 'popis_id' => $p->id, 'tekst' => self::tekst($data['tekst'])] + self::rokIz($data));
        $this->javi($p, $user, 'Dodano: '.$s->tekst.(($r = $s->rok()) ? ' ('.$r['tekst'].')' : ''));

        return $request->wantsJson()
            ? response()->json(['id' => $s->id])
            : redirect()->to($this->url($p).'#dodaj');
    }

    /** Kvačica: kupljeno / vrati na popis. */
    public function oznaci(Request $request, PopisStavka $stavka): JsonResponse
    {
        $p = $this->stavka($request, $stavka);
        $kupljeno = $request->boolean('kupljeno');
        if ($stavka->kupljeno !== $kupljeno) {
            $stavka->update(['kupljeno' => $kupljeno, 'kupljeno_at' => $kupljeno ? now() : null, 'kupio_id' => $kupljeno ? $request->user()->id : null]);
            $this->javi($p, $request->user(), ($kupljeno ? 'Kupljeno: ' : 'Vraćeno na popis: ').$stavka->tekst);
        }

        return response()->json(['kupljeno' => $kupljeno]);
    }

    /** Rok stavke: datum (Y-m-d) i po želji sat (H:i); bez datuma rok se briše. */
    private const PRAVILA_ROKA = [
        'rok_datum' => 'nullable|date_format:Y-m-d|after:2000-01-01|before:2100-01-01',
        'rok_vrijeme' => 'nullable|date_format:H:i',
    ];

    /** @return array{rok_datum: ?string, rok_vrijeme: ?string} */
    private static function rokIz(array $data): array
    {
        $datum = $data['rok_datum'] ?? null;

        return ['rok_datum' => $datum ?: null, 'rok_vrijeme' => $datum && ! empty($data['rok_vrijeme']) ? $data['rok_vrijeme'] : null];
    }

    /** Promjena ili brisanje roka postojeće stavke. */
    public function rok(Request $request, PopisStavka $stavka): JsonResponse
    {
        $this->osvjeziWidget($this->stavka($request, $stavka));
        $stavka->update(self::rokIz($request->validate(self::PRAVILA_ROKA)) + ['podsjetnik_at' => null]);

        return response()->json(['rok' => $stavka->rok()]);
    }

    public function obrisiStavku(Request $request, PopisStavka $stavka): JsonResponse
    {
        $this->osvjeziWidget($this->stavka($request, $stavka));
        $stavka->delete();

        return response()->json(['ok' => true]);
    }

    /** „Očisti kupljeno” ili „Obriši sve stavke”. */
    public function ocisti(Request $request): RedirectResponse
    {
        $p = $this->popis($request);
        $q = PopisStavka::where('popis_id', $p->id);
        if (! $request->boolean('sve')) {
            $q->where('kupljeno', true);
        }
        $q->delete();
        $this->osvjeziWidget($p);

        return redirect()->to($this->url($p))->with('poruka', $request->boolean('sve') ? 'Sve stavke su obrisane.' : 'Kupljene stavke su obrisane.');
    }

    // ---------- popisi ----------

    public function noviPopis(Request $request): RedirectResponse
    {
        $data = $request->validate(['naziv' => 'required|string|max:80'], [], ['naziv' => 'naziv popisa']);
        $user = $request->user();
        if (Popis::where('user_id', $user->id)->count() >= self::MAX_POPISA) {
            return back()->withErrors(['naziv' => 'Možeš imati najviše '.self::MAX_POPISA.' popisa.']);
        }
        $p = Popis::create(['user_id' => $user->id, 'naziv' => trim($data['naziv'])]);
        $user->forceFill(['zadnji_popis_id' => $p->id])->saveQuietly();

        return redirect()->to($this->url($p))->with('poruka', 'Popis „'.$p->naziv.'” je napravljen.');
    }

    public function preimenuj(Request $request, Popis $popis): RedirectResponse
    {
        abort_unless($popis->smije($request->user()), 404);
        $data = $request->validate(['naziv' => 'required|string|max:80'], [], ['naziv' => 'naziv popisa']);
        $popis->update(['naziv' => trim($data['naziv'])]);

        return redirect()->to($this->url($popis))->with('poruka', 'Popis je preimenovan.');
    }

    /** Vlasnik briše popis; član ga samo napušta. */
    public function obrisiPopis(Request $request, Popis $popis): RedirectResponse
    {
        $user = $request->user();
        abort_unless($popis->smije($user), 404);
        if ($popis->user_id === $user->id) {
            $naziv = $popis->naziv;
            $popis->delete();
            $poruka = 'Popis „'.$naziv.'” je obrisan.';
        } else {
            PopisClan::where('popis_id', $popis->id)->where('user_id', $user->id)->delete();
            $poruka = 'Više ne pratiš popis „'.$popis->naziv.'”.';
        }
        $user->forceFill(['zadnji_popis_id' => null])->saveQuietly();

        return redirect()->route('moj-kulinar', ['tab' => 'popis'])->with('poruka', $poruka);
    }

    /** Podijeli popis s osobom po e-mailu: ako ima račun, odmah ga vidi; ako nema, dobije poziv na e-mail. */
    public function podijeli(Request $request, Popis $popis): RedirectResponse
    {
        $user = $request->user();
        abort_unless($popis->user_id === $user->id, 404);
        $data = $request->validate(['email' => 'required|email|max:190'], [], ['email' => 'e-mail']);
        $email = mb_strtolower(trim($data['email']));
        if ($email === mb_strtolower($user->email)) {
            return back()->withErrors(['email' => 'To je tvoj e-mail. Upiši e-mail osobe s kojom dijeliš popis.']);
        }
        if ($popis->clanovi()->count() >= 10) {
            return back()->withErrors(['email' => 'Popis se može podijeliti s najviše 10 osoba.']);
        }
        if ($popis->clanovi()->where('email', $email)->exists()) {
            return back()->with('poruka', 'Popis je već podijeljen s '.$email.'.');
        }
        $drugi = User::whereRaw('LOWER(email) = ?', [$email])->first();
        PopisClan::create(['popis_id' => $popis->id, 'user_id' => $drugi?->id, 'email' => $email]);
        $ime = trim(strtok((string) $user->name, ' ')) ?: $user->name;

        if ($drugi) {
            $url = $this->url($popis);
            app()->terminating(fn () => MobilePush::korisniku($drugi, '🛒 Novi zajednički popis', $ime.' dijeli s tobom popis „'.$popis->naziv.'”', $url, ['popis' => $popis->id]));
        }
        try {
            Mail::to($email)->send(new PopisPozivMail($user, $popis, (bool) $drugi));
        } catch (\Throwable $e) {
            Log::warning('Poziv na popis nije poslan', ['error_type' => $e::class]);
        }

        return back()->with('poruka', $drugi
            ? 'Popis je podijeljen. '.$drugi->name.' ga već vidi.'
            : 'Poziv je poslan na '.$email.'. Popis će se pojaviti čim se ta osoba registrira tim e-mailom.');
    }

    /** Vlasnik makne člana (ili poziv). */
    public function makniClana(Request $request, Popis $popis, PopisClan $clan): RedirectResponse
    {
        abort_unless($popis->user_id === $request->user()->id && $clan->popis_id === $popis->id, 404);
        $clan->delete();

        return redirect()->to($this->url($popis))->with('poruka', 'Dijeljenje s '.$clan->email.' je maknuto.');
    }

    // ---------- widget (Android) ----------

    /** Podaci za widget: popisi i nekupljene stavke odabranog popisa. */
    public function widget(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['prijavljen' => false]);
        }
        $svi = Popis::zaKorisnika($user);
        $id = $request->integer('popis') ?: null;
        $p = ($id ? $svi->firstWhere('id', $id) : null) ?? Popis::aktivni($user);

        return response()->json([
            'prijavljen' => true,
            'popisi' => $svi->map(fn ($x) => ['id' => $x->id, 'naziv' => $x->naziv, 'dijeljen' => $x->user_id !== $user->id || $x->clanovi()->exists()])->values(),
            'popis' => ['id' => $p->id, 'naziv' => $p->naziv, 'url' => $this->url($p)],
            'stavke' => PopisStavka::where('popis_id', $p->id)->where('kupljeno', false)->poRoku()->limit(150)->get(['id', 'tekst', 'rok_datum', 'rok_vrijeme'])
                // datum (Y-m-d) i sat (H:i) za kalendar u widgetu; rok/rok_stanje za prikaz popisa
                ->map(fn (PopisStavka $s) => ['id' => $s->id, 'tekst' => $s->tekst] + (($r = $s->rok()) ? ['rok' => $r['tekst'], 'rok_stanje' => $r['stanje'], 'datum' => $s->rok_datum->format('Y-m-d'), 'sat' => $s->sat()] : [])),
        ], 200, [], JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE);
    }

    // ---------- izračuni ----------

    public function spremiIzracun(Request $request): JsonResponse
    {
        $data = $request->validate([
            'slug' => 'required|string|max:60',
            'naziv' => 'nullable|string|max:120',
            'vrijednosti' => 'required|array|max:60',
            'vrijednosti.*' => 'nullable|string|max:60',
        ]);
        abort_unless(isset(SiteController::KALKULATORI[$data['slug']]), 404);
        $user = $request->user();
        if (Izracun::where('user_id', $user->id)->count() >= 200) {
            return response()->json(['poruka' => 'Imaš previše spremljenih izračuna. Obriši neke u Moj Kulinar.'], 422);
        }
        $naziv = trim((string) ($data['naziv'] ?? '')) ?: SiteController::KALKULATORI[$data['slug']]['naziv'].' · '.now()->format('d.m.Y.');
        $i = Izracun::create(['user_id' => $user->id, 'slug' => $data['slug'], 'naziv' => $naziv, 'vrijednosti' => $data['vrijednosti']]);

        return response()->json(['poruka' => 'Izračun je spremljen. Nađeš ga u Moj Kulinar → Izračuni.', 'id' => $i->id]);
    }

    public function izracun(Request $request, Izracun $izracun): JsonResponse
    {
        abort_unless($izracun->user_id === $request->user()->id, 404);

        return response()->json(['slug' => $izracun->slug, 'naziv' => $izracun->naziv, 'vrijednosti' => $izracun->vrijednosti]);
    }

    public function obrisiIzracun(Request $request, Izracun $izracun): RedirectResponse
    {
        abort_unless($izracun->user_id === $request->user()->id, 404);
        $izracun->delete();

        return redirect()->route('moj-kulinar', ['tab' => 'izracuni'])->with('poruka', 'Izračun je obrisan.');
    }
}
