@extends('site.layout', [
    'title' => 'Koliko tjestenine po osobi — kalkulator za X osoba',
    'description' => 'Koliko suhe tjestenine po osobi: oko 100 g za glavno jelo i 70 g za prilog. Kalkulator izračuna tjesteninu, pakiranja, vodu, sol i umak za tvoj broj osoba, i za svježu tjesteninu, tortelline i njoke.',
    'nav' => 'kalkulatori',
    'narrow' => true,
    'ads' => true,
])

@section('content')
    <div class="crumbs"><a href="/">Kulinar.app</a> › <a href="/kalkulatori">Kalkulatori</a> › Tjestenina</div>
    @include('site._kalkulator-naslov', ['h1' => '🍝 Koliko tjestenine po osobi'])
    <p class="lead">
        Za glavno jelo računaj oko <strong>100 g suhe tjestenine po osobi</strong>, a za prilog ili predjelo oko 70 g.
        Upiši koliko vas jede i kalkulator izračuna koliko tjestenine i pakiranja treba, koliko vode i soli ide u lonac i koliko umaka napraviti.
    </p>

    <div class="tool">
        <div class="red3">
            <div>
                <label for="odrasli">Odraslih</label>
                <input id="odrasli" type="number" min="0" step="1" value="4" inputmode="numeric">
            </div>
            <div>
                <label for="djeca">Djece (do 10 godina)</label>
                <input id="djeca" type="number" min="0" step="1" value="0" inputmode="numeric">
            </div>
            <div>
                <label for="obrok">Tjestenina je</label>
                <select id="obrok">
                    <option value="100" selected>glavno jelo</option>
                    <option value="125">glavno jelo, dobri jedači</option>
                    <option value="70">prilog ili predjelo</option>
                    <option value="25">u juhi</option>
                </select>
            </div>
            <div>
                <label for="vrsta">Vrsta</label>
                <select id="vrsta">
                    <option value="suha" selected>suha (špageti, penne, fusilli…)</option>
                    <option value="svjeza">svježa jajčana (tagliatelle, fettuccine)</option>
                    <option value="punjena">punjena (tortellini, ravioli)</option>
                    <option value="njoki">njoki</option>
                </select>
            </div>
            <div id="umakWrap">
                <label for="umak">Umak</label>
                <select id="umak">
                    <option value="rajcica" selected>umak od rajčice</option>
                    <option value="bolonjez">bolonjez (mesni)</option>
                    <option value="vrhnje">s vrhnjem (gljive, šunka)</option>
                    <option value="carbonara">carbonara</option>
                    <option value="pesto">pesto</option>
                    <option value="aglio">aglio e olio</option>
                    <option value="bez">bez umaka</option>
                </select>
            </div>
        </div>
        <div class="hint" id="hint"></div>

        <table class="t" style="margin-top:22px;">
            <thead><tr><th>Što</th><th class="num">Količina</th></tr></thead>
            <tbody id="rows"></tbody>
        </table>
        <div class="note" id="lonac" style="margin:0 0 16px;"></div>
        <button type="button" class="btn ghost noprint" onclick="window.print()">Ispiši popis za kupnju</button>
    </div>

    <div class="prose">
        <h2>Koliko tjestenine po osobi</h2>
        <p>
            Talijansko pravilo je <strong>80–100 g suhe tjestenine po osobi</strong> za prvo jelo. Kod nas je tjestenina najčešće
            glavno jelo, pa kalkulator za odraslog računa 100 g, za dobre jedače 125 g, a za prilog uz meso ili za predjelo 70 g.
            Dijete do desetak godina pojede otprilike pola do dvije trećine odrasle porcije, pa ga računamo kao 0,6 odraslog.
        </p>
        <p>
            Suha tjestenina kuhanjem upije vodu i otprilike se <strong>udvostruči</strong>: 100 g suhe daje oko 220–250 g kuhane.
            Svježa jajčana tjestenina već sadrži vodu, pa je za istu porciju treba oko 25 % više, a punjene tjestenine i njoka
            još više jer su teži.
        </p>

        <h2>Brza tablica (suha tjestenina, glavno jelo)</h2>
        <table class="t">
            <thead><tr><th>Osoba</th><th class="num">Tjestenina</th><th class="num">Pakiranja od 500 g</th><th class="num">Voda</th></tr></thead>
            <tbody>
                <tr><td>1</td><td class="num">100 g</td><td class="num">1/5</td><td class="num">1–2 L</td></tr>
                <tr><td>2</td><td class="num">200 g</td><td class="num">pola</td><td class="num">2 L</td></tr>
                <tr><td>4</td><td class="num">400 g</td><td class="num">1</td><td class="num">4 L</td></tr>
                <tr><td>6</td><td class="num">600 g</td><td class="num">1 i pol</td><td class="num">5–6 L</td></tr>
                <tr><td>10</td><td class="num">1 kg</td><td class="num">2</td><td class="num">2 lonca po 5 L</td></tr>
                <tr><td>20</td><td class="num">2 kg</td><td class="num">4</td><td class="num">u turama</td></tr>
            </tbody>
        </table>
        <p>Za prilog ili predjelo uzmi oko dvije trećine ovih količina.</p>

        <h2>Ostale vrste tjestenine</h2>
        <table class="t">
            <thead><tr><th>Vrsta</th><th class="num">Glavno jelo</th><th class="num">Prilog / predjelo</th></tr></thead>
            <tbody>
                <tr><td>Suha (špageti, penne, fusilli, makaruni)</td><td class="num">100 g</td><td class="num">70 g</td></tr>
                <tr><td>Svježa jajčana (tagliatelle, fettuccine)</td><td class="num">125 g</td><td class="num">90 g</td></tr>
                <tr><td>Punjena (tortellini, ravioli)</td><td class="num">150 g</td><td class="num">100 g</td></tr>
                <tr><td>Njoki</td><td class="num">200 g</td><td class="num">140 g</td></tr>
                <tr><td>Tjestenina za juhu (rezanci, zvjezdice)</td><td class="num" colspan="2">20–30 g po tanjuru</td></tr>
            </tbody>
        </table>

        <h2>Voda i sol</h2>
        <p>
            Tjestenina se kuha u puno vode: <strong>1 litra na 100 g</strong>, a najmanje 2 litre i za jednu porciju. U premalo vode
            temperatura padne kad ubaciš tjesteninu, ona se lijepi i škrob zgusne vodu. Soli se kad voda zakipi,
            <strong>oko 10 g soli na litru</strong> (jedna ravna žlica na 1,5 L). Ulje u vodu ne treba, samo povremeno promiješaj.
        </p>
        <p>
            Za više od kilograma tjestenine nemoj sve kuhati u jednom loncu. Kuhaj u dva lonca ili u turama: voda u velikom loncu
            dugo ponovno zakipi i tjestenina se raskuha izvana dok je iznutra još tvrda.
        </p>

        <h2>Česta pitanja</h2>
        <h3>Kako odmjeriti 100 g špageta bez vage?</h3>
        <p>
            Snop suhih špageta promjera kovanice od 2 eura (oko 2,5 cm) je otprilike 100 g, dakle jedna porcija za glavno jelo.
            Pakiranje od 500 g dovoljno je za 4–5 osoba ako je tjestenina glavno jelo, odnosno za 7 osoba ako je prilog.
        </p>
        <h3>Koliko dugo kuhati tjesteninu?</h3>
        <p>
            Koliko piše na pakiranju, ali probaj minutu ranije. <em>Al dente</em> tjestenina je mekana izvana i ima tanku čvrstu jezgru.
            Ako je dalje miješaš s umakom u tavi, ocijedi je minutu-dvije prije kraja jer se dokuha u umaku. Svježa tjestenina
            kuha se 2–4 minute, a njoki i punjena tjestenina su gotovi kad isplivaju.
        </p>
        <h3>Koliko kuhane tjestenine je jedna porcija?</h3>
        <p>
            Oko 220–250 g kuhane tjestenine odgovara 100 g suhe. Kalkulator iznad tablice ispiše i koliko ćeš kuhane tjestenine dobiti.
        </p>
        <h3>Što s ostatkom tjestenine?</h3>
        <p>
            Kuhana tjestenina u zatvorenoj posudi traje u hladnjaku 3–4 dana. Najbolje ju je čuvati odvojeno od umaka, malo
            premazanu uljem da se ne slijepi. Koliko traju ostala jela, piše u vodiču
            <a href="/vodici/koliko-hrana-traje-hladnjak-zamrzivac">koliko hrana traje u hladnjaku i zamrzivaču</a>.
        </p>
        <h3>Koliko kalorija ima tjestenina?</h3>
        <p>
            Suha tjestenina ima oko 350–370 kcal na 100 g, a kuhana oko 150–160 kcal na 100 g (izvor: <a href="https://fdc.nal.usda.gov/" target="_blank" rel="noopener">USDA FoodData Central</a>). Usporedbu s ostalim namirnicama
            nađi u <a href="/tablica-kalorija">tablici kalorija</a>.
        </p>

        <p>
            Ako tjestenina ide na veći ručak ili proslavu, ostatak hrane i pića izračunaj u kalkulatoru
            <a href="/kalkulatori/proslava">hrane za proslavu</a>.
        </p>
    </div>

    @include('site._ostali-kalkulatori')
