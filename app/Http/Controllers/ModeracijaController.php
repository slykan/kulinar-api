<?php

namespace App\Http\Controllers;

use App\Mail\PrijavaSadrzajaMail;
use App\Models\Post;
use App\Models\PrijavaSadrzaja;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Sadržaj korisnika: prijava neprimjerenog recepta, blokiranje kuhara i odluka admina.
 * Admin (MAIL_ADMIN) dobije mail s potpisanim poveznicama „Sakrij recept” / „Odbaci prijavu”;
 * tri različite prijave sakriju recept odmah.
 */
class ModeracijaController extends Controller
{
    // POST /recept/{post}/prijavi (gost ili prijavljeni)
    public function prijavi(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->published, 404);
        $podaci = $request->validate([
            'razlog' => ['required', Rule::in(array_keys(PrijavaSadrzaja::RAZLOZI))],
            'poruka' => ['nullable', 'string', 'max:1000'],
            'web' => ['prohibited'],   // zamka za robote
        ]);

        $uid = $request->user()?->id;
        $vec = PrijavaSadrzaja::where('post_id', $post->id)->where('status', 'otvorena')
            ->where(fn ($q) => $uid ? $q->where('user_id', $uid) : $q->whereNull('user_id')->where('ip', $request->ip()))
            ->exists();
        if (! $vec) {
            $prijava = PrijavaSadrzaja::create([
                'post_id' => $post->id, 'user_id' => $uid, 'ip' => $request->ip(),
                'razlog' => $podaci['razlog'], 'poruka' => $podaci['poruka'] ?? null,
            ]);

            $razlicitih = PrijavaSadrzaja::where('post_id', $post->id)->where('status', 'otvorena')
                ->selectRaw('COUNT(DISTINCT COALESCE(user_id, ip)) AS n')->value('n');
            $sakriven = false;
            if ($razlicitih >= PrijavaSadrzaja::AUTOMATSKI_SAKRIJ && $post->user?->email !== 'urednistvo@kulinar.app') {
                $post->forceFill(['published' => false, 'skriven_prijavom' => true])->save();
                $sakriven = true;
            }

            if ($admin = config('mail.admin')) {
                try {
                    Mail::to($admin)->send(new PrijavaSadrzajaMail($prijava, $razlicitih, $sakriven));
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        }

        return back()->with('poruka', 'Hvala, prijava je zaprimljena. Pregledat ćemo recept najkasnije u 24 sata.');
    }

    // POST /kuhari/{user}/blokiraj — uključi/isključi
    public function blokiraj(Request $request, User $user): RedirectResponse
    {
        $ja = $request->user();
        abort_if($ja->id === $user->id, 422);

        if ($ja->blokirani()->whereKey($user->id)->exists()) {
            $ja->blokirani()->detach($user->id);
            $poruka = 'Kuhar '.$user->name.' više nije blokiran.';
        } else {
            $ja->blokirani()->attach($user->id);
            $poruka = 'Kuhar '.$user->name.' je blokiran: njegove recepte više ne vidiš. Odblokirati ga možeš u Moj Kulinar → Profil.';
        }

        return $request->boolean('na_profil')
            ? redirect()->route('moj-kulinar', ['tab' => 'profil'])->with('poruka', $poruka)
            : back()->with('poruka', $poruka);
    }

    /** Potpisane poveznice za mail adminu (vrijede 30 dana). */
    public static function poveznice(PrijavaSadrzaja $p): array
    {
        return collect(['sakrij', 'odbaci'])->mapWithKeys(fn ($a) => [
            $a => URL::temporarySignedRoute('moderacija', now()->addDays(30), ['prijava' => $p->id, 'akcija' => $a]),
        ])->all();
    }

    // GET /moderacija/{prijava}/{akcija} (potpisano): potvrda gumbom, da skeneri poveznica u mailu ništa ne pokrenu
    public function potvrda(PrijavaSadrzaja $prijava, string $akcija): View
    {
        return view('site.moderacija', ['prijava' => $prijava->load('post.user'), 'akcija' => $akcija, 'gotovo' => false]);
    }

    // POST /moderacija/{prijava}/{akcija} (potpisano)
    public function odluci(PrijavaSadrzaja $prijava, string $akcija): View
    {
        $post = $prijava->post;
        $otvorene = PrijavaSadrzaja::where('post_id', $post->id)->where('status', 'otvorena');
        if ($akcija === 'sakrij') {
            $post->forceFill(['published' => false, 'skriven_prijavom' => true])->save();
            $otvorene->update(['status' => 'sakriveno', 'rijeseno_at' => now()]);
        } else {
            $otvorene->update(['status' => 'odbacena', 'rijeseno_at' => now()]);
            // sakriven zbog prijava, a admin kaže da je u redu → vrati ga (autorov skriveni nacrt ostaje skriven)
            if ($post->skriven_prijavom) {
                $post->forceFill(['published' => true, 'skriven_prijavom' => false])->save();
            }
        }

        return view('site.moderacija', ['prijava' => $prijava->fresh()->load('post.user'), 'akcija' => $akcija, 'gotovo' => true]);
    }
}
