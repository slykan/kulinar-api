@extends('site.layout', [
    'title' => 'Kalkulator sarme — koliko mesa, riže i kupusa za X osoba',
    'description' => 'Upiši broj osoba ili sarmi i dobiješ koliko mljevenog mesa, riže, glavica kiselog kupusa i suhog mesa treba. Npr. za 10 osoba: oko 40 sarmi, 1,7 kg mesa i 2–3 glavice kupusa.',
    'nav' => 'kalkulatori',
    'narrow' => true,
    'ads' => true,
])

@section('content')
    <div class="crumbs"><a href="/">Kulinar.app</a> › <a href="/kalkulatori">Kalkulatori</a> › Sarma</div>
    @include('site._kalkulator-naslov', ['h1' => '🥬 Kalkulator sarme'])
    <p class="lead">Upiši koliko ljudi jede i koliko je tko gladan, a kalkulator izračuna broj sarmi, mljeveno meso, rižu, glavice kiselog kupusa, suho meso i začine. Osnova je naš <a href="/recepti/sarma-od-kiselog-kupusa">recept za sarmu</a>.</p>

    <div class="tool">
        <div class="red3">
            <div>
                <label for="osobe">Broj osoba</label>
                <input id="osobe" type="number" min="1" step="1" value="6" inputmode="numeric">
            </div>
            <div>
                <label for="po">Sarmi po osobi</label>
                <select id="po">
                    <option value="3">3 — uz druga jela</option>
                    <option value="4" selected>4 — glavno jelo</option>
                    <option value="5">5 — dobri jedači</option>
                    <option value="6">6 — i za sutra</option>
                </select>
            </div>
            <div>
                <label for="vel">Veličina sarme</label>
                <select id="vel">
                    <option value="40">manje (oko 40 g nadjeva)</option>
                    <option value="50" selected>srednje (oko 50 g)</option>
                    <option value="70">velike (oko 70 g)</option>
                </select>
            </div>
            <div>
                <label for="meso">Meso</label>
                <select id="meso">
                    <option value="mix" selected>pola svinjsko, pola juneće</option>
                    <option value="svinj">samo svinjsko</option>
                </select>
            </div>
        </div>
        <div class="hint" id="hint"></div>

        <table class="t" style="margin-top:22px;">
            <thead><tr><th>Sastojak</th><th class="num">Količina</th></tr></thead>
            <tbody id="rows"></tbody>
        </table>
        <div class="note" id="lonac" style="margin:0 0 16px;"></div>
        <button type="button" class="btn ghost noprint" onclick="window.print()">Ispiši popis za kupnju</button>
    </div>

    <div class="prose">
        <h2>Kako kalkulator računa</h2>
        <p>
            Polazi od broja sarmi: broj osoba × sarmi po osobi. Nadjev je oko <strong>80 % mesa</strong>, a ostalo su
            riža, luk i jaje, pa za 4 srednje sarme po osobi treba oko 170 g mesa. Riže ide <strong>100 g na 1 kg mesa</strong>.
            Ako staviš više, sarme budu tvrđe i nadjev se raspada jer riža upije sok.
        </p>
        <p>
            Kod kupusa računamo s prosječnom glavicom kiselog kupusa od oko <strong>20 upotrebljivih listova</strong> i dodajemo
            10 % rezerve za listove koji puknu. Velike listove možeš prerezati na pola po rebru i dobiti dvije manje sarme.
            Uz listove treba i nasjeckani kupus za dno i vrh lonca, pa kalkulator broji pola glavice više.
        </p>

        <h2>Brza tablica</h2>
        <table class="t">
            <thead><tr><th>Osoba</th><th class="num">Sarmi</th><th class="num">Mljeveno meso</th><th class="num">Riža</th><th class="num">Glavice kupusa</th></tr></thead>
            <tbody>
                <tr><td>4</td><td class="num">16</td><td class="num">0,7 kg</td><td class="num">70 g</td><td class="num">1–2</td></tr>
                <tr><td>6</td><td class="num">24</td><td class="num">1 kg</td><td class="num">100 g</td><td class="num">2</td></tr>
                <tr><td>10</td><td class="num">40</td><td class="num">1,7 kg</td><td class="num">170 g</td><td class="num">3</td></tr>
                <tr><td>20</td><td class="num">80</td><td class="num">3,3 kg</td><td class="num">330 g</td><td class="num">5–6</td></tr>
                <tr><td>40</td><td class="num">160</td><td class="num">6,6 kg</td><td class="num">660 g</td><td class="num">9–10</td></tr>
            </tbody>
        </table>
        <p>Tablica je za 4 srednje sarme po osobi. Za svadbe i velika slavlja gdje je sarma jedno od više jela dovoljno je 2–3 po osobi.</p>

        <h2>Ukratko, postupak</h2>
        <ol>
            <li>Listove odvoji od glavice, prejako kisele kratko isperi i stanji im debelo rebro.</li>
            <li>Pola luka kratko popirjaj i ohladi, pa izmiješaj s mesom, opranom rižom, češnjakom, jajetom, paprikom, solju i paprom.</li>
            <li>Na svaki list stavi žlicu nadjeva, preklopi donji dio, pa bočne strane i čvrsto smotaj.</li>
            <li>Na dno lonca stavi pola nasjeckanog kupusa, složi sarme i suho meso, prekrij ostatkom kupusa i nalij vode da sve prekrije.</li>
            <li>Kuhaj poklopljeno na laganoj vatri 2,5–3 sata, lonac ne miješaj nego ga protresi. Na kraju dodaj zaprešku.</li>
        </ol>

        <h2>Česta pitanja</h2>
        <h3>Koliki lonac mi treba?</h3>
        <p>
            Gruba računica: <strong>1 litra lonca na 3–4 srednje sarme</strong>, jer uz sarme ide i kupus, suho meso i voda.
            Za 24 sarme treba lonac od barem 7–8 litara, za 40 sarmi 12 litara ili dva lonca. Kalkulator ti ispod tablice
            napiše procjenu za tvoju količinu.
        </p>
        <h3>Može li se sarma napraviti unaprijed?</h3>
        <p>
            Može, i bolja je drugi dan. Ohlađenu sarmu drži u hladnjaku do 3 dana, a u zamrzivaču 2–3 mjeseca. Podgrij je
            polako, bez miješanja, i pusti da prokuha. Zato se za blagdane sarma često kuha dan ili dva ranije.
        </p>
        <h3>Što ako je kupus preslan ili prekiseo?</h3>
        <p>
            Listove prije punjenja ostavi pola sata u hladnoj vodi i jednom je promijeni. U tom slučaju u nadjev stavi malo više
            soli nego inače, jer kupus više neće puštati sol u jelo. Ako je kupus blag, sol u nadjevu smanji.
        </p>
        <h3>Svinjsko, juneće ili mješano meso?</h3>
        <p>
            Najčešće je pola-pola: svinjetina daje masnoću i sočnost, junetina okus i čvrstoću. Samo svinjsko meso je mekše
            i masnije. Meso ne smije biti posve posno, inače je nadjev suh. Dobar omjer je oko 20 % masnoće, npr. mljeveni
            vrat ili lopatica.
        </p>
        <h3>Treba li riža biti kuhana?</h3>
        <p>
            Ne. Sirova riža skuha se u sarmi tijekom tri sata kuhanja i upija sok iz mesa. Kuhana riža se raspadne i nadjev bude kašast.
        </p>

        <p>
            Kiseli kupus za sarmu možeš ukiseliti i sam, a koliko soli treba izračunaj u kalkulatoru
            <a href="/kalkulatori/kiseli-kupus">kiselog kupusa</a>. Ako je sarma dio blagdanskog ručka, pogledaj i vodič
            <a href="/vodici/advent-badnjak-bozic-stara-godina-jelovnik">jelovnik za Badnjak, Božić i Staru godinu</a> i
            kalkulator <a href="/kalkulatori/proslava">hrane za proslavu</a>. S kiselim kupusom odlično idu i
            <a href="/recepti/buncek-s-kiselim-kupusom">buncek s kiselim kupusom</a> i
            <a href="/recepti/dimljene-kobasice-s-kiselim-kupusom-i-krumpirom">dimljene kobasice s kiselim kupusom i krumpirom</a>.
        </p>
    </div>

    @include('site._ostali-kalkulatori')
