@isset($slug)
{{-- spremanje izračuna: vrijednosti svih polja kalkulatora (id => vrijednost), otvaranje s ?izracun=ID --}}
<div class="dno-dijeljenje noprint" id="izracunBox">
    <div><h3>💾 Spremi ovaj izračun</h3><p>Spremi svoje brojke i otvori ih kad zatreba, npr. iduće kolinje ili proslavu. Nađeš ih u Moj Kulinar → Izračuni.</p></div>
    <button type="button" class="btn" id="spremiIzracun" data-slug="{{ $slug }}" data-naziv="{{ $k['naziv'] }}">💾 Spremi izračun</button>
</div>
<script>
(function () {
    var box = document.getElementById('izracunBox'), gumb = document.getElementById('spremiIzracun');
    if (!box) return;
    // polja kalkulatora = sva polja s id-em u sadržaju iznad ovog okvira
    function polja() {
        return Array.prototype.filter.call(document.querySelectorAll('main input[id], main select[id], main textarea[id]'), function (el) {
            return el.type !== 'hidden' && el.type !== 'submit' && (el.compareDocumentPosition(box) & Node.DOCUMENT_POSITION_FOLLOWING);
        });
    }
    function vrijednosti() {
        var v = {};
        polja().forEach(function (el) { v[el.id] = el.type === 'checkbox' || el.type === 'radio' ? (el.checked ? '1' : '0') : String(el.value).slice(0, 60); });
        return v;
    }
    function oznaka(el) {
        var l = document.querySelector('label[for="' + el.id + '"]');
        return l ? l.textContent.replace(/\s+/g, ' ').replace(/:?\s*$/, '').trim() : '';
    }
    function naziv() {
        var dijelovi = [];
        polja().some(function (el) {
            if (el.tagName === 'SELECT') dijelovi.push(el.options[el.selectedIndex] ? el.options[el.selectedIndex].text.trim() : '');
            else if (el.type === 'number' && el.value) { var o = oznaka(el); dijelovi.push((o ? o + ' ' : '') + el.value); }
            return dijelovi.length >= 2;
        });
        var d = new Date(), dat = ('0' + d.getDate()).slice(-2) + '.' + ('0' + (d.getMonth() + 1)).slice(-2) + '.' + d.getFullYear() + '.';
        return (dijelovi.filter(Boolean).join(' · ') || gumb.dataset.naziv).slice(0, 100) + ' · ' + dat;
    }
    function postavi(v) {
        var sva = polja();
        // prvo izbornici (npr. vrsta kobasica postavlja zadane vrijednosti), pa ostala polja
        [sva.filter(function (el) { return el.tagName === 'SELECT'; }), sva.filter(function (el) { return el.tagName !== 'SELECT'; })].forEach(function (grupa) {
            grupa.forEach(function (el) {
                if (!(el.id in v)) return;
                if (el.type === 'checkbox' || el.type === 'radio') el.checked = v[el.id] === '1'; else el.value = v[el.id];
                el.dispatchEvent(new Event('input', { bubbles: true })); el.dispatchEvent(new Event('change', { bubbles: true }));
            });
        });
    }
    function spremi(v) {
        var fd = new FormData();
        fd.append('_token', document.querySelector('meta[name=csrf-token]').content);
        fd.append('slug', gumb.dataset.slug); fd.append('naziv', naziv());
        Object.keys(v).forEach(function (id) { fd.append('vrijednosti[' + id + ']', v[id]); });
        gumb.disabled = true;
        fetch('/izracuni', { method: 'POST', body: fd, headers: { Accept: 'application/json' }, credentials: 'same-origin' })
            .then(function (r) { return r.json().then(function (d) { if (!r.ok) throw d; return d; }); })
            .then(function (d) { gumb.textContent = '✓ Spremljeno'; kulinarObavijest(d.poruka, '/moj-kulinar?tab=izracuni', 'Moji izračuni'); })
            .catch(function (d) { kulinarObavijest((d && d.poruka) || 'Nije uspjelo. Pokušaj ponovno.'); })
            .finally(function () { gumb.disabled = false; setTimeout(function () { gumb.textContent = '💾 Spremi izračun'; }, 4000); });
    }
    gumb.addEventListener('click', function () {
        if (window.kulinarPrijavljen) spremi(vrijednosti());
        else kulinarPrijava({ akcija: 'izracun', vrijednosti: vrijednosti() }, 'Spremi izračun', 'Prijavi se jednim klikom i tvoje brojke čekaju u Moj Kulinar, na webu i u aplikaciji.');
    });
    document.addEventListener('kulinar:nakon', function (e) {
        if (e.detail.akcija !== 'izracun' || !e.detail.vrijednosti) return;
        postavi(e.detail.vrijednosti); spremi(e.detail.vrijednosti);
    });
    // otvaranje spremljenog izračuna: /kalkulatori/{slug}?izracun=ID
    var id = new URLSearchParams(location.search).get('izracun');
    if (id && /^\d+$/.test(id)) {
        window.addEventListener('load', function () {
            if (!window.kulinarPrijavljen) return;
            fetch('/izracuni/' + id, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
                .then(function (r) { if (!r.ok) throw r; return r.json(); })
                .then(function (d) { if (d.slug !== gumb.dataset.slug) return; postavi(d.vrijednosti || {}); kulinarObavijest('Otvoren izračun: ' + d.naziv); })
                .catch(function () {});
        });
    }
})();
</script>
@endisset
@isset($slug)
{{-- ocjena kalkulatora (kao kod recepata, uz prijavu) i dijeljenje --}}
<div class="dno-dijeljenje noprint" id="ocjena">
    <div>
        @auth
            <h3>{{ $ocjene['moja'] ? 'Tvoja ocjena' : 'Je li ti kalkulator pomogao? Ocijeni ga' }}</h3>
            <form method="post" action="{{ route('kalkulator.ocijeni', $slug) }}" class="zvjezdice">
                @csrf
                @for ($i = 1; $i <= 5; $i++)
                    <button type="submit" name="ocjena" value="{{ $i }}" class="{{ ($ocjene['moja'] ?? 0) >= $i ? 'on' : '' }}" aria-label="Ocjena {{ $i }}">★</button>
                @endfor
            </form>
        @else
            <h3>Je li ti kalkulator pomogao?</h3>
            <p><a href="{{ route('prijava', ['dalje' => '/kalkulatori/'.$slug.'#ocjena']) }}" style="color:var(--o);font-weight:700;">Prijavi se</a> i ocijeni ga, ili ga pošalji nekome kome će trebati.</p>
        @endauth
        @if ($ocjene['broj'] > 0)<p style="margin-top:6px;"><span class="stars">★ {{ number_format($ocjene['prosjek'], 1, ',', '') }}</span> · prosjek {{ $ocjene['broj'] }} {{ in_array($ocjene['broj'] % 10, [2, 3, 4]) && ! in_array($ocjene['broj'] % 100, [12, 13, 14]) ? 'ocjene' : 'ocjena' }}</p>@endif
    </div>
    @include('site._podijeli', ['naslov' => $k['naziv'].' — Kulinar.app', 'tekst' => $k['opis'], 'veliki' => true])
</div>
@endisset

@unless (\App\Support\Aplikacija::da())
<div class="cta">
    <div><h3>Kulinar u džepu</h3><p>Svi kalkulatori, tablica kalorija i recepti zajednice i u aplikaciji za Android, uz spremanje omiljenih recepata.</p></div>
    @include('site._google-play', ['sirina' => 170, 'stil' => 'display:inline-block;flex-shrink:0;'])
</div>
@endunless
<h2 class="sec">Ostali kalkulatori</h2>
<div class="grid">
    @foreach ($ostali as $slug => $o)
        <a href="/kalkulatori/{{ $slug }}" class="card"><div class="body"><div class="ico">{{ $o['ico'] }}</div><h3>{{ $o['naziv'] }}</h3><p>{{ $o['opis'] }}</p>@if (($n = \App\Support\Pregledi::broj('kalkulator', $slug)) >= 0)<div class="meta" style="margin-top:auto;padding-top:8px;">@include('site._pregledi', ['pregleda' => $n, 'kratko' => true])</div>@endif</div></a>
    @endforeach
</div>
