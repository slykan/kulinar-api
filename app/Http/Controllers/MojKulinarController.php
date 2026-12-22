<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Izracun;
use App\Models\MobilePushDevice;
use App\Models\Popis;
use App\Models\PopisStavka;
use App\Models\Post;
use App\Models\Rating;
use App\Support\MobilePush;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

/** Prijavljeni korisnik: moji i spremljeni recepti, profil, objava/uređivanje recepata, ocjene i spremanje. */
class MojKulinarController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('site.racun.moj-kulinar', [
            'user' => $user,
            'moji' => $user->posts()->with('user')->latest()->get(),
            'spremljeni' => $user->bookmarkedPosts()->with('user')->where('published', true)->latest('bookmarks.created_at')->get(),
            'popisi' => $popisi = Popis::zaKorisnika($user),
            'aktivniPopis' => $aktivni = Popis::aktivni($user, $request->integer('popis') ?: null),
            'popis' => PopisStavka::with('dodao:id,name', 'post:id,slug')->where('popis_id', $aktivni->id)->poRoku()->get(),
            'clanovi' => $aktivni->clanovi()->with('user:id,name')->orderBy('id')->get(),
            'izracuni' => Izracun::where('user_id', $user->id)->latest()->get(),
            'tab' => in_array($request->query('tab'), ['moji', 'spremljeni', 'popis', 'izracuni', 'profil'], true) ? $request->query('tab') : 'moji',
        ]);
    }

    public function spremiProfil(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:80',
            'email' => 'required|email|max:190|unique:users,email,'.$user->id,
            'avatar' => 'nullable|image|max:4096',
            'password' => ['nullable', 'confirmed', PasswordRule::min(8)],
            'push_obavijesti' => 'nullable|boolean',
        ], [], ['name' => 'ime', 'email' => 'e-mail', 'avatar' => 'slika', 'password' => 'nova lozinka']);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->push_obavijesti = $request->boolean('push_obavijesti');
        if (! $user->push_obavijesti) {
            MobilePushDevice::where('user_id', $user->id)->delete();
        }
        if ($request->hasFile('avatar')) {
            $user->avatar = url('/storage/'.$request->file('avatar')->store('avatars', 'public'));
        }
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        return redirect()->route('moj-kulinar', ['tab' => 'profil'])->with('poruka', 'Profil je spremljen.');
    }

    public function obrisiRacun(Request $request): RedirectResponse
    {
        if (! in_array(mb_strtoupper(trim((string) $request->input('potvrda'))), ['OBRIŠI', 'OBRISI'], true)) {
            return back()->withErrors(['potvrda' => 'Za brisanje računa upiši riječ OBRIŠI.']);
        }
        $user = $request->user();
        foreach ($user->posts as $p) {
            if ($p->image) {
                Storage::disk('public')->delete($p->image);
            }
        }
        $user->posts()->delete();
        Bookmark::where('user_id', $user->id)->delete();
        Rating::where('user_id', $user->id)->delete();
        $user->tokens()->delete();
        \App\Support\AppleLogin::revoke($user);   // Apple traži opoziv Sign in with Apple pri brisanju računa
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('poruka', 'Račun i tvoji recepti su obrisani.');
    }

    // ---- Recepti ----

    public function novi(): View
    {
        return view('site.racun.recept-forma', ['post' => new Post(['servings' => 4])]);
    }

    public function uredi(Request $request, Post $post): View
    {
        $this->vlasnik($request, $post);

        return view('site.racun.recept-forma', ['post' => $post]);
    }

    public function spremi(Request $request, ?Post $post = null): RedirectResponse
    {
        if ($post?->exists) {
            $this->vlasnik($request, $post);
        }
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'excerpt' => 'nullable|string|max:500',
            'servings' => 'nullable|integer|min:1|max:999',
            'kol' => 'array', 'kol.*' => 'nullable|string|max:20',
            'jed' => 'array', 'jed.*' => 'nullable|string|max:20',
            'sas' => 'array', 'sas.*' => 'nullable|string|max:120',
            'content' => 'required|string|max:20000',
            'image' => 'nullable|image|max:8192',
            'makni_sliku' => 'nullable|boolean',
        ], [], ['title' => 'naziv recepta', 'excerpt' => 'kratki opis', 'servings' => 'broj osoba', 'content' => 'priprema', 'image' => 'slika']);

        $sastojci = [];
        foreach ($data['sas'] ?? [] as $i => $naziv) {
            if (trim((string) $naziv) === '') {
                continue;
            }
            $sastojci[] = ['quantity' => trim((string) ($data['kol'][$i] ?? '')), 'unit' => trim((string) ($data['jed'][$i] ?? '')), 'name' => trim((string) $naziv)];
        }

        $post ??= new Post(['user_id' => $request->user()->id, 'published' => true, 'published_at' => now()]);
        if (! $post->exists) {
            $post->user_id = $request->user()->id;
        }
        if ($post->title !== $data['title'] || ! $post->slug) {
            $post->slug = $this->slug($data['title'], $post->id);
        }
        $post->fill([
            'title' => $data['title'],
            'excerpt' => $data['excerpt'] ?? null,
            'servings' => $data['servings'] ?? null,
            'ingredients' => $sastojci ?: null,
            'content' => $data['content'],
        ]);

        if ($request->hasFile('image') || $request->boolean('makni_sliku')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $post->image = $request->hasFile('image') ? $request->file('image')->store('posts', 'public') : null;
        }
        $post->save();

        return redirect()->route('recept', $post->slug)->with('poruka', 'Recept je spremljen i objavljen.');
    }

    public function obrisi(Request $request, Post $post): RedirectResponse
    {
        $this->vlasnik($request, $post);
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        Bookmark::where('post_id', $post->id)->delete();
        Rating::where('post_id', $post->id)->delete();
        $post->delete();

        return redirect()->route('moj-kulinar')->with('poruka', 'Recept je obrisan.');
    }

    // ---- Ocjena i spremanje ----

    public function ocijeni(Request $request, Post $post): RedirectResponse|JsonResponse
    {
        $data = $request->validate(['ocjena' => 'required|integer|min:1|max:5']);
        $r = Rating::updateOrCreate(['user_id' => $request->user()->id, 'post_id' => $post->id], ['rating' => $data['ocjena']]);
        if ($r->wasRecentlyCreated && $post->user_id !== $request->user()->id && $post->user) {
            MobilePush::korisniku($post->user, 'Nova ocjena '.str_repeat('★', $data['ocjena']),
                $request->user()->name.' je ocijenio tvoj recept „'.$post->title.'”.', route('recept', $post->slug));
        }

        if ($request->wantsJson()) {
            return response()->json(['ocjena' => (int) $data['ocjena'], 'poruka' => 'Hvala na ocjeni!']);
        }

        return redirect()->to(route('recept', $post->slug).'#ocjena')->with('poruka', 'Hvala na ocjeni!');
    }

    public function ocijeniKalkulator(Request $request, string $slug): RedirectResponse|JsonResponse
    {
        abort_unless(isset(SiteController::KALKULATORI[$slug]), 404);
        $data = $request->validate(['ocjena' => 'required|integer|min:1|max:5']);
        DB::table('kalkulator_ocjene')->updateOrInsert(
            ['slug' => $slug, 'user_id' => $request->user()->id],
            ['ocjena' => $data['ocjena'], 'updated_at' => now(), 'created_at' => now()],
        );

        if ($request->wantsJson()) {
            return response()->json(['ocjena' => (int) $data['ocjena'], 'poruka' => 'Hvala na ocjeni!']);
        }

        return redirect()->to(route('kalkulator', $slug).'#ocjena')->with('poruka', 'Hvala na ocjeni!');
    }

    public function spremiRecept(Request $request, Post $post): RedirectResponse|JsonResponse
    {
        $b = Bookmark::where('user_id', $request->user()->id)->where('post_id', $post->id)->first();
        $b ? $b->delete() : Bookmark::create(['user_id' => $request->user()->id, 'post_id' => $post->id]);
        if (! $b && $post->user_id !== $request->user()->id && $post->user) {
            MobilePush::korisniku($post->user, 'Tvoj recept je spremljen',
                $request->user()->name.' je spremio tvoj recept „'.$post->title.'”.', route('recept', $post->slug));
        }

        $poruka = $b ? 'Recept je maknut iz spremljenih.' : 'Recept je spremljen. Nađeš ga u Moj Kulinar → Spremljeni.';
        if ($request->wantsJson()) {
            return response()->json(['spremljen' => ! $b, 'poruka' => $poruka]);
        }

        return redirect()->to(route('recept', $post->slug).'#ocjena')->with('poruka', $b ? 'Recept je maknut iz spremljenih.' : 'Recept je spremljen. Nađeš ga u Moj Kulinar → Spremljeni.');
    }

    private function vlasnik(Request $request, Post $post): void
    {
        abort_unless($post->user_id === $request->user()->id, 403, 'Ovaj recept nije tvoj.');
    }

    private function slug(string $naslov, ?int $osim): string
    {
        $base = Str::slug($naslov) ?: 'recept';
        $slug = $base;
        $i = 2;
        while (Post::where('slug', $slug)->when($osim, fn ($q) => $q->where('id', '!=', $osim))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
