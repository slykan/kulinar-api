@extends('site.layout', [
    'description' => 'Domaći recepti s kalorijama i nutritivnim vrijednostima po osobi, besplatni kalkulatori za kobasice, tripice i turšiju te vodiči za domaću kuhinju — Kulinar.app.',
    'ads' => false, // list page — ads only next to recipes, guides and calculators
    'jsonLd' => [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'Kulinar.app',
        'url' => url('/'),
        'inLanguage' => 'hr',
        'potentialAction' => ['@type' => 'SearchAction', 'target' => url('/recepti').'?q={q}', 'query-input' => 'required name=q'],
    ],
])

@section('content')
    <section style="display:grid;grid-template-columns:1.2fr .8fr;gap:40px;align-items:center;" class="hero">
        <div>
            <span class="eyebrow">Domaća kuhinja, bez pogađanja</span>
            <h1 class="title">Recepti, kalkulatori i vodiči za domaću kuhinju</h1>
            <p class="lead">Koliko soli ide u 10 kg kobasica? Koliko octa za turšiju? Kulinar.app preračunava domaće recepte umjesto tebe — a zajednica dijeli svoje provjerene recepte. Uz recepte su kalorije, proteini, UH i masti po osobi, izračunati iz namirnica.</p>
            <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:26px;">
                <a href="/kalkulatori" class="btn">Kalkulatori →</a>
                <a href="/recepti" class="btn ghost">Recepti zajednice ({{ $brojRecepata }})</a>
            </div>
            @include('site._google-play', ['sirina' => 180, 'stil' => 'display:inline-block;margin-top:18px;'])
        </div>
        <div class="card" style="padding:24px;">
            <span class="pill" style="align-self:flex-start;">Primjer: 10 kg kobasica</span>
            <table class="t" style="margin-top:12px;">
                <tr><td>Sol</td><td class="num">180 g</td></tr>
                <tr><td>Slatka paprika</td><td class="num">50 g</td></tr>
                <tr><td>Ljuta paprika</td><td class="num">50 g</td></tr>
                <tr><td>Bijeli luk</td><td class="num">50 g</td></tr>
                <tr><td>Šećer</td><td class="num">50 g</td></tr>
                <tr><td>Papar</td><td class="num">30 g</td></tr>
            </table>
            <a href="/kalkulatori/kobasice" style="color:var(--o);font-weight:700;">Izračunaj za svoju količinu →</a>
        </div>
    </section>

    {{-- obavijest o novoj značajci (21.12.2026.): popis za kupnju, zajednički popisi, widget; zatvara se (localStorage) --}}
    <div class="novo-traka" id="novoPopis" hidden>
        <button type="button" class="novo-x" aria-label="Zatvori obavijest" onclick="localStorage.setItem('novoPopis', '1'); this.parentNode.hidden = true;">×</button>
        <div class="novo-ico">🛒</div>
        <div class="novo-tekst">
            <span class="novo-oznaka">Novo</span>
            <h2>Popis za kupnju, i zajednički s ukućanima</h2>
            <p>Sastojke recepta ubaci u popis jednim klikom, preračunate za tvoj broj osoba. Podijeli popis s ukućanima: svi vide isto, a kad netko doda ili kupi stavku, ostali dobiju obavijest na mobitel.@unless (str_contains((string) request()->userAgent(), 'KulinarNative')) U aplikaciji za Android popis možeš staviti i kao widget na početni zaslon.@else Stavi popis i kao widget: dugo pritisni početni zaslon → Widgeti → Kulinar.@endunless</p>
            <div class="novo-gumbi">
                <a href="{{ route('moj-kulinar', ['tab' => 'popis']) }}" class="btn">Otvori popis za kupnju</a>
                @include('site._google-play', ['sirina' => 140, 'stil' => 'display:inline-block;'])
            </div>
        </div>
    </div>
    <script>if (!localStorage.getItem('novoPopis')) document.getElementById('novoPopis').hidden = false;</script>
    <style>
        .novo-traka { position: relative; display: flex; gap: 18px; align-items: flex-start; margin: 34px 0 6px; padding: 22px 22px 20px; border-radius: 18px; border: 1px solid rgba(232,93,4,.45); background: linear-gradient(135deg, rgba(232,93,4,.16), rgba(232,93,4,.04)); }
        .novo-traka[hidden] { display: none; }
        .novo-ico { font-size: 2.4rem; line-height: 1; flex-shrink: 0; }
        .novo-oznaka { display: inline-block; background: var(--o); color: #fff; font-size: .72rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; padding: 3px 9px; border-radius: 99px; }
        .novo-tekst h2 { font-size: 1.3rem; margin: 8px 0 6px; }
        .novo-tekst p { color: var(--dim); margin: 0 0 14px; max-width: 720px; }
        .novo-gumbi { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; }
        .novo-x { position: absolute; top: 6px; right: 8px; background: none; border: 0; color: var(--muted); font-size: 1.5rem; width: 38px; height: 38px; cursor: pointer; }
        @media (max-width: 600px) { .novo-traka { flex-direction: column; gap: 8px; padding: 18px 16px; } .novo-ico { font-size: 2rem; } }
    </style>

    <a href="/kolinje" class="kol-banner">
        <img src="/storage/kolinje/hero.jpg" alt="" width="840" height="630">
        <div>
            <span class="pill">Sezona kolinja</span>
            <h2>Kolinje: kalkulatori, vodiči i recepti</h2>
            <p>Koliko mesa daje svinja, sol za šunku i slaninu, začini za kulen, mast i čvarci, crijeva, dimljenje i sušenje — sve na jednom mjestu.</p>
            <span class="btn">Sve za kolinje →</span>
            <small style="display:block;color:var(--dim);font-size:.72rem;margin-top:10px;">Foto: Vcesnak, CC BY-SA 3.0, Wikimedia Commons</small>
        </div>
    </a>

    <h2 class="sec">Kalkulatori <a href="/kalkulatori">Svi kalkulatori →</a></h2>
    {{-- klizač: 3 kalkulatora po stranici (mobitel 1, tablet 2), sam se prebacuje svakih 6 s, staje kad je miš/prst na njemu --}}
    <div class="klizac" data-klizac>
        <div class="klizac-traka" tabindex="0" aria-label="Kalkulatori">
        @foreach ($kalkulatori as $slug => $k)
            <a href="/kalkulatori/{{ $slug }}" class="card"><div class="body">
                <div class="ico">{{ $k['ico'] }}</div><h3>{{ $k['naziv'] }}</h3><p>{{ $k['opis'] }}</p>@if (($n = \App\Support\Pregledi::broj('kalkulator', $slug)) >= 0)<div class="meta" style="margin-top:auto;padding-top:8px;">@include('site._pregledi', ['pregleda' => $n, 'kratko' => true])</div>@endif
            </div></a>
        @endforeach
        </div>
        <div class="klizac-kontrole">
            <button type="button" class="klizac-str" data-smjer="-1" aria-label="Prethodni kalkulatori">‹</button>
            <div class="klizac-tocke"></div>
            <button type="button" class="klizac-str" data-smjer="1" aria-label="Sljedeći kalkulatori">›</button>
        </div>
    </div>

    @if ($recepti->isNotEmpty())
        <h2 class="sec">Najnoviji recepti zajednice <a href="/recepti">Svi recepti →</a></h2>
        <div class="grid">
            @foreach ($recepti as $p) @include('site._recept-card', ['p' => $p]) @endforeach
        </div>
    @endif

    <h2 class="sec">Vodiči <a href="/vodici">Svi vodiči →</a></h2>
    <div class="klizac" data-klizac>
        <div class="klizac-traka" tabindex="0" aria-label="Vodiči">
        @foreach ($vodici as $v)
            <a href="/vodici/{{ $v['slug'] }}" class="card"><div class="body">
                <span class="pill" style="align-self:flex-start;">Vodič · {{ $v['read'] }}</span>
                <h3>{{ $v['title'] }}</h3><p>{{ $v['excerpt'] }}</p>@if (($n = \App\Support\Pregledi::broj('vodic', $v['slug'])) >= 0)<div class="meta" style="margin-top:auto;padding-top:8px;">@include('site._pregledi', ['pregleda' => $n, 'kratko' => true])</div>@endif
            </div></a>
        @endforeach
        </div>
        <div class="klizac-kontrole">
            <button type="button" class="klizac-str" data-smjer="-1" aria-label="Prethodni vodiči">‹</button>
            <div class="klizac-tocke"></div>
            <button type="button" class="klizac-str" data-smjer="1" aria-label="Sljedeći vodiči">›</button>
        </div>
    </div>

    <div class="cta">
        <div><h3>Imaš recept koji svi traže?</h3><p>Objavi ga na Kulinaru, sa sastojcima, fotografijom i ocjenama zajednice.</p></div>
        <a href="/moj-kulinar/novi-recept" class="btn">Objavi recept</a>
    </div>

    <style>@media (max-width: 760px) { .hero { grid-template-columns: 1fr !important; } }</style>
@endsection

@push('scripts')
<style>
    .klizac-traka { display: grid; grid-auto-flow: column; grid-auto-columns: calc((100% - 36px) / 3); gap: 18px; overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth; scrollbar-width: none; overscroll-behavior-x: contain; position: relative; padding-bottom: 2px; }
    .klizac-traka::-webkit-scrollbar { display: none; }
    .klizac-traka > .card { scroll-snap-align: start; }
    .klizac-traka > .card:hover { transform: none; }
    .klizac-kontrole { display: flex; align-items: center; justify-content: center; gap: 14px; margin-top: 14px; }
    .klizac-str { width: 36px; height: 36px; border-radius: 50%; border: 1.5px solid var(--line); background: var(--card); color: var(--text); font-size: 1.4rem; line-height: 1; cursor: pointer; display: grid; place-items: center; padding: 0 0 3px; font-family: inherit; }
    .klizac-str:hover { border-color: var(--o); color: var(--o); }
    .klizac-tocke { display: flex; gap: 7px; flex-wrap: wrap; justify-content: center; max-width: 70%; }
    .klizac-tocke button { width: 9px; height: 9px; border-radius: 50%; border: 0; padding: 0; background: var(--line); cursor: pointer; transition: background .2s, width .2s; }
    .klizac-tocke.broj { font-size: .9rem; font-weight: 700; color: var(--muted); min-width: 64px; }
    .klizac-tocke button.on { background: var(--o); width: 22px; border-radius: 6px; }
    @media (max-width: 900px) { .klizac-traka { grid-auto-columns: calc((100% - 18px) / 2); } }
    @media (max-width: 600px) { .klizac-traka { grid-auto-columns: 86%; gap: 12px; } }
    @media (prefers-reduced-motion: reduce) { .klizac-traka { scroll-behavior: auto; } }
</style>
<script>
(function () {
    document.querySelectorAll('[data-klizac]').forEach(function (k, idx) {
        var traka = k.querySelector('.klizac-traka'), kartice = [].slice.call(traka.children), tocke = k.querySelector('.klizac-tocke');
        var mirno = window.matchMedia('(prefers-reduced-motion: reduce)').matches, stoji = false, tajmer = null;
        function poStr() { return Math.max(1, Math.round(traka.clientWidth / (kartice[0].getBoundingClientRect().width + 1))); }
        function brojStr() { return Math.ceil(kartice.length / poStr()); }
        function trenutna() { var po = poStr(), i = 0, x = traka.scrollLeft; kartice.forEach(function (c, j) { if (c.offsetLeft - kartice[0].offsetLeft <= x + 5) i = j; }); return Math.min(brojStr() - 1, Math.round(i / po)); }
        function idi(s) {
            var n = brojStr(); s = (s + n) % n;
            var c = kartice[Math.min(kartice.length - 1, s * poStr())];
            traka.scrollTo({ left: c.offsetLeft - kartice[0].offsetLeft, behavior: mirno ? 'auto' : 'smooth' });
        }
        function crtajTocke() {
            var n = brojStr();
            k.querySelector('.klizac-kontrole').hidden = n < 2;
            // puno stranica (mobitel, 1 po stranici): umjesto točkica broj „3 / 18”
            if (n > 8) { tocke.classList.add('broj'); tocke.textContent = (trenutna() + 1) + ' / ' + n; return; }
            tocke.classList.remove('broj');
            if (tocke.children.length !== n) {
                tocke.innerHTML = '';
                for (var i = 0; i < n; i++) { var b = document.createElement('button'); b.type = 'button'; b.setAttribute('aria-label', 'Stranica ' + (i + 1)); b.dataset.i = i; tocke.appendChild(b); }
            }
            var t = trenutna();
            [].forEach.call(tocke.children, function (b, i) { b.classList.toggle('on', i === t); });
            k.querySelector('.klizac-kontrole').hidden = n < 2;
        }
        tocke.addEventListener('click', function (e) { if (e.target.dataset.i) { idi(+e.target.dataset.i); odgodi(); } });
        k.querySelectorAll('.klizac-str').forEach(function (b) { b.addEventListener('click', function () { idi(trenutna() + (+b.dataset.smjer)); odgodi(); }); });
        var crt = null;
        traka.addEventListener('scroll', function () { clearTimeout(crt); crt = setTimeout(crtajTocke, 80); }, { passive: true });
        window.addEventListener('resize', crtajTocke);

        // samo se prebacuje svakih 6 s; staje dok je miš ili fokus na njemu, a nakon dodira ili klika čeka 12 s
        function kreni() { clearInterval(tajmer); if (!mirno) tajmer = setInterval(function () { if (!stoji && document.visibilityState === 'visible') idi(trenutna() + 1); }, 6000); }
        var odgoda = null;
        function odgodi() { clearInterval(tajmer); clearTimeout(odgoda); odgoda = setTimeout(kreni, 12000); }
        k.addEventListener('mouseenter', function () { stoji = true; });
        k.addEventListener('mouseleave', function () { stoji = false; });
        k.addEventListener('focusin', function () { stoji = true; });
        k.addEventListener('focusout', function () { stoji = false; });
        traka.addEventListener('touchstart', odgodi, { passive: true });
        crtajTocke(); setTimeout(kreni, idx * 3000);   // drugi klizač kasni 3 s, da se ne prebacuju zajedno
    });
})();
</script>
@endpush