@endsection

@push('scripts')
<style>
    .red3 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px 18px; }
    .red3 select, .red3 input { max-width: 100%; }
    .red3 input { max-width: 160px; }
    @media (max-width: 760px) { .red3 { grid-template-columns: 1fr; } }
</style>
<script>
(function () {
    var nf = new Intl.NumberFormat('hr-HR', { maximumFractionDigits: 1 });
    function g(x) { return x >= 1000 ? nf.format(Math.round(x / 50) / 20) + ' kg' : Math.round(x / 5) * 5 + ' g'; }
    function kom(x, j1, j2, j5) { x = Math.max(1, Math.round(x)); var z = x % 10, s = x % 100; return x + ' ' + (z === 1 && s !== 11 ? j1 : z >= 2 && z <= 4 && (s < 12 || s > 14) ? j2 : j5); }
    function pola(x, j) { var v = Math.max(0.5, Math.round(x * 2) / 2); return nf.format(v) + ' ' + (v === 1 ? j + 'a' : v < 5 || v % 1 ? j + 'e' : j + 'a'); }
    function v(id) { return document.getElementById(id).value; }
    function calc() {
        var osobe = Math.max(0, parseInt(v('osobe'), 10) || 0), po = +v('po'), vel = +v('vel'),
            sarmi = osobe * po, f = sarmi * vel / 50 / 24; // f = koliko puta osnovni recept (24 sarme po 50 g)
        var meso = 1000 * f, rows = [];
        if (v('meso') === 'mix') {
            rows.push(['Mljeveno svinjsko meso', g(meso / 2)], ['Mljeveno juneće meso', g(meso / 2)]);
        } else {
            rows.push(['Mljeveno svinjsko meso', g(meso)]);
        }
        var listovi = Math.ceil(sarmi * 1.1), glavice = Math.ceil((listovi / 20 + 0.5) * 2) / 2;
        rows.push(
            ['Riža (sirova)', g(100 * f)],
            ['Kiseli kupus', nf.format(glavice) + (glavice === 1 ? ' glavica' : glavice < 5 ? ' glavice' : ' glavica') + ' (' + kom(listovi, 'list', 'lista', 'listova') + ')'],
            ['Suha rebra ili suha slanina', g(300 * f)],
            ['Crveni luk', kom(2 * f, 'glavica', 'glavice', 'glavica')],
            ['Češnjak', kom(3 * f, 'češanj', 'češnja', 'češnjeva')],
            ['Jaja', kom(f, 'jaje', 'jaja', 'jaja')],
            ['Slatka mljevena paprika', pola(2 * f, 'žličic')],
            ['Sol (u nadjev)', pola(f, 'žličic')],
            ['Mljeveni papar', pola(0.5 * f, 'žličic')],
            ['Lovor', kom(2 * f, 'list', 'lista', 'listova')],
            ['Ulje', pola(2 * f, 'žlic')],
            ['Brašno (zaprška)', pola(f, 'žlic')],
            ['Pasirana rajčica (po želji)', Math.round(200 * f / 50) * 50 + ' ml']
        );
        document.getElementById('rows').innerHTML = rows.map(function (r) { return '<tr><td>' + r[0] + '</td><td class="num"><strong>' + r[1] + '</strong></td></tr>'; }).join('');
        document.getElementById('hint').innerHTML = osobe ? 'Ukupno <strong>' + kom(sarmi, 'sarma', 'sarme', 'sarmi') + '</strong>, oko ' + g(sarmi * vel * 1.15) + ' nadjeva.' : '';
        var l = Math.max(3, Math.ceil(sarmi / 3.2));
        document.getElementById('lonac').innerHTML = '<strong>Lonac: oko ' + l + ' L</strong>' + (l > 15 ? ' (ili dva manja lonca)' : '') +
            '. Kuhanje 2,5–3 sata na laganoj vatri, a sarma je najbolja drugi dan.';
    }
    ['po', 'vel', 'meso'].forEach(function (id) { document.getElementById(id).addEventListener('change', calc); });
    document.getElementById('osobe').addEventListener('input', calc);
    calc();
})();
</script>
@endpush
