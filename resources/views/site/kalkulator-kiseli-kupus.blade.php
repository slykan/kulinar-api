@extends('site.layout', [
    'title' => 'Kalkulator kiselog kupusa — koliko soli na kg kupusa',
    'description' => 'Koliko soli za ribani kiseli kupus ili glavice u bačvi, koliko vode za salamuru i kolika posuda treba. Npr. 20 kg ribanca: 400–500 g soli, posuda od oko 26 litara.',
    'nav' => 'kalkulatori',
    'narrow' => true,
    'ads' => true,
])

@section('content')
    <div class="crumbs"><a href="/">Kulinar.app</a> › <a href="/kalkulatori">Kalkulatori</a> › Kiseli kupus</div>
    @include('site._kalkulator-naslov', ['h1' => '🥬 Kalkulator kiselog kupusa'])
    <p class="lead">Odaberi ribani kupus ili cijele glavice, upiši koliko kupusa imaš, a kalkulator izračuna sol, vodu za salamuru, začine i kolika ti posuda treba.</p>

    <div class="tool">
        <div class="red3">
            <div>
                <label for="nacin">Način</label>
                <select id="nacin">
                    <option value="ribanac" selected>Ribani kupus (ribanac)</option>
                    <option value="glavice">Cijele glavice u salamuri</option>
                </select>
            </div>
            <div>
                <label for="kg">Kupus, očišćen</label>
                <input id="kg" type="number" min="1" step="1" value="20" inputmode="decimal"> <span style="color:var(--muted);margin-left:4px;">kg</span>
            </div>
            <div>
                <label for="sol">Slanost</label>
                <select id="sol"></select>
            </div>
        </div>
        <div class="hint" id="hint"></div>

        <table class="t" style="margin-top:22px;">
            <thead><tr><th>Što</th><th class="num">Omjer</th><th class="num">Količina</th></tr></thead>
            <tbody id="rows"></tbody>
        </table>
        <div class="note" id="posuda" style="margin:0 0 16px;"></div>
        <button type="button" class="btn ghost noprint" onclick="window.print()">Ispiši</button>
    </div>

    <div class="prose">
        <h2>Koliko soli: ribanac</h2>
        <p>
            Kod ribanog kupusa sol se računa na <strong>masu očišćenog, naribanog kupusa</strong>: 2–2,5 %, odnosno 20–25 g
            soli na kilogram. Sol izvuče sok iz kupusa i on postane salamura u kojoj kupus fermentira. Vodu ne dodaješ,
            osim ako sutradan sok ne prekriva kupus. Tada doliješ salamuru od 20 g soli na litru prokuhane i ohlađene vode.
        </p>
        <table class="t">
            <thead><tr><th>Kupus (očišćen)</th><th class="num">Sol 2 %</th><th class="num">Sol 2,5 %</th></tr></thead>
            <tbody>
                <tr><td>5 kg</td><td class="num">100 g</td><td class="num">125 g</td></tr>
                <tr><td>10 kg</td><td class="num">200 g</td><td class="num">250 g</td></tr>
                <tr><td>20 kg</td><td class="num">400 g</td><td class="num">500 g</td></tr>
                <tr><td>50 kg</td><td class="num">1 kg</td><td class="num">1,25 kg</td></tr>
                <tr><td>100 kg</td><td class="num">2 kg</td><td class="num">2,5 kg</td></tr>
            </tbody>
        </table>
        <p>Blaži kupus (2 %) brže kiseli i bolji je za salatu, slaniji (2,5 %) sporije kiseli, čvršći je i bolje se drži do proljeća.</p>

        <h2>Koliko soli: glavice u bačvi</h2>
        <p>
            Cijele glavice ne puštaju dovoljno soka, pa se zalijevaju <strong>salamurom</strong>. Ovdje se sol računa na vodu,
            ne na kupus. Uobičajeno je 30–50 g soli na litru vode. Kalkulator nudi tri jačine, a srednja (40 g/L) je
            najčešći izbor. Glavicama se izdubi kocen i u rupu stavi malo soli, pa se slažu u bačvu otvorom prema gore.
            Vode treba oko 0,6 L po kilogramu kupusa, ovisno o tome koliko gusto složiš glavice. Važno je samo da salamura
            sve prekrije.
        </p>
        <p>
            Glavice se tijekom fermentacije „pretaču”: svakih nekoliko dana salamura se odozdo istoči i prelije odozgo,
            da sol i kiselina budu jednake u cijeloj bačvi. Gotove su nakon 4–6 tjedana.
        </p>

        <h2>Kolika posuda treba</h2>
        <ul>
            <li><strong>Ribanac:</strong> dobro nagnječeni kupus zauzme otprilike litru po kilogramu. Uz prostor za salamuru, tanjur i uteg računaj <strong>1,3 L posude po kg</strong>.</li>
            <li><strong>Glavice:</strong> između njih ostaje puno mjesta za salamuru, pa računaj oko <strong>2 L bačve po kg</strong> kupusa.</li>
        </ul>
        <p>Posuda neka bude kamenica, keramika, staklo, inox ili plastična bačva za hranu. Običan metal i pocinčano posuđe ne idu, jer ih kiselina nagriza.</p>

        <h2>Česta pitanja</h2>
        <h3>Koja sol za kiseli kupus?</h3>
        <p>
            Sol bez joda, krupna morska ili kamena. Jodirana sol neće pokvariti kupus, ali mnogi smatraju da kupus s njom
            bude mekši i tamniji. Sol uvijek izvaži: žlica soli može biti i 15 i 25 grama.
        </p>
        <h3>Koliko kupusa kupiti?</h3>
        <p>
            Kad skineš vanjske listove i izrežeš kocen, ostane oko 85 % mase. Kalkulator zato pokazuje i koliko otprilike
            neočišćenog kupusa trebaš kupiti. Prosječna glavica kasnog kupusa teži 2–3 kg.
        </p>
        <h3>Na kojoj temperaturi kiseliti?</h3>
        <p>
            Najbolje na 18–22 °C prvih nekoliko tjedana. Kad prestane pjeniti i ugodno je kiseo, preseli ga na hladnije
            mjesto (podrum, 0–10 °C) gdje se drži do proljeća. Na toplom, uz radijator, kupus omekša i dobije neugodan miris.
        </p>
        <h3>Što staviti uz kupus?</h3>
        <p>
            Klasično papar u zrnu i lovor. Neki dodaju kim, nekoliko kriški jabuke ili dunje, komad hrena, klip kukuruza ili
            šaku kukuruznih zrna. To je stvar navike, sol je jedino što mora biti točno.
        </p>

        <p>
            Cijeli postupak, s greškama koje se najčešće događaju, opisan je u vodiču
            <a href="/vodici/kiseli-kupus-ribanac-omjer-soli">Kiseli kupus: ribanac i omjer soli</a>. Kad je kupus gotov,
            izračunaj sastojke za <a href="/kalkulatori/sarma">sarmu</a> ili pogledaj recept za
            <a href="/recepti/pecene-kobasice-s-kiselim-kupusom">pečene kobasice s kiselim kupusom</a>.
        </p>
    </div>

    @include('site._ostali-kalkulatori')
