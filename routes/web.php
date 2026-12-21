<?php

use App\Http\Controllers\MojKulinarController;
use App\Http\Controllers\RacunController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// Javni, server-rendered dio sajta (SEO / AdSense). Flutter web aplikacija je na /app.
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/recepti', [SiteController::class, 'recepti'])->name('recepti');
Route::get('/recepti/{oznaka}', [SiteController::class, 'popis'])->whereIn('oznaka', ['ispod-500-kcal', 'fitness', 'zdravi-obroci'])->name('recepti.popis');
Route::get('/recepti/{slug}', [SiteController::class, 'recept'])->name('recept');
Route::get('/kuhari/{kljuc}', [SiteController::class, 'kuhar'])->where('kljuc', '[0-9]+(-[a-z0-9-]*)?')->name('kuhar');
Route::get('/kalkulatori', [SiteController::class, 'kalkulatori'])->name('kalkulatori');
Route::get('/kalkulatori/{slug}', [SiteController::class, 'kalkulator'])->name('kalkulator');
Route::get('/kolinje', [SiteController::class, 'kolinje'])->name('kolinje');
Route::get('/tablica-kalorija', [SiteController::class, 'kalorije'])->name('kalorije');
Route::get('/vodici', [SiteController::class, 'vodiciIndex'])->name('vodici');
Route::get('/vodici/{slug}', [SiteController::class, 'vodic'])->name('vodic');
Route::view('/o-nama', 'site.o-nama')->name('o-nama');
Route::view('/kontakt', 'site.kontakt')->name('kontakt');
Route::view('/privatnost', 'site.privatnost')->name('privatnost');
Route::view('/oglasavanje', 'site.oglasavanje')->name('oglasavanje');
Route::post('/oglas/{oglas}/{mjesto}/prikaz', [\App\Http\Controllers\OglasController::class, 'prikaz'])->where('oglas', '[a-z0-9-]+')->name('oglas.prikaz');
Route::get('/oglas/{oglas}/{mjesto}/klik', [\App\Http\Controllers\OglasController::class, 'klik'])->where('oglas', '[a-z0-9-]+')->name('oglas.klik');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');

// Račun: prijava, registracija, Google (web + Android aplikacija), nova lozinka
Route::middleware('guest')->group(function () {
    Route::get('/prijava', [RacunController::class, 'prijava'])->name('prijava');
    Route::post('/prijava', [RacunController::class, 'prijaviSe'])->middleware('throttle:10,1');
    Route::get('/registracija', [RacunController::class, 'registracija'])->name('registracija');
    Route::post('/registracija', [RacunController::class, 'registrirajSe'])->middleware('throttle:5,1');
    Route::get('/lozinka', [RacunController::class, 'lozinka'])->name('lozinka');
    Route::post('/lozinka', [RacunController::class, 'posaljiLozinku'])->middleware('throttle:5,1');
    Route::get('/lozinka/nova/{token}', [RacunController::class, 'novaLozinka'])->name('lozinka.nova');
    Route::post('/lozinka/nova', [RacunController::class, 'spremiLozinku'])->name('lozinka.spremi');
});
Route::post('/odjava', [RacunController::class, 'odjava'])->middleware('auth')->name('odjava');
Route::middleware('throttle:20,1')->group(function () {
    Route::get('/prijava/google', [RacunController::class, 'google'])->name('google');
    // adresa upisana u Google konzoli; stara Flutter aplikacija (state=mobile/web) ide u Api\AuthController
    Route::get('/api/auth/google/callback', [RacunController::class, 'googleCallback']);
    Route::get('/prijava/google/mobilno', [RacunController::class, 'mobilnoPripremi'])->name('google.mobilno');
    Route::get('/prijava/google/mobilno/pokreni', [RacunController::class, 'mobilnoPokreni'])->middleware('signed')->name('google.mobilno.pokreni');
    Route::get('/prijava/google/mobilno/povratak', [RacunController::class, 'mobilnoPovratak'])->name('google.mobilno.povratak');
    Route::post('/prijava/google/mobilno/dovrsi', [RacunController::class, 'mobilnoDovrsi'])->name('google.mobilno.dovrsi');
});

