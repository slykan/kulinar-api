@extends('site.layout', [
    'title' => 'Tablica kalorija i ugljikohidrata na 100 g — hrana i pića',
    'description' => 'Kalorije, ugljikohidrati, šećeri, vlakna, bjelančevine i masti na 100 g za '.$ukupno.' namirnica i pića: kruh, meso, suhomesnato, povrće, voće, mliječni proizvodi, pivo, vino i rakija. S pretragom i preračunom na tvoju količinu.',
    'nav' => 'kalorije',
    'oglasMjesto' => 'kalkulatori',
    'ads' => true,
])

@section('content')
    <div class="crumbs"><a href="/">Kulinar.app</a> › Tablica kalorija</div>
    <div class="naslov-red">
        <h1 class="title">🍽️ Tablica kalorija i ugljikohidrata</h1>
        @include('site._podijeli', ['naslov' => 'Tablica kalorija i ugljikohidrata — Kulinar.app', 'tekst' => 'Kalorije, ugljikohidrati, bjelančevine i masti na 100 g za '.$ukupno.' namirnica i pića.'])
    </div>
    @if (isset($pregleda))<p class="ocjena-sazetak">@include('site._pregledi')</p>@endif
    <p class="lead">Kalorije (kcal), ugljikohidrati (UH), šećeri, vlakna, bjelančevine i masti za {{ $ukupno }} namirnica i pića, na 100 g. Upiši naziv da brže nađeš namirnicu, a ako upišeš svoju količinu, sve vrijednosti se preračunaju.</p>
    <p class="izvori-link">📚 Izvor podataka: <a href="https://fdc.nal.usda.gov/" target="_blank" rel="noopener">USDA FoodData Central</a> · <a href="#odakle-podaci">više o izvoru</a></p>

    <div class="tool kal-alat noprint">
        <div class="kal-red">
            <div>
                <label for="trazi">Traži namirnicu</label>
                <input id="trazi" type="search" placeholder="npr. kruh, pivo, banana" autocomplete="off">
            </div>
            <div>
                <label for="grama">Količina</label>
                <input id="grama" type="number" min="1" step="10" value="100" inputmode="decimal"> <span style="color:var(--muted);margin-left:4px;">g / ml</span>
            </div>
        </div>
        <div class="kal-kat" id="kat">
            <button type="button" class="on" data-k="">Sve</button>
            @foreach (array_keys($tablica) as $i => $kat)
                <button type="button" data-k="k{{ $i }}">{{ $kat }}</button>
            @endforeach
        </div>
        <div class="hint" id="info"></div>
    </div>

    <div id="tablice">
        @foreach ($tablica as $kat => $redovi)
            <section class="kal-sek" data-k="k{{ $loop->index }}">
                <h2 class="sec"><span>{{ $kat }} <small class="kal-na" style="font-size:.6em;font-weight:700;color:var(--muted);letter-spacing:0">/100 g</small></span></h2>
                <div class="kal-scroll">
                    <table class="t kal">
                        <thead><tr>
                            <th>Namirnica</th>
                            <th class="num">kcal</th>
                            <th class="num">UH g</th>
                            <th class="num">šećeri g</th>
                            <th class="num">vlakna g</th>
                            <th class="num">bjelanč. g</th>
                            <th class="num">masti g</th>
                        </tr></thead>
                        <tbody>
                            @foreach ($redovi as $r)
                                <tr data-n="{{ mb_strtolower($r['n']) }}">
                                    <td>{{ $r['n'] }}</td>
                                    <td class="num" data-v="{{ $r['kcal'] }}"><strong>{{ $r['kcal'] }}</strong></td>
                                    @foreach (['uh', 'sec', 'vl', 'prot', 'mast'] as $p)
                                        <td class="num" data-v="{{ $r[$p] ?? '' }}">{{ $r[$p] === null ? '–' : number_format($r[$p], 1, ',', '') }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endforeach
        <p class="hint" id="nista" style="display:none;">Nema namirnice s tim nazivom. Pokušaj s kraćim pojmom, npr. „sir” umjesto „sir gauda”.</p>
    </div>

    <div class="prose" style="margin-top:36px;">
        <h2>Kako čitati tablicu</h2>
        <ul>
            <li><strong>Sve vrijednosti su na 100 g</strong> jestivog dijela. Kod pića 100 g je praktički 100 ml, pa je za čašu vina od 1,5 dl dovoljno upisati 150.</li>
            <li><strong>kcal</strong> su kilokalorije, ono što se u svakodnevnom govoru zove „kalorije”. Za kilodžule (kJ) pomnoži s 4,184.</li>
            <li><strong>UH</strong> su ukupni ugljikohidrati, a <strong>šećeri</strong> su dio njih. Kod etiketa u EU vlakna se ne ubrajaju u ugljikohidrate, pa su <strong>neto UH</strong> (UH minus vlakna) usporedivi s onim što piše na pakiranju.</li>
            <li><strong>Sirovo i kuhano nije isto.</strong> Riža, tjestenina i mahunarke kuhanjem upiju vodu, pa 100 g kuhane riže ima otprilike trećinu kalorija suhe. Meso pečenjem izgubi vodu, pa 100 g pečenog mesa ima više kalorija od 100 g sirovog.</li>
            <li><strong>Alkohol</strong> ima 7 kcal po gramu i nije ni ugljikohidrat ni mast. Zato rakija ima 231 kcal na 100 ml, a u stupcima UH i masti stoji nula.</li>
        </ul>

        <h2>Brze usporedbe</h2>
        <table class="t">
            <thead><tr><th>Porcija</th><th class="num">kcal</th><th class="num">UH</th></tr></thead>
            <tbody>
                @foreach ($primjeri as [$opis, $kcal, $uh])
                    <tr><td>{{ $opis }}</td><td class="num">{{ $kcal }}</td><td class="num">{{ $uh }} g</td></tr>
                @endforeach
            </tbody>
        </table>

        <h2 id="odakle-podaci">Odakle su podaci</h2>
        <p>
            Vrijednosti su iz baze <strong><a href="https://fdc.nal.usda.gov/" target="_blank" rel="noopener">USDA FoodData Central (SR Legacy)</a></strong> američkog Ministarstva poljoprivrede, jedne
            od najvećih javnih baza nutritivnih vrijednosti. Za domaće proizvode kojih u bazi nema uzeli smo najsličniju
            namirnicu (npr. suha kobasica s paprikom umjesto kulena), pa je vrijednost okvirna. Pakirani proizvodi
            razlikuju se od proizvođača do proizvođača, pa je za njih točniji podatak na etiketi.
        </p>
        <p>
            Tablica služi za informaciju i planiranje obroka, a nije zamjena za savjet liječnika ili nutricionista, osobito
            kod dijabetesa i posebnih prehrana.
        </p>
        <p>
            Koliko hrane i pića treba za goste izračunaj u kalkulatoru <a href="/kalkulatori/proslava">hrane i pića za proslavu</a>,
            a sve ostale alate nađi među <a href="/kalkulatori">kalkulatorima</a>.
        </p>
    </div>
@endsection

@push('scripts')
<style>
    .kal-red { display: grid; grid-template-columns: 1.6fr 1fr; gap: 16px 18px; }
    .kal-red input { max-width: 100%; }
    .kal-red #grama { max-width: 140px; }
    .kal-kat { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 18px; }
    .kal-kat button { font: inherit; font-size: .85rem; padding: 7px 12px; border-radius: 999px; border: 1px solid var(--line); background: var(--bg); color: var(--muted); cursor: pointer; }
    .kal-kat button.on, .kal-kat button:hover { border-color: var(--o); color: var(--text); }
    .kal-kat button.on { background: var(--ol); }
    .kal-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    table.kal { min-width: 640px; font-size: .93rem; }
    table.kal th, table.kal td { padding: 9px 10px; }
    table.kal th:first-child, table.kal td:first-child { position: sticky; left: 0; background: var(--bg); }
    table.kal tbody tr:hover td { background: var(--card); }
    @media (max-width: 760px) { .kal-red { grid-template-columns: 1fr; } }
    @media print { .kal-sek { display: block !important; } table.kal tr { display: table-row !important; } }
</style>
<script>
(function () {
    var trazi = document.getElementById('trazi'), grama = document.getElementById('grama'), kat = '',
        sek = [].slice.call(document.querySelectorAll('.kal-sek')),
        nf1 = new Intl.NumberFormat('hr-HR', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
    function norm(s) { return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/g, 'd'); }
    function filtriraj() {
        var q = norm(trazi.value.trim()), vidljivo = 0;
        sek.forEach(function (s) {
            var n = 0, okKat = !kat || s.dataset.k === kat;
            s.querySelectorAll('tbody tr').forEach(function (tr) {
                var ok = okKat && (!q || norm(tr.dataset.n).indexOf(q) !== -1);
                tr.style.display = ok ? '' : 'none';
                if (ok) n++;
            });
            s.style.display = n ? '' : 'none';
            vidljivo += n;
        });
        document.getElementById('nista').style.display = vidljivo ? 'none' : '';
        document.getElementById('info').textContent = 'Prikazano: ' + vidljivo + '. Vrijednosti su za ' + (parseFloat(grama.value) || 100) + ' g.';
    }
    function preracunaj() {
        var f = (parseFloat(String(grama.value).replace(',', '.')) || 100) / 100;
        document.querySelectorAll('table.kal td[data-v]').forEach(function (td) {
            var v = td.dataset.v;
            if (v === '') return;
            v = parseFloat(v) * f;
            td.innerHTML = td.cellIndex === 1 ? '<strong>' + Math.round(v) + '</strong>' : nf1.format(v);
        });
        document.querySelectorAll('table.kal thead th:first-child').forEach(function (th) { th.textContent = 'Namirnica (' + (Math.round(f * 100)) + ' g)'; });
        document.querySelectorAll('.kal-na').forEach(function (s) { s.textContent = '/' + Math.round(f * 100) + ' g'; });
        filtriraj();
    }
    document.getElementById('kat').addEventListener('click', function (e) {
        var b = e.target.closest('button');
        if (!b) return;
        kat = b.dataset.k;
        this.querySelectorAll('button').forEach(function (x) { x.classList.toggle('on', x === b); });
        filtriraj();
    });
    trazi.addEventListener('input', filtriraj);
    grama.addEventListener('input', preracunaj);
    if (grama.value && grama.value !== '100') preracunaj();   // preglednik vrati upisanu količinu nakon povratka na stranicu
    filtriraj();
})();
</script>
@endpush
