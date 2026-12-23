@extends('site.layout', [
    'title' => 'Koliko krumpira po osobi — kalkulator za pire, pečeni krumpir i salatu',
    'description' => 'Koliko krumpira po osobi: oko 200–250 g neoguljenog krumpira za prilog. Kalkulator izračuna kilograme i broj krumpira za pire, pečeni, kuhani krumpir, krumpir salatu i pomfrit za tvoj broj osoba.',
    'nav' => 'kalkulatori',
    'narrow' => true,
    'ads' => true,
])

@section('content')
    <div class="crumbs"><a href="/">Kulinar.app</a> › <a href="/kalkulatori">Kalkulatori</a> › Krumpir</div>
    @include('site._kalkulator-naslov', ['h1' => '🥔 Koliko krumpira po osobi'])
    <p class="lead">
        Za prilog računaj <strong>200–250 g neoguljenog krumpira po osobi</strong>, što je jedan veći ili dva manja krumpira.
        Odaberi kako ga spremaš i za koliko osoba, a kalkulator izračuna koliko kilograma kupiti, koliko ostane nakon guljenja
        i što još treba uz njega.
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
                <label for="nacin">Krumpir</label>
                <select id="nacin">
                    <option value="pire" selected>pire</option>
                    <option value="peceni">pečeni u pećnici</option>
                    <option value="kuhani">kuhani (lešo, uz blitvu)</option>
                    <option value="salata">krumpir salata</option>
                    <option value="restani">restani (pržen s lukom)</option>
                    <option value="pomfrit">pomfrit (domaći)</option>
                    <option value="glavno">glavno jelo (zapečeni, musaka, gulaš)</option>
                </select>
            </div>
            <div>
                <label for="apetit">Apetit</label>
                <select id="apetit">
                    <option value="0.8">manji, uz puno drugih priloga</option>
                    <option value="1" selected>uobičajen</option>
                    <option value="1.25">dobri jedači</option>
                </select>
            </div>
        </div>
        <div class="hint" id="hint"></div>

        <table class="t" style="margin-top:22px;">
            <thead><tr><th>Što</th><th class="num">Količina</th></tr></thead>
            <tbody id="rows"></tbody>
        </table>
        <div class="note" id="savjet" style="margin:0 0 16px;"></div>
        <button type="button" class="btn ghost noprint" onclick="window.print()">Ispiši popis za kupnju</button>
    </div>

    <div class="prose">
        <h2>Koliko krumpira po osobi</h2>
        <p>
            Kalkulator računa s <strong>neoguljenim krumpirom</strong>, jer tako ga kupuješ. Guljenjem otpadne 15–20 % težine, a
            mladi krumpir koji se samo opere ili ostruže gubi manje. Srednji krumpir ima oko 150 g, veliki 200–250 g.
            Dijete do desetak godina računamo kao 0,6 odrasle porcije.
        </p>

        <h2>Brza tablica (prilog, neoguljeni krumpir)</h2>
        <table class="t">
            <thead><tr><th>Način</th><th class="num">Po osobi</th><th class="num">4 osobe</th><th class="num">10 osoba</th></tr></thead>
            <tbody>
                <tr><td>Pire</td><td class="num">250 g</td><td class="num">1 kg</td><td class="num">2,5 kg</td></tr>
                <tr><td>Pečeni krumpir</td><td class="num">250 g</td><td class="num">1 kg</td><td class="num">2,5 kg</td></tr>
                <tr><td>Kuhani krumpir</td><td class="num">200 g</td><td class="num">0,8 kg</td><td class="num">2 kg</td></tr>
                <tr><td>Krumpir salata</td><td class="num">200 g</td><td class="num">0,8 kg</td><td class="num">2 kg</td></tr>
                <tr><td>Restani krumpir</td><td class="num">250 g</td><td class="num">1 kg</td><td class="num">2,5 kg</td></tr>
                <tr><td>Domaći pomfrit</td><td class="num">250 g</td><td class="num">1 kg</td><td class="num">2,5 kg</td></tr>
                <tr><td>Glavno jelo s krumpirom</td><td class="num">350 g</td><td class="num">1,4 kg</td><td class="num">3,5 kg</td></tr>
            </tbody>
        </table>
        <p>Ako uz krumpir ide još jedan prilog (riža, tjestenina, mlinci), dovoljno je oko 150 g po osobi.</p>

        <h2>Koji krumpir za koje jelo</h2>
        <ul>
            <li><strong>Pire i njoki:</strong> brašnasti krumpir (često piše „za pire” ili „tip C”). Raspada se pri kuhanju, pa pire bude prozračan.</li>
            <li><strong>Salata i kuhani krumpir:</strong> čvrsti krumpir („za salatu”, „tip A”). Drži oblik nakon kuhanja i rezanja.</li>
            <li><strong>Pečeni, restani i pomfrit:</strong> univerzalni krumpir („tip B”). Izvana se lijepo zapeče, a iznutra je mekan.</li>
        </ul>

        <h2>Česta pitanja</h2>
        <h3>Koliko krumpira za pire za 10 osoba?</h3>
        <p>
            Oko 2,5 kg neoguljenog krumpira, uz oko 0,6 L mlijeka i 150 g maslaca. Ako je pire jedini prilog uz meso i umak,
            uzmi radije 3 kg, jer ga ljudi rado uzmu još.
        </p>
        <h3>Koliko kuhati krumpir?</h3>
        <p>
            Krumpir narezan na kocke od 3–4 cm kuha se 15–20 minuta od trenutka kad voda zakipi, a cijeli srednji krumpir u ljusci
            25–30 minuta. Gotov je kad nož ulazi bez otpora. Krumpir stavljaj u hladnu posoljenu vodu, da se skuha ravnomjerno.
        </p>
        <h3>Koliko dugo peći krumpir u pećnici?</h3>
        <p>
            Krumpir narezan na četvrtine peče se 40–50 minuta na 200 °C, uz jedno okretanje. Prije pečenja ga možeš 5 minuta
            prokuhati i ocijediti, pa je izvana hrskaviji. Za cijelo pečenje s mesom i povrćem pogledaj
            <a href="/kalkulatori/peka">kalkulator za peku</a> i <a href="/kalkulatori/pecenje">kalkulator pečenja</a>.
        </p>
        <h3>Koliko kalorija ima krumpir?</h3>
        <p>
            Kuhani krumpir ima oko 80–90 kcal na 100 g, pečeni s uljem oko 130–150 kcal, a pomfrit i do 300 kcal (izvor: <a href="https://fdc.nal.usda.gov/" target="_blank" rel="noopener">USDA FoodData Central</a>).
            Usporedbu nađi u <a href="/tablica-kalorija">tablici kalorija</a>.
        </p>
        <h3>Kako čuvati krumpir?</h3>
        <p>
            Na tamnom, suhom i hladnom mjestu (6–10 °C), ne u hladnjaku i ne uz luk, jer zajedno brže proklijaju. Zeleni dijelovi
            i klice sadrže solanin, pa ih izreži dublje. Kuhani krumpir traje u hladnjaku 3–4 dana.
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
    function ml(x) { return x >= 1000 ? nf.format(Math.round(x / 100) / 10) + ' L' : Math.max(50, Math.round(x / 50) * 50) + ' ml'; }
    function v(id) { return document.getElementById(id).value; }

    // g neoguljenog krumpira po odrasloj osobi; dodaci su po kg neoguljenog krumpira
    var NACINI = {
        pire:    { g: 250, tip: 'brašnasti', savjet: 'Krumpir kuhaj u posoljenoj vodi, ocijedi i odmah zgnječi s toplim mlijekom i maslacem. Ne miksaj ga štapnim mikserom, jer postane ljepljiv.',
                   dodaci: function (kg) { return [['Mlijeko (toplo)', ml(240 * kg)], ['Maslac', g(60 * kg)], ['Sol', pola(kg, 'žličic')], ['Muškatni oraščić', 'prstohvat']]; } },
        peceni:  { g: 250, tip: 'univerzalni', savjet: 'Peci na 200 °C 40–50 minuta u jednom sloju i jednom okreni. Ako je pleh pretrpan, krumpir se kuha na pari umjesto da se zapeče.',
                   dodaci: function (kg) { return [['Ulje ili mast', pola(3 * kg, 'žlic')], ['Sol', pola(1.5 * kg, 'žličic')], ['Ružmarin ili slatka paprika', 'po ukusu'], ['Češnjak', kom(3 * kg, 'češanj', 'češnja', 'češnjeva')]]; } },
        kuhani:  { g: 200, tip: 'čvrsti', savjet: 'Kocke od 3–4 cm kuhaj 15–20 minuta od vrenja. Stavi ih u hladnu posoljenu vodu, da se skuhaju ravnomjerno.',
                   dodaci: function (kg) { return [['Sol u vodu', pola(2 * kg, 'žličic')], ['Maslinovo ulje (za preliti)', pola(2 * kg, 'žlic')], ['Peršin', 'po ukusu']]; } },
        salata:  { g: 200, tip: 'čvrsti', savjet: 'Krumpir kuhaj u ljusci, oguli ga još toplog i začini dok je topao, jer tada najbolje upije ocat i ulje.',
                   dodaci: function (kg) { return [['Crveni luk', kom(1.5 * kg, 'glavica', 'glavice', 'glavica')], ['Ulje', pola(4 * kg, 'žlic')], ['Ocat (vinski ili jabučni)', pola(3 * kg, 'žlic')], ['Sol i papar', 'po ukusu']]; } },
        restani: { g: 250, tip: 'univerzalni', savjet: 'Krumpir prvo skuhaj u ljusci i ohladi, pa ga oguli, nareži i prži na masti s lukom. Sirov krumpir u tavi se slijepi i ne zapeče.',
                   dodaci: function (kg) { return [['Crveni luk', kom(2 * kg, 'glavica', 'glavice', 'glavica')], ['Mast ili ulje', pola(3 * kg, 'žlic')], ['Sol i papar', 'po ukusu']]; } },
        pomfrit: { g: 250, tip: 'univerzalni', savjet: 'Narezane štapiće namoči 30 minuta u hladnoj vodi i dobro ih osuši. Prži ih dvaput: 5–6 minuta na 160 °C, pa 2–3 minute na 180 °C.',
                   dodaci: function (kg) { return [['Ulje za prženje', 'oko 1,5–2 L u fritezi ili loncu'], ['Sol', 'po ukusu']]; } },
        glavno:  { g: 350, tip: 'ovisno o jelu', savjet: 'Za zapečeni krumpir i musaku uzmi čvrsti krumpir, a za gulaš brašnasti, jer malo zgusne umak.',
                   dodaci: function () { return []; } }
    };

    function calc() {
        var odrasli = Math.max(0, parseInt(v('odrasli'), 10) || 0), djeca = Math.max(0, parseInt(v('djeca'), 10) || 0),
            osobe = odrasli + 0.6 * djeca, n = NACINI[v('nacin')], ukupno = osobe * n.g * (+v('apetit')), kg = ukupno / 1000, rows = [];
        if (osobe) {
            rows.push(['Krumpir (neoguljeni)', g(ukupno)], ['Broj srednjih krumpira (oko 150 g)', kom(ukupno / 150, 'komad', 'komada', 'komada')],
                ['Nakon guljenja ostane', 'oko ' + g(ukupno * 0.83)]);
            rows = rows.concat(n.dodaci(kg));
        }
        document.getElementById('rows').innerHTML = rows.map(function (r) { return '<tr><td>' + r[0] + '</td><td class="num"><strong>' + r[1] + '</strong></td></tr>'; }).join('');
        document.getElementById('hint').innerHTML = osobe ? 'Po odrasloj osobi <strong>' + g(n.g * (+v('apetit'))) + '</strong> neoguljenog krumpira. Vrsta krumpira: <strong>' + n.tip + '</strong>.' : '';
        document.getElementById('savjet').innerHTML = osobe ? n.savjet : '';
    }
    ['nacin', 'apetit'].forEach(function (id) { document.getElementById(id).addEventListener('change', calc); });
    ['odrasli', 'djeca'].forEach(function (id) { document.getElementById(id).addEventListener('input', calc); });
    calc();
})();
</script>
@endpush