@endsection

@push('scripts')
<style>
    .red3 { display: grid; grid-template-columns: 1.3fr 1fr 1.2fr; gap: 16px 18px; }
    .red3 select, .red3 input { max-width: 100%; }
    .red3 input { max-width: 150px; }
    @media (max-width: 760px) { .red3 { grid-template-columns: 1fr; } }
</style>
<script>
(function () {
    var OPC = {
        ribanac: [['2', '2 % — blaži, brže kiseli'], ['2.25', '2,25 % — srednje'], ['2.5', '2,5 % — slaniji, dulje traje']],
        glavice: [['30', '30 g/L — blaža salamura'], ['40', '40 g/L — srednja'], ['50', '50 g/L — jača salamura']]
    };
    var nf = new Intl.NumberFormat('hr-HR', { maximumFractionDigits: 2 });
    function g(x) { return x >= 1000 ? nf.format(Math.round(x / 10) / 100) + ' kg' : Math.round(x) + ' g'; }
    function el(id) { return document.getElementById(id); }
    function puniSol() {
        var n = el('nacin').value;
        el('sol').innerHTML = OPC[n].map(function (o, i) { return '<option value="' + o[0] + '"' + (i === (n === 'ribanac' ? 0 : 1) ? ' selected' : '') + '>' + o[1] + '</option>'; }).join('');
    }
    function calc() {
        var n = el('nacin').value, kg = Math.max(0, parseFloat(String(el('kg').value).replace(',', '.')) || 0),
            s = parseFloat(el('sol').value), h = '', posuda;
        if (n === 'ribanac') {
            h += '<tr><td>Sol (bez joda)</td><td class="num">' + nf.format(s) + ' %</td><td class="num"><strong>' + g(kg * 10 * s) + '</strong></td></tr>';
            h += '<tr><td>Papar u zrnu</td><td class="num">1 g/kg</td><td class="num">' + g(Math.max(5, kg)) + '</td></tr>';
            h += '<tr><td>Lovor</td><td class="num">1 list / 2 kg</td><td class="num">' + Math.max(2, Math.round(kg / 2)) + ' listova</td></tr>';
            h += '<tr><td>Salamura za dolijevanje (ako zatreba)</td><td class="num">20 g/L</td><td class="num">' + nf.format(Math.max(1, Math.round(kg / 10))) + ' L vode + ' + g(Math.max(1, Math.round(kg / 10)) * 20) + ' soli</td></tr>';
            posuda = Math.ceil(kg * 1.3);
            el('hint').textContent = 'Sol se računa na masu naribanog kupusa. Kupus pusti vlastiti sok, vodu ne dodaješ.';
        } else {
            var l = Math.ceil(kg * 0.6);
            h += '<tr><td>Voda (prokuhana, ohlađena)</td><td class="num">0,6 L/kg</td><td class="num"><strong>' + l + ' L</strong></td></tr>';
            h += '<tr><td>Sol za salamuru (bez joda)</td><td class="num">' + s + ' g/L</td><td class="num"><strong>' + g(l * s) + '</strong></td></tr>';
            h += '<tr><td>Sol u izdubljeni kocen</td><td class="num">1 žličica / glav.</td><td class="num">' + g(Math.round(kg / 2.5) * 6) + '</td></tr>';
            h += '<tr class="total"><td>Ukupno soli</td><td class="num"></td><td class="num">' + g(l * s + Math.round(kg / 2.5) * 6) + '</td></tr>';
            h += '<tr><td>Papar u zrnu</td><td class="num"></td><td class="num">' + g(Math.max(5, kg)) + '</td></tr>';
            h += '<tr><td>Lovor</td><td class="num"></td><td class="num">' + Math.max(3, Math.round(kg / 2)) + ' listova</td></tr>';
            posuda = Math.ceil(kg * 2);
            el('hint').textContent = 'Oko ' + Math.max(1, Math.round(kg / 2.5)) + ' glavica (prosječno 2,5 kg). Sol se računa na vodu. Ako salamura ne prekrije kupus, napravi još u istom omjeru.';
        }
        el('rows').innerHTML = h;
        el('posuda').innerHTML = '<strong>Posuda: barem ' + posuda + ' L.</strong> Kupi oko ' + nf.format(Math.ceil(kg / 0.85)) +
            ' kg neočišćenog kupusa. Kiseljenje na 18–22 °C, gotov za ' + (n === 'ribanac' ? '3–6' : '4–6') + ' tjedana.';
    }
    el('nacin').addEventListener('change', function () { puniSol(); calc(); });
    el('sol').addEventListener('change', calc);
    el('kg').addEventListener('input', calc);
    puniSol();
    calc();
})();
</script>
@endpush
