@php
    $img = \App\Http\Controllers\SiteController::slika($post->image);
    $ld = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Recipe',
        'name' => $post->title,
        'image' => $img ? [$img] : null,
        'author' => ['@type' => 'Person', 'name' => $post->user?->name ?? 'Kulinar.app', 'url' => $post->user ? url($post->user->profilUrl()) : null],
        'datePublished' => $post->published_at?->toDateString(),
        'description' => \App\Http\Controllers\SiteController::receptOpis($post, 200),
        'recipeYield' => $post->servings ? \App\Http\Controllers\SiteController::osobe($post->servings) : null,
        'recipeIngredient' => $sastojci->all() ?: null,
        'recipeInstructions' => $koraci->map(fn ($k) => ['@type' => 'HowToStep', 'text' => $k])->all() ?: null,
        'recipeCategory' => \App\Http\Controllers\SiteController::receptKategorija($post->title),
        'recipeCuisine' => 'Hrvatska',
        'keywords' => \App\Http\Controllers\SiteController::receptKljucneRijeci($post->title, (bool) $post->kcal),
        'inLanguage' => 'hr',
        'nutrition' => $post->kcal ? array_filter(['@type' => 'NutritionInformation', 'servingSize' => $post->poPorciji() ? '1 porcija' : '100 g', 'calories' => $post->kcal.' kcal',
            'proteinContent' => $post->bjelancevine !== null ? $post->bjelancevine.' g' : null, 'carbohydrateContent' => $post->ugljikohidrati !== null ? $post->ugljikohidrati.' g' : null,
            'fatContent' => $post->masti !== null ? $post->masti.' g' : null]) : null,
        'aggregateRating' => $post->rating_count > 0 ? ['@type' => 'AggregateRating', 'ratingValue' => $post->rating_average, 'ratingCount' => $post->rating_count] : null,
    ]);
@endphp
@extends('site.layout', [
    'title' => $post->title.($post->kcal ? ' — recept i kalorije' : ' — recept'),
    'description' => \App\Http\Controllers\SiteController::receptOpis($post),
    'nav' => 'recepti',
    'narrow' => true,
    'index' => $indeksiraj,
    'ads' => true,
    'ogType' => 'article',
    'ogImage' => $img,
    'jsonLd' => $img ? $ld : null,   // Google recept bez slike javlja kao grešku
])

