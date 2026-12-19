{{-- Jedan banner po stranici (App\Support\Oglasi). Plaćeni oglas ako ga ima, inače naš „Oglašavajte se". Prikaz broji preglednik kad je banner stvarno na ekranu, klik broji server. --}}
@php
    $mjestoOk = \App\Support\Oglasi::mjestoPostoji($mjesto ?? null);
    $oglas = $mjestoOk ? \App\Support\Oglasi::za($mjesto) : null;
    $oglasId = $oglas['id'] ?? \App\Support\Oglasi::kucni();
@endphp
@if($mjestoOk)
<aside class="ogl noprint" aria-label="{{ $oglas || $oglasId === \App\Support\Oglasi::ONCLICK ? 'Oglas' : 'Oglašavanje na Kulinaru' }}" data-prikaz="{{ route('oglas.prikaz', [$oglasId, $mjesto]) }}">
    @if($oglas)
        <a href="{{ route('oglas.klik', [$oglasId, $mjesto]) }}" rel="sponsored nofollow" target="_blank" class="ogl-slika">
            <picture>
                @if(! empty($oglas['slika_mobitel']))
                    <source media="(max-width: 639px)" srcset="{{ asset($oglas['slika_mobitel']) }}">
                @endif
                <img src="{{ asset($oglas['slika']) }}" alt="Oglas: {{ $oglas['naziv'] ?? '' }}" loading="lazy">
            </picture>
            <span class="ogl-oznaka">Oglas</span>
        </a>
    @elseif($oglasId === \App\Support\Oglasi::ONCLICK)
        <a href="{{ route('oglas.klik', [$oglasId, $mjesto]) }}" target="_blank" rel="noopener" class="ogl-nas ogl-oc">
            <span class="ogl-ikona" aria-hidden="true">💻</span>
            <span class="ogl-tekst">
                <span class="ogl-mali">ON-CLICK · on-click.hr</span>
                <strong>Trebate web stranicu ili aplikaciju?</strong>
                <span class="ogl-opis">Izrađujemo web stranice, web trgovine i mobilne aplikacije za Android i iPhone, s hostingom i održavanjem. Tim koji stoji iza Kulinara.</span>
            </span>
            <span class="btn ogl-gumb">Pogledajte ON-CLICK →</span>
        </a>
    @else
        <a href="{{ route('oglas.klik', [$oglasId, $mjesto]) }}" class="ogl-nas">
            <span class="ogl-ikona" aria-hidden="true">📣</span>
            <span class="ogl-tekst">
                <span class="ogl-mali">Ovdje može biti vaš oglas</span>
                <strong>Oglašavajte se na Kulinaru</strong>
                <span class="ogl-opis">Mesnice, začini, oprema za kolinje i zimnicu, OPG-ovi i domaći proizvodi: vaš banner pred ljudima koji upravo kuhaju.</span>
            </span>
            <span class="btn ogl-gumb">Saznajte više →</span>
        </a>
    @endif
</aside>
@once
@push('scripts')
<style>
    .ogl { margin: 44px 0 0; }
    .ogl-slika { position: relative; display: block; border-radius: 16px; overflow: hidden; border: 1px solid var(--line); }
    .ogl-slika img { display: block; width: 100%; height: auto; }
    .ogl-oznaka { position: absolute; left: 10px; top: 8px; background: rgba(0,0,0,.45); color: rgba(255,255,255,.9); font-size: .68rem; font-weight: 600; padding: 2px 7px; border-radius: 5px; letter-spacing: .03em; }
    .ogl-nas { display: flex; align-items: center; gap: 20px; padding: 22px 26px; border-radius: 18px; border: 1px dashed rgba(232,93,4,.55); background: linear-gradient(135deg, rgba(232,93,4,.16), rgba(232,93,4,.03)); transition: border-color .2s, transform .2s; }
    .ogl-nas:hover { border-color: var(--o); border-style: solid; transform: translateY(-2px); }
    .ogl-oc { border: 1px solid rgba(255,255,255,.14); background: linear-gradient(135deg, rgba(255,255,255,.08), rgba(255,255,255,.02)); }
    .ogl-oc:hover { border-color: rgba(255,255,255,.35); }
    .ogl-oc .ogl-mali { color: #9fd3ff; }
    .ogl-ikona { font-size: 2.3rem; flex: none; }
    .ogl-tekst { display: flex; flex-direction: column; gap: 3px; flex: 1; }
    .ogl-mali { color: #ffb27a; font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; }
    .ogl-tekst strong { font-size: 1.25rem; font-weight: 850; }
    .ogl-opis { color: var(--muted); font-size: .93rem; }
    .ogl-gumb { flex: none; white-space: nowrap; }
    @media (max-width: 760px) { .ogl-nas { flex-direction: column; align-items: flex-start; gap: 12px; padding: 20px; } }
</style>
<script>
    // Prikaz se broji kad je bar pola bannera vidljivo jednu sekundu (jednom po učitavanju stranice).
    (function () {
        var el = document.querySelector('aside.ogl[data-prikaz]');
        if (!el || !('IntersectionObserver' in window)) return;
        var t = null, poslano = false;
        var io = new IntersectionObserver(function (e) {
            if (poslano) return;
            if (e[0].isIntersecting) {
                t = setTimeout(function () {
                    poslano = true; io.disconnect();
                    try { navigator.sendBeacon ? navigator.sendBeacon(el.dataset.prikaz) : fetch(el.dataset.prikaz, { method: 'POST', keepalive: true }); } catch (x) {}
                }, 1000);
            } else if (t) { clearTimeout(t); t = null; }
        }, { threshold: 0.5 });
        io.observe(el);
    })();
</script>
@endpush
@endonce
@endif