@endsection

@push('scripts')
<style>
    .red3 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px 18px; }
    .red3 select, .red3 input { max-width: 100%; }
    .red3 input { max-width: 160px; }
    #rows .muted { font-weight: 400; opacity: .7; }
    @media (max-width: 760px) { .red3 { grid-template-columns: 1fr; } }
</style>
<script>
(function () {
    var nf = new Intl.NumberFormat('hr-HR', { maximumFractionDigits: 1 });
    function g(x) { return x >= 1000 ? nf.format(Math.round(x / 50) / 20) + ' kg' : Math.round(x / 5) * 5 + ' g'; }
    function kom(x, j1, j2, j5) { x = Math.max(1, Math.round(x)); var z = x % 10, s = x % 100; return x + ' ' + (z === 1 && s !== 11 ? j1 : z >= 2 && z <= 4 && (s < 12 || s > 14) ? j2 : j5); }
    function pola(x, j) { var v = Math.max(0.5, Math.round(x * 2) / 2); return nf.format(v) + ' ' + (v === 1 ? j + 'a' : v < 5 || v % 1 ? j + 'e' : j + 'a'); }
    function ml(x) { return x >= 1000 ? nf.format(Math.round(x / 100) / 10) + ' L' : Math.max(50, Math.round(x / 50) * 50) + ' ml'; }
    function v(id) { return document.getElementById(id).value; }

    // faktor = koliko puta više od suhe tjestenine za istu porciju; pak = uobičajeno pakiranje u g; kuhano = težina kuhane po g
    var VRSTE = {
        suha:    { naziv: 'Suha tjestenina', faktor: 1,    pak: 500, kuhano: 2.3 },
        svjeza:  { naziv: 'Svježa jajčana tjestenina', faktor: 1.25, pak: 250, kuhano: 1.6 },
        punjena: { naziv: 'Punjena tjestenina (tortellini, ravioli)', faktor: 1.5, pak: 250, kuhano: 1.2 },
        njoki:   { naziv: 'Njoki', faktor: 2,    pak: 500, kuhano: 1.05 }
    };

    function umak(vrsta, p) { // p = broj "punih porcija glavnog jela"
        switch (vrsta) {
            case 'rajcica': return [['Pasirana rajčica (passata)', ml(100 * p)], ['Češnjak', kom(0.5 * p, 'češanj', 'češnja', 'češnjeva')], ['Maslinovo ulje', pola(0.5 * p, 'žlic')], ['Parmezan ili grana padano', g(10 * p)]];
            case 'bolonjez': return [['Mljeveno meso (junetina ili mješano)', g(100 * p)], ['Pasirana rajčica (passata)', ml(100 * p)], ['Crveni luk', kom(0.25 * p, 'glavica', 'glavice', 'glavica')], ['Mrkva', kom(0.25 * p, 'komad', 'komada', 'komada')], ['Parmezan ili grana padano', g(10 * p)]];
            case 'vrhnje': return [['Vrhnje za kuhanje', ml(80 * p)], ['Gljive ili šunka', g(60 * p)], ['Parmezan ili grana padano', g(10 * p)]];
            case 'carbonara': return [['Jaja (žumanjci)', kom(1 * p, 'žumanjak', 'žumanjka', 'žumanjaka')], ['Guanciale ili panceta', g(40 * p)], ['Pecorino ili parmezan', g(20 * p)]];
            case 'pesto': return [['Pesto', g(25 * p)], ['Parmezan ili grana padano', g(5 * p)]];
            case 'aglio': return [['Maslinovo ulje', pola(1.5 * p, 'žlic')], ['Češnjak', kom(1 * p, 'češanj', 'češnja', 'češnjeva')], ['Ljuta papričica (peperoncino)', 'po ukusu'], ['Peršin', 'pola vezice na 4 osobe']];
        }
        return [];
    }

    function calc() {
        var odrasli = Math.max(0, parseInt(v('odrasli'), 10) || 0), djeca = Math.max(0, parseInt(v('djeca'), 10) || 0),
            osobe = odrasli + 0.6 * djeca, porcija = +v('obrok'), vr = VRSTE[v('vrsta')], juha = porcija === 25;
        document.getElementById('umakWrap').style.display = juha ? 'none' : '';

        var suho = osobe * porcija, tj = suho * vr.faktor, rows = [];
        var pak = Math.max(0.5, Math.ceil(tj / vr.pak * 2) / 2);
        rows.push([vr.naziv, g(tj)], ['Pakiranja od ' + vr.pak + ' g', nf.format(pak)]);

        if (!juha) {
            var voda = Math.max(2, Math.ceil(tj / 100)), sol = voda * 10;
            rows.push(['Voda za kuhanje', voda + ' L'], ['Sol u vodu', sol + ' g <span class="muted">(oko ' + pola(sol / 15, 'žlic') + ')</span>']);
            rows = rows.concat(umak(v('umak'), osobe * porcija / 100));
        }

        document.getElementById('rows').innerHTML = osobe ? rows.map(function (r) { return '<tr><td>' + r[0] + '</td><td class="num"><strong>' + r[1] + '</strong></td></tr>'; }).join('') : '';

        var hint = '';
        if (osobe) {
            hint = juha ? 'U juhu ide oko 20–30 g tjestenine po tanjuru, ukupno <strong>' + g(tj) + '</strong>.'
                : 'Po odrasloj osobi <strong>' + g(porcija * vr.faktor) + '</strong>' + (djeca ? ', po djetetu oko ' + g(0.6 * porcija * vr.faktor) : '') +
                  '. Kuhane dobiješ oko <strong>' + g(tj * vr.kuhano) + '</strong>.';
        }
        document.getElementById('hint').innerHTML = hint;

        var l = '';
        if (osobe && !juha) {
            var voda2 = Math.max(2, Math.ceil(tj / 100));
            l = voda2 > 6 ? '<strong>Kuhaj u ' + Math.ceil(voda2 / 6) + ' lonca ili u turama</strong> (najviše oko 600 g tjestenine u loncu od 6–8 L), inače voda predugo ponovno zakipi.'
                : '<strong>Lonac: barem ' + Math.ceil(voda2 * 1.4) + ' L</strong>, da voda ne iskipi.';
            l += ' Sol dodaj kad voda zakipi, a tjesteninu kušaj minutu prije vremena s pakiranja.';
        }
        document.getElementById('lonac').innerHTML = l;
    }
    ['obrok', 'vrsta', 'umak'].forEach(function (id) { document.getElementById(id).addEventListener('change', calc); });
    ['odrasli', 'djeca'].forEach(function (id) { document.getElementById(id).addEventListener('input', calc); });
    calc();
})();
</script>
@endpush