@section('content')
    <div class="crumbs"><a href="/">Kulinar.app</a> › <a href="/recepti">Recepti</a> › {{ $post->title }}</div>
    <div class="naslov-red">
        <h1 class="title">{{ $post->title }}</h1>
        @include('site._podijeli', ['naslov' => $post->title.' — recept', 'tekst' => \App\Http\Controllers\SiteController::sazetak($post, 120)])
    </div>
    @include('site._oznake', ['p' => $post, 'link' => true])
    @if ($post->kcal)
        @php($poOsobi = $post->poPorciji() && $post->servings)
        <p class="nutri-nas">{{ $poOsobi ? 'Po osobi' : 'Na 100 g' }}</p>
        <div class="nutri" data-kcal="{{ $post->kcal }}" data-p="{{ $post->bjelancevine }}" data-uh="{{ $post->ugljikohidrati }}" data-m="{{ $post->masti }}">
            <div class="kc"><b>{{ $post->kcal }}</b><span>kcal</span></div>
            <div><b>{{ $post->bjelancevine }} g</b><span>proteini</span></div>
            <div><b>{{ $post->ugljikohidrati }} g</b><span>UH</span></div>
            <div><b>{{ $post->masti }} g</b><span>masti</span></div>
        </div>
        @if ($poOsobi)
            <p class="nutri-uk">Ukupno <span id="nutriZa">{{ \App\Http\Controllers\SiteController::osobe($post->servings, true) }}</span>: <strong id="nutriUk">{{ $post->kcal * $post->servings }} kcal · {{ $post->bjelancevine * $post->servings }} g proteina · {{ $post->ugljikohidrati * $post->servings }} g UH · {{ $post->masti * $post->servings }} g masti</strong></p>
        @endif
        <p class="nutri-nap">Nutritivne vrijednosti izračunate su iz namirnica u receptu, izvor: <a href="https://fdc.nal.usda.gov/" target="_blank" rel="noopener">USDA FoodData Central</a>, procjena · <a href="/tablica-kalorija">tablica kalorija</a></p>
    @endif
    @if ($blokiran)<div class="flash" role="status" style="margin-bottom:14px;">Blokirao si kuhara {{ $post->user->name }}: njegovi recepti ti se ne prikazuju u popisima. Odblokirati ga možeš na dnu ovog recepta.</div>@endif
    <div class="meta" style="font-size:.95rem;margin-bottom:22px;">
        @if ($post->user)<a href="{{ $post->user->profilUrl() }}" class="autor-link">@include('site._autor-slika', ['u' => $post->user, 'vel' => 28])<span>{{ $post->user->name }}</span></a>@endif
        @if ($post->published_at)<span>· {{ $post->published_at->format('d.m.Y.') }}</span>@endif
        @if ($post->servings)<span>· {{ \App\Http\Controllers\SiteController::osobe($post->servings) }}</span>@endif
        @if ($post->rating_count > 0)<span>· <span class="stars">★ {{ number_format($post->rating_average, 1, ',', '') }}</span> ({{ $post->rating_count }} ocjena)</span>@endif
        @if (isset($pregleda))<span>· @include('site._pregledi')</span>@endif
    </div>

    @if ($img)
        @if ($izvor = \App\Http\Controllers\SiteController::izvorSlike($post->image))
            <figure class="slika-izvor" style="margin:0 0 26px;">
                <img src="{{ $img }}" alt="{{ $post->title }}" style="width:100%;max-height:480px;object-fit:cover;border-radius:18px;margin:0;">
                <figcaption>{!! $izvor !!}</figcaption>
            </figure>
        @else
            <img src="{{ $img }}" alt="{{ $post->title }}" style="width:100%;max-height:480px;object-fit:cover;border-radius:18px;margin-bottom:26px;">
        @endif
    @endif

    @if ($post->excerpt)<p class="lead" style="margin-bottom:24px;">{{ $post->excerpt }}</p>@endif

    <div class="prose">
        @if ($sastojci->isNotEmpty())
            <h2>Sastojci @if ($post->servings)<span style="color:var(--dim);font-weight:600;font-size:1rem;" id="zaOsoba">{{ \App\Http\Controllers\SiteController::osobe($post->servings, true) }}</span>@endif</h2>
            @if ($post->servings)
                <div class="porcije noprint" data-osnova="{{ $post->servings }}">
                    <span>Preračunaj za</span>
                    <button type="button" data-k="-1" aria-label="Manje osoba">−</button>
                    <input type="number" id="brojOsoba" min="1" max="500" value="{{ $post->servings }}" inputmode="numeric" aria-label="Broj osoba">
                    <button type="button" data-k="1" aria-label="Više osoba">+</button>
                    <span id="osobaRijec">{{ trim(str_replace((string) $post->servings, '', \App\Http\Controllers\SiteController::osobe($post->servings))) }}</span>
                </div>
            @endif
            <ul class="sastojci">@foreach ($sastojciKol as $s)<li>@if ($s['q'] !== '')<strong class="kol" data-q="{{ $s['q'] }}" data-j="{{ $s['j'] }}">{{ trim($s['q'].' '.$s['j']) }}</strong> {{ $s['ime'] }}@else{{ trim($s['j'].' '.$s['ime']) }}@endif</li>@endforeach</ul>
            <div class="u-popis noprint">
                <button type="button" class="btn ghost" id="uPopis" data-url="{{ route('popis.recept', $post->id) }}">🛒 Dodaj u popis za kupnju</button>
                @if ($popisi->count() > 1)
                    <select id="uPopisKoji" aria-label="U koji popis">@foreach ($popisi as $pp)<option value="{{ $pp->id }}" @selected($pp->id === auth()->user()->zadnji_popis_id)>{{ $pp->naziv }}</option>@endforeach</select>
                @endif
            </div>
        @endif

        @if ($koraci->isNotEmpty())
            <h2>Priprema</h2>
            <ol>@foreach ($koraci as $k)<li>{{ $k }}</li>@endforeach</ol>
        @endif
    </div>

    <div class="cta noprint" id="ocjena">
        @auth
            <div>
                <h3>{{ $mojaOcjena ? 'Tvoja ocjena' : 'Ocijeni recept' }}</h3>
                <form method="post" action="{{ route('recept.ocijeni', $post->id) }}" class="zvjezdice">
                    @csrf
                    @for ($i = 1; $i <= 5; $i++)
                        <button type="submit" name="ocjena" value="{{ $i }}" class="{{ $mojaOcjena >= $i ? 'on' : '' }}" aria-label="Ocjena {{ $i }}">★</button>
                    @endfor
                </form>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <form method="post" action="{{ route('recept.spremljen', $post->id) }}" data-tiho="spremi">
                    @csrf
                    <button type="submit" class="btn {{ $spremljen ? '' : 'ghost' }}">{{ $spremljen ? '♥ U mojim receptima' : '♡ Spremi u moje recepte' }}</button>
                </form>
                @if (auth()->id() === $post->user_id)
                    <a href="{{ route('recept.uredi', $post->id) }}" class="btn ghost">Uredi recept</a>
                @endif
            </div>
        @else
            <div><h3>Spremi recept u svoju kuharicu</h3><p>Spremi ga da ga brzo nađeš, ocijeni ga ili složi popis za kupnju. Prijava jednim klikom s Google računom.</p></div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <button type="button" class="btn" onclick="kulinarPrijava({akcija: 'spremi'}, 'Spremi recept u svoju kuharicu')">♡ Spremi u moje recepte</button>
                <a href="{{ route('prijava', ['dalje' => '/recepti/'.$post->slug]) }}" class="btn ghost">Ocijeni</a>
            </div>
        @endauth
    </div>

    {{-- sadržaj korisnika: prijava neprimjerenog recepta (i gost) i blokiranje kuhara (prijavljeni) --}}
    @if (auth()->id() !== $post->user_id)
        <div class="moderacija noprint">
            <details>
                <summary>⚑ Prijavi neprimjeren recept</summary>
                <form method="post" action="{{ route('recept.prijavi', $post->id) }}">
                    @csrf
                    <input type="text" name="web" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">
                    <label for="prRazlog">Što nije u redu?</label>
                    <select id="prRazlog" name="razlog" required>
                        @foreach (\App\Models\PrijavaSadrzaja::RAZLOZI as $k => $t)<option value="{{ $k }}">{{ $t }}</option>@endforeach
                    </select>
                    <label for="prPoruka">Pojašnjenje (nije obavezno)</label>
                    <textarea id="prPoruka" name="poruka" rows="2" maxlength="1000" placeholder="npr. recept je kopiran s druge stranice"></textarea>
                    <button type="submit" class="btn mali">Pošalji prijavu</button>
                    <p class="hint">Prijavljene recepte pregledavamo u roku od 24 sata i uklanjamo sve što krši <a href="{{ route('uvjeti') }}">uvjete korištenja</a>.</p>
                </form>
            </details>
            @if (auth()->check() && $post->user && $post->user->email !== 'urednistvo@kulinar.app')
                <form method="post" action="{{ route('kuhar.blokiraj', $post->user_id) }}" @unless ($blokiran) onsubmit="return confirm('Blokirati kuhara {{ addslashes($post->user->name) }}? Njegove recepte više nećeš vidjeti.')" @endunless>
                    @csrf
                    <button type="submit" class="link">{{ $blokiran ? '↺ Odblokiraj kuhara '.$post->user->name : '🚫 Blokiraj kuhara '.$post->user->name }}</button>
                </form>
            @endif
        </div>
    @endif

    <div class="dno-dijeljenje noprint">
        <div><h3>Svidio ti se recept?</h3><p>Pošalji ga prijateljima ili obitelji na WhatsApp, Viber ili Facebook.</p></div>
        @include('site._podijeli', ['naslov' => $post->title.' — recept', 'tekst' => \App\Http\Controllers\SiteController::sazetak($post, 120), 'veliki' => true])
    </div>

    @if ($slicni->isNotEmpty())
        <h2 class="sec">Još recepata</h2>
        <div class="grid">@foreach ($slicni as $p) @include('site._recept-card', ['p' => $p]) @endforeach</div>
    @endif
