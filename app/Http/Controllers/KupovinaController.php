<?php

namespace App\Http\Controllers;

use App\Models\Izracun;
use App\Models\PopisStavka;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Popis za kupnju i spremljeni izračuni kalkulatora (prijavljeni korisnik). */
class KupovinaController extends Controller
{
    private const MAX_STAVKI = 400;

    /** Sastojci recepta u popis (tekstovi kakve korisnik vidi, već preračunati za broj osoba). */
    public function dodajRecept(Request $request, Post $post): JsonResponse
    {
        $data = $request->validate([
            'stavke' => 'required|array|min:1|max:80',
            'stavke.*' => 'required|string|max:300',
            'osobe' => 'nullable|integer|min:1|max:500',
        ]);
        $user = $request->user();
        $naslov = mb_substr($post->title, 0, 160).(! empty($data['osobe']) ? ' · '.SiteController::osobe((int) $data['osobe'], true) : '');

        // isti recept dodan ponovno: zamijeni nekupljene stavke tog recepta (npr. drugi broj osoba)
        PopisStavka::where('user_id', $user->id)->where('post_id', $post->id)->where('kupljeno', false)->delete();
        if (PopisStavka::where('user_id', $user->id)->count() + count($data['stavke']) > self::MAX_STAVKI) {
            return response()->json(['poruka' => 'Popis je prepun. Očisti kupljene stavke pa pokušaj ponovno.'], 422);
        }
        foreach ($data['stavke'] as $t) {
            PopisStavka::create(['user_id' => $user->id, 'post_id' => $post->id, 'recept' => $naslov, 'tekst' => trim(preg_replace('/\s+/u', ' ', $t))]);
        }

        return response()->json(['poruka' => 'Sastojci su u popisu za kupnju ('.count($data['stavke']).').', 'url' => route('moj-kulinar', ['tab' => 'popis'])]);
    }

    /** Vlastita stavka (npr. „kruh”). */
    public function dodajStavku(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate(['tekst' => 'required|string|max:300']);
        $user = $request->user();
        if (PopisStavka::where('user_id', $user->id)->count() >= self::MAX_STAVKI) {
            return back()->withErrors(['tekst' => 'Popis je prepun. Očisti kupljene stavke.']);
        }
        $s = PopisStavka::create(['user_id' => $user->id, 'tekst' => trim($data['tekst'])]);

        return $request->wantsJson()
            ? response()->json(['id' => $s->id])
            : redirect()->route('moj-kulinar', ['tab' => 'popis']);
    }

    /** Kvačica: kupljeno / vrati na popis. */
    public function oznaci(Request $request, PopisStavka $stavka): JsonResponse
    {
        abort_unless($stavka->user_id === $request->user()->id, 404);
        $kupljeno = $request->boolean('kupljeno');
        $stavka->update(['kupljeno' => $kupljeno, 'kupljeno_at' => $kupljeno ? now() : null]);

        return response()->json(['kupljeno' => $kupljeno]);
    }

    public function obrisiStavku(Request $request, PopisStavka $stavka): JsonResponse
    {
        abort_unless($stavka->user_id === $request->user()->id, 404);
        $stavka->delete();

        return response()->json(['ok' => true]);
    }

    /** „Očisti kupljeno” ili „Obriši cijeli popis”. */
    public function ocisti(Request $request): RedirectResponse
    {
        $q = PopisStavka::where('user_id', $request->user()->id);
        if (! $request->boolean('sve')) {
            $q->where('kupljeno', true);
        }
        $q->delete();

        return redirect()->route('moj-kulinar', ['tab' => 'popis'])->with('poruka', $request->boolean('sve') ? 'Popis je obrisan.' : 'Kupljene stavke su obrisane.');
    }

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