// Moj Kulinar (prijavljeni korisnik)
Route::middleware('auth')->group(function () {
    Route::get('/moj-kulinar', [MojKulinarController::class, 'index'])->name('moj-kulinar');
    Route::post('/moj-kulinar/profil', [MojKulinarController::class, 'spremiProfil'])->name('profil.spremi');
    Route::post('/moj-kulinar/obrisi-racun', [MojKulinarController::class, 'obrisiRacun'])->name('racun.obrisi');
    Route::get('/moj-kulinar/novi-recept', [MojKulinarController::class, 'novi'])->name('recept.novi');
    Route::post('/moj-kulinar/novi-recept', [MojKulinarController::class, 'spremi'])->name('recept.spremi')->middleware('throttle:20,1');
    Route::get('/moj-kulinar/recept/{post}', [MojKulinarController::class, 'uredi'])->whereNumber('post')->name('recept.uredi');
    Route::post('/moj-kulinar/recept/{post}', [MojKulinarController::class, 'spremi'])->whereNumber('post')->name('recept.azuriraj');
    Route::post('/moj-kulinar/recept/{post}/obrisi', [MojKulinarController::class, 'obrisi'])->whereNumber('post')->name('recept.obrisi');
    Route::post('/recept/{post}/ocjena', [MojKulinarController::class, 'ocijeni'])->whereNumber('post')->name('recept.ocijeni');
    Route::post('/kalkulatori/{slug}/ocjena', [MojKulinarController::class, 'ocijeniKalkulator'])->middleware('throttle:30,1')->name('kalkulator.ocijeni');
    Route::post('/push/mobile/device', [\App\Http\Controllers\MobilePushController::class, 'register'])->middleware('throttle:30,1')->name('push.mobile.register');
    Route::post('/push/mobile/test', [\App\Http\Controllers\MobilePushController::class, 'test'])->middleware('throttle:5,1')->name('push.mobile.test');
    Route::post('/recept/{post}/spremi', [MojKulinarController::class, 'spremiRecept'])->whereNumber('post')->name('recept.spremljen');

    // popis za kupnju i spremljeni izračuni kalkulatora
    Route::middleware('throttle:60,1')->group(function () {
        Route::post('/popis/recept/{post}', [\App\Http\Controllers\KupovinaController::class, 'dodajRecept'])->whereNumber('post')->name('popis.recept');
        Route::post('/popis', [\App\Http\Controllers\KupovinaController::class, 'dodajStavku'])->name('popis.dodaj');
        Route::post('/popis/{stavka}/oznaci', [\App\Http\Controllers\KupovinaController::class, 'oznaci'])->whereNumber('stavka')->name('popis.oznaci');
        Route::post('/popis/{stavka}/obrisi', [\App\Http\Controllers\KupovinaController::class, 'obrisiStavku'])->whereNumber('stavka')->name('popis.obrisi');
        Route::post('/popis/ocisti', [\App\Http\Controllers\KupovinaController::class, 'ocisti'])->name('popis.ocisti');
        Route::post('/popisi', [\App\Http\Controllers\KupovinaController::class, 'noviPopis'])->name('popis.novi');
        Route::post('/popisi/{popis}/preimenuj', [\App\Http\Controllers\KupovinaController::class, 'preimenuj'])->whereNumber('popis')->name('popis.preimenuj');
        Route::post('/popisi/{popis}/obrisi', [\App\Http\Controllers\KupovinaController::class, 'obrisiPopis'])->whereNumber('popis')->name('popis.brisi');
        Route::post('/popisi/{popis}/podijeli', [\App\Http\Controllers\KupovinaController::class, 'podijeli'])->whereNumber('popis')->middleware('throttle:20,10')->name('popis.podijeli');
        Route::post('/popisi/{popis}/clan/{clan}/makni', [\App\Http\Controllers\KupovinaController::class, 'makniClana'])->whereNumber(['popis', 'clan'])->name('popis.makni');
        Route::post('/popis/widget/{stavka}/kupljeno', [\App\Http\Controllers\KupovinaController::class, 'oznaci'])->whereNumber('stavka')->middleware(\App\Http\Middleware\SamoWidget::class)->name('popis.widget.oznaci');
        Route::post('/izracuni', [\App\Http\Controllers\KupovinaController::class, 'spremiIzracun'])->name('izracun.spremi');
        Route::get('/izracuni/{izracun}', [\App\Http\Controllers\KupovinaController::class, 'izracun'])->whereNumber('izracun')->name('izracun');
        Route::post('/izracuni/{izracun}/obrisi', [\App\Http\Controllers\KupovinaController::class, 'obrisiIzracun'])->whereNumber('izracun')->name('izracun.obrisi');
    });
});

// Android widget popisa za kupnju (prijava kroz kolačiće aplikacije; gost dobije prijavljen=false)
Route::get('/popis/widget/podaci', [\App\Http\Controllers\KupovinaController::class, 'widget'])->middleware([\App\Http\Middleware\SamoWidget::class, 'throttle:120,1'])->name('popis.widget');

// Stare putanje Flutter weba -> nove stranice / aplikacija
Route::permanentRedirect('/posts/{slug}', '/recepti/{slug}');
Route::permanentRedirect('/privacy', '/privatnost');
foreach (['login', 'register', 'profil', 'posts/create'] as $p) {
    Route::redirect('/'.$p, '/app/#/'.$p);
}

// Puls: ID posjetitelja (p.js data-veza) i podaci o prijavljenom korisniku za Puls
Route::get('/s/veza', [\App\Http\Controllers\PulsVezaController::class, 'veza'])->middleware('throttle:120,1');
Route::get('/s/podaci', [\App\Http\Controllers\PulsVezaController::class, 'podaci'])->middleware('throttle:300,1');