@endsection

@push('scripts')
<style>
    /* prijava neprimjerenog recepta i blokiranje kuhara: mali gumbi, obrazac u kartici */
    .moderacija { display: flex; flex-wrap: wrap; align-items: flex-start; gap: 8px; margin: 18px 0 6px; font-size: .8rem; color: var(--dim); }
    .moderacija summary, .moderacija .link { display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border: 1px solid var(--line); border-radius: 999px; background: none; color: var(--dim); font: inherit; font-size: .8rem; font-weight: 600; line-height: 1.3; cursor: pointer; list-style: none; transition: color .15s, border-color .15s; }
    .moderacija summary::-webkit-details-marker { display: none; }
    .moderacija summary:hover, .moderacija .link:hover, .moderacija details[open] summary { color: var(--o); border-color: var(--o); }
    .moderacija details[open] { flex-basis: 100%; }
    .moderacija details form { margin-top: 10px; max-width: 460px; padding: 14px; background: var(--card); border: 1px solid var(--line); border-radius: 14px; }
    .moderacija details label { display: block; margin: 0 0 5px; font-size: .78rem; font-weight: 700; color: var(--muted); }
    .moderacija details select, .moderacija details textarea { display: block; width: 100%; box-sizing: border-box; margin: 0 0 12px; padding: 9px 12px; background: var(--card2); color: var(--text); border: 1px solid var(--line); border-radius: 10px; font: inherit; font-size: .9rem; outline: none; transition: border-color .15s, box-shadow .15s; }
    .moderacija details select { appearance: none; -webkit-appearance: none; padding-right: 34px; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' fill='none' stroke='%23b5aea4' stroke-width='1.8' stroke-linecap='round'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; }
    .moderacija details textarea { resize: vertical; min-height: 64px; }
    .moderacija details select:focus, .moderacija details textarea:focus { border-color: var(--o); box-shadow: 0 0 0 3px var(--ol); }
    .moderacija details .btn.mali { padding: 7px 14px; font-size: .82rem; border-radius: 9px; }
    .moderacija details .hint { margin: 10px 0 0; font-size: .76rem; line-height: 1.45; color: var(--dim); }
    .oznake { margin: 2px 0 14px; }
    .nutri { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; max-width: 560px; }
    .nutri div { background: var(--card); border: 1px solid var(--line); border-radius: 14px; padding: 10px 6px 8px; text-align: center; }
    .nutri b { display: block; font-size: 1.35rem; font-weight: 800; line-height: 1.2; }
    .nutri span { font-size: .76rem; color: var(--dim); }
    .nutri .kc { background: var(--o); border-color: var(--o); color: #fff; }
    .nutri .kc span { color: rgba(255,255,255,.88); }
    .nutri-nas { font-size: .8rem; font-weight: 800; letter-spacing: .5px; text-transform: uppercase; color: var(--dim); margin: 0 0 6px; }
    .nutri-uk { font-size: .9rem; color: var(--muted); margin: 8px 0 0; }
    .nutri-uk strong { color: var(--text); }
    .nutri-nap { font-size: .8rem; color: var(--dim); margin: 4px 0 14px; }
    .nutri-nap a { color: var(--o); }
    @media (max-width: 480px) { .nutri b { font-size: 1.1rem; } .nutri span { font-size: .7rem; } }
    .porcije { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin: -4px 0 14px; color: var(--dim); font-weight: 600; }
    .porcije button { width: 36px; height: 36px; border-radius: 10px; border: 1px solid var(--line); background: transparent; color: inherit; font-size: 1.2rem; cursor: pointer; }
    .porcije input { width: 70px; height: 36px; text-align: center; font-weight: 700; background: var(--card); color: var(--text); border: 1px solid var(--line); border-radius: 10px; }
    .sastojci .kol.prom { color: var(--o); }
    .u-popis { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin: 2px 0 8px; }
    .u-popis select { height: 44px; padding: 0 10px; background: var(--card); color: var(--text); border: 1px solid var(--line); border-radius: 11px; font-weight: 600; max-width: 100%; }
</style>
<script>
(function () {
    var box = document.querySelector('.porcije');
    if (!box) return;
    var osnova = +box.dataset.osnova, inp = document.getElementById('brojOsoba');
    var RAZ = { '½': 0.5, '¼': 0.25, '¾': 0.75, '⅓': 1 / 3, '⅔': 2 / 3 };
    var nf = new Intl.NumberFormat('hr-HR', { maximumFractionDigits: 1 });
    // "1,5" / "½" / "1 ½" / "20–40" → [brojevi] ili null ako nije količina (npr. "po ukusu")
    function broj(t) {
        t = t.trim();
        var m = t.match(/^(\d+)?\s*([½¼¾⅓⅔])$/);
        if (m) return (m[1] ? +m[1] : 0) + RAZ[m[2]];
        if (/^\d+([.,]\d+)?$/.test(t)) return parseFloat(t.replace(',', '.'));
        m = t.match(/^(\d+)\/(\d+)$/);
        return m ? m[1] / m[2] : null;
    }
    function oblik(x) {
        if (x >= 100) return nf.format(Math.round(x / 10) * 10);
        if (x >= 10) return nf.format(Math.round(x));
        var h = Math.round(x * 4) / 4; if (h === 0) h = 0.25;
        var c = Math.floor(h), r = h - c, z = { 0.25: '¼', 0.5: '½', 0.75: '¾' }[r] || '';
        return (c ? c + (z ? ' ' : '') : '') + z;
    }
    // metričke jedinice: decimale i prelazak g → kg, ml → L; ostale (kom, žlica…) na četvrtine
    var VECA = { g: ['kg', 1000], ml: ['L', 1000], dl: ['L', 10], dag: ['kg', 100] }, METR = /^(g|kg|dag|ml|dl|l|L)$/;
    function kolicina(brojevi, j, f) {
        var x = brojevi.map(function (b) { return b * f; });
        if (VECA[j] && x[0] * 1 >= VECA[j][1]) { var d = VECA[j][1]; x = x.map(function (b) { return b / d; }); j = VECA[j][0]; }
        var fmt = METR.test(j) ? function (b) { return b >= 100 ? nf.format(Math.round(b / 10) * 10) : b >= 10 ? nf.format(Math.round(b)) : nf.format(Math.round(b * 10) / 10); } : oblik;
        return (x.map(fmt).join('–') + ' ' + j).trim();
    }
    function rijec(n) { var z = n % 10, s = n % 100; return (s >= 11 && s <= 14) ? 'osoba' : z === 1 ? 'osobu' : (z >= 2 && z <= 4) ? 'osobe' : 'osoba'; }
    function racunaj() {
        var n = Math.max(1, Math.min(500, parseInt(inp.value, 10) || osnova)), f = n / osnova;
        document.getElementById('osobaRijec').textContent = rijec(n);
        var za = document.getElementById('zaOsoba'); if (za) za.textContent = 'za ' + n + ' ' + rijec(n);
        var nu = document.querySelector('.nutri'), uk = document.getElementById('nutriUk');
        if (nu && uk) {
            document.getElementById('nutriZa').textContent = 'za ' + n + ' ' + rijec(n);
            uk.textContent = nf.format(nu.dataset.kcal * n) + ' kcal · ' + nf.format(nu.dataset.p * n) + ' g proteina · ' + nf.format(nu.dataset.uh * n) + ' g UH · ' + nf.format(nu.dataset.m * n) + ' g masti';
        }
        document.querySelectorAll('.sastojci .kol').forEach(function (el) {
            var q = el.dataset.q, j = el.dataset.j || '', brojevi = q.split(/\s*[–-]\s*/).map(broj);
            if (brojevi.some(function (b) { return b === null; })) return;
            el.textContent = f === 1 ? (q + ' ' + j).trim() : kolicina(brojevi, j, f);
            el.classList.toggle('prom', f !== 1);
        });
    }
    box.addEventListener('click', function (e) {
        var k = e.target.dataset && e.target.dataset.k; if (!k) return;
        inp.value = Math.max(1, (parseInt(inp.value, 10) || osnova) + (+k)); racunaj();
    });
    inp.addEventListener('input', racunaj);
    racunaj();
})();
</script>
<script>
// popis za kupnju: sastojci kakvi su na ekranu (preračunati za odabrani broj osoba); gost se prvo prijavi
(function () {
    var gumb = document.getElementById('uPopis');
    var inp = document.getElementById('brojOsoba');
    function dodaj() {
        var stavke = [];
        document.querySelectorAll('.sastojci li').forEach(function (li) { var t = li.textContent.replace(/\s+/g, ' ').trim(); if (t) stavke.push(t); });
        if (!stavke.length) return;
        var fd = new FormData();
        fd.append('_token', document.querySelector('meta[name=csrf-token]').content);
        stavke.forEach(function (t) { fd.append('stavke[]', t); });
        if (inp) fd.append('osobe', parseInt(inp.value, 10) || inp.defaultValue);
        var koji = document.getElementById('uPopisKoji'); if (koji) fd.append('popis', koji.value);
        gumb.disabled = true;
        fetch(gumb.dataset.url, { method: 'POST', body: fd, headers: { Accept: 'application/json' }, credentials: 'same-origin' })
            .then(function (r) { return r.json().then(function (d) { if (!r.ok) throw d; return d; }); })
            .then(function (d) { gumb.textContent = '✓ U popisu za kupnju'; kulinarObavijest(d.poruka, d.url, 'Otvori popis'); })
            .catch(function (d) { kulinarObavijest((d && d.poruka) || 'Nije uspjelo. Pokušaj ponovno.'); })
            .finally(function () { gumb.disabled = false; });
    }
    if (gumb) gumb.addEventListener('click', function () {
        if (window.kulinarPrijavljen) dodaj();
        else kulinarPrijava({ akcija: 'popis', osobe: inp ? inp.value : null }, 'Popis za kupnju', 'Prijavi se jednim klikom i sastojci će čekati u popisu za kupnju, na mobitelu i u trgovini.');
    });
    // nakon prijave: dovrši radnju koju je gost htio
    document.addEventListener('kulinar:nakon', function (e) {
        var r = e.detail;
        if (r.akcija === 'popis' && gumb) {
            if (inp && r.osobe) { inp.value = r.osobe; inp.dispatchEvent(new Event('input')); }
            dodaj();
        }
        if (r.akcija === 'spremi') {
            var f = document.querySelector('form[data-tiho="spremi"]'), b = f && f.querySelector('button');
            if (b && b.classList.contains('ghost')) f.requestSubmit ? f.requestSubmit() : f.submit();
            else if (b) kulinarObavijest('Recept je već u tvojim receptima.');
            var c = document.getElementById('ocjena'); if (c) c.scrollIntoView({ block: 'center' });
        }
    });
})();
</script>
@endpush
