@extends('site.layout', [
    'title' => 'Kalkulator za ćevape — meso, začini i koliko ćevapa po osobi',
    'description' => 'Koliko mesa za ćevape za tvoje goste, koja mješavina mesa, koliko soli, češnjaka, sode bikarbone i gazirane vode, uz lepinje, luk, kajmak i ajvar. Npr. 10 osoba po 10 ćevapa = 2,5 kg mesa.',
    'nav' => 'kalkulatori',
    'narrow' => true,
    'ads' => true,
])
@section('content')
    <div class="crumbs"><a href="/">Kulinar.app</a> › <a href="/kalkulatori">Kalkulatori</a> › Ćevapi</div>
    @include('site._kalkulator-naslov', ['h1' => '🥙 Kalkulator za ćevape'])
    <p class="lead">
        Upiši koliko ljudi dolazi i koliko ćevapa jedu, ili koliko mesa već imaš. Kalkulator izračuna koliko mesa i masnoće
        kupiti, grame soli, češnjaka i papra, sodu i gaziranu vodu, broj ćevapa te lepinje, luk, kajmak i ajvar za stol.
    </p>

    <div class="tool">
        <div class="red3">
            <div>
                <label for="nacin">Računaj prema</label>
                <select id="nacin">
                    <option value="osobe" selected>broju osoba</option>
                    <option value="kg">kilogramima mesa</option>
                </select>
            </div>
            <div id="osobeRed">
                <label for="osobe">Broj osoba</label>
                <input id="osobe" type="number" min="1" step="1" value="10" inputmode="numeric">
            </div>
            <div id="poOsobiRed">
                <label for="poOsobi">Ćevapa po osobi</label>
                <select id="poOsobi">
                    <option value="5">5 (uz druga jela)</option>
                    <option value="8">8</option>
                    <option value="10" selected>10 (puna porcija)</option>
                    <option value="12">12 (gladni)</option>
                    <option value="15">15</option>
                </select>
            </div>
            <div id="kgRed" hidden>
                <label for="kg">Smjesa (meso + masnoća)</label>
                <input id="kg" type="number" min="0.1" step="0.5" value="2" inputmode="decimal"> <span style="color:var(--muted);margin-left:4px;">kg</span>
            </div>
            <div>
                <label for="velicina">Veličina ćevapa</label>
                <select id="velicina">
                    <option value="20">mali, oko 20 g</option>
                    <option value="25" selected>srednji, oko 25 g</option>
                    <option value="30">veći, oko 30 g</option>
                    <option value="40">veliki, oko 40 g</option>
                </select>
            </div>
            <div>
                <label for="mjesavina">Meso</label>
                <select id="mjesavina">
                    <option value="js" selected>junetina i svinjetina (pola-pola)</option>
                    <option value="jj">junetina i janjetina (pola-pola)</option>
                    <option value="jsj">junetina, svinjetina i janjetina</option>
                    <option value="j">samo junetina</option>
                </select>
            </div>
            <div>
                <label for="mast">Udio masnoće</label>
                <select id="mast">
                    <option value="15">15 % (posnije)</option>
                    <option value="20" selected>20 % (uobičajeno)</option>
                    <option value="25">25 % (najsočnije)</option>
                </select>
            </div>
        </div>
        <div class="red3 kvacice">
            <div class="kvacica"><label><input id="soda" type="checkbox" checked> soda bikarbona</label></div>
            <div class="kvacica"><label><input id="prilozi" type="checkbox" checked> lepinje i prilozi</label></div>
        </div>
        <div class="hint" id="hint"></div>

        <details class="prilagodi">
            <summary>Prilagodi začine i cijene</summary>
            <div class="klizaci">
                <div><label for="sol">Sol <output id="solV"></output></label><input id="sol" type="range" min="1" max="2" step="0.1" value="1.5"></div>
                <div><label for="ces">Češnjak <output id="cesV"></output></label><input id="ces" type="range" min="0" max="1.5" step="0.1" value="0.5"></div>
                <div><label for="voda">Gazirana voda <output id="vodaV"></output></label><input id="voda" type="range" min="0" max="15" step="1" value="10"></div>
            </div>
            <div class="red3 cijene">
                <div><label for="cMeso">Meso, €/kg</label><input id="cMeso" type="number" min="0" step="0.1" value="10" inputmode="decimal"></div>
                <div><label for="cMast">Loj ili slanina, €/kg</label><input id="cMast" type="number" min="0" step="0.1" value="5" inputmode="decimal"></div>
                <div><label for="cLepinja">Lepinja, €/kom</label><input id="cLepinja" type="number" min="0" step="0.05" value="0.8" inputmode="decimal"></div>
            </div>
            <div class="hint">Cijene su okvirne, upiši svoje iz mesnice i pekare.</div>
        </details>

        <h3 class="pod">Meso za kupiti</h3>
        <table class="t"><tbody id="meso"></tbody></table>
        <h3 class="pod">Začini i dodaci smjesi</h3>
        <table class="t zacini">
            <thead><tr><th>Sastojak</th><th class="num">% mase</th><th class="num">Količina</th></tr></thead>
            <tbody id="rows"></tbody>
        </table>
        <div id="priloziBlok">
            <h3 class="pod">Za stol</h3>
            <table class="t"><tbody id="stol"></tbody></table>
        </div>
        <div class="note" id="sazetak" style="margin:0 0 16px;"></div>
        <button type="button" class="btn ghost noprint" onclick="window.print()">Ispiši popis za kupnju</button>
    </div>

    <div class="prose">
        <h2>Koliko ćevapa po osobi</h2>
        <p>
            Puna porcija je <strong>10 ćevapa</strong> u lepinji s lukom, što je uz ćevape srednje veličine (oko 25 g) otprilike
            <strong>250 g sirovog mesa po osobi</strong>. Ako su ćevapi dio većeg roštilja uz kobasice, vrat i piletinu, računaj
            5 komada po osobi. Za goste koji dolaze gladni, ili za mlađe muško društvo, slobodno računaj 12 do 15.
        </p>
        <table class="t">
            <tr><th>Osoba</th><th class="num">5 po osobi</th><th class="num">10 po osobi</th><th class="num">15 po osobi</th></tr>
            <tr><td>4</td><td class="num">0,5 kg</td><td class="num">1 kg</td><td class="num">1,5 kg</td></tr>
            <tr><td>10</td><td class="num">1,3 kg</td><td class="num">2,5 kg</td><td class="num">3,8 kg</td></tr>
            <tr><td>20</td><td class="num">2,5 kg</td><td class="num">5 kg</td><td class="num">7,5 kg</td></tr>
            <tr><td>50</td><td class="num">6,3 kg</td><td class="num">12,5 kg</td><td class="num">18,8 kg</td></tr>
        </table>
        <p>Tablica je za ćevape od oko 25 g. Za veće ćevape kalkulator gore preračuna količinu sam.</p>

        <h2>Koje meso za ćevape</h2>
        <ul>
            <li><strong>Junetina i svinjetina, pola-pola</strong>, najčešća je domaća kombinacija: junetina daje okus i čvrstoću, a svinjetina sočnost.</li>
            <li><strong>Junetina i janjetina</strong> daje jači, puniji okus, a bez svinjetine je. Masnoću tada daje juneći loj ili masnija janjetina.</li>
            <li><strong>Samo junetina</strong> uzima se za ćevape bez svinjetine. Treba joj masnije meso (vrat, prsa, plećka) ili malo loja, jer inače ćevapi budu suhi.</li>
        </ul>
        <p>
            Uzmi meso s vezivnim tkivom i malo masnoće, poput vrata, plećke i prsa, a ne čisti but ili file. Za sočne ćevape smjesa
            treba imati oko <strong>20 % masnoće</strong>. Čisto meso ima je oko 15 %, pa kalkulator doda koliko loja ili slanine
            nedostaje.
        </p>

        <h2>Omjeri začina</h2>
        <table class="t">
            <tr><th>Sastojak</th><th class="num">Na 1 kg smjese</th></tr>
            <tr><td>Sol</td><td class="num">15 g (1,5 %)</td></tr>
            <tr><td>Češnjak, sitno nasjeckan ili protisnut</td><td class="num">5 g, 1–2 češnja</td></tr>
            <tr><td>Mljeveni crni papar</td><td class="num">3 g</td></tr>
            <tr><td>Soda bikarbona</td><td class="num">3 g, pola žličice</td></tr>
            <tr><td>Hladna gazirana mineralna voda</td><td class="num">100 ml</td></tr>
        </table>
        <p>
            Ćevapi su jednostavni: sol, papar i malo češnjaka, bez paprike i bez jaja ili krušnih mrvica. Okus daje meso i
            roštilj. Soda bikarbona i gazirana voda čine ih mekanima i sočnima, ali sode ne smije biti više od pola žličice na
            kilogram, jer se tada osjeti gorak, sapunast okus.
        </p>

        <h2>Postupak u kratko</h2>
        <ol>
            <li>Meso dobro ohladi i sameljaj dva puta na sitnu rešetku (4–5 mm), ili ga u mesnici zamoli da ga dvaput sameljaju.</li>
            <li>Sodu bikarbonu razmiješaj u gaziranoj vodi, dodaj sol, papar i češnjak.</li>
            <li>Sve izlij na meso i mijesi rukama 8 do 10 minuta, dok smjesa ne postane ljepljiva i glatka. O tome ovisi hoće li se ćevapi raspadati.</li>
            <li>Pokrij i ostavi u hladnjaku barem 6 sati, a najbolje preko noći, da se okusi prožmu i smjesa stegne.</li>
            <li>Mokrim rukama oblikuj valjke debljine prsta i duge 6 do 8 cm. Složi ih na pladanj tako da se ne dodiruju.</li>
            <li>Peci na jakom žaru ili vrućoj plotni 8 do 10 minuta, okrećući ih, dok u sredini ne dosegnu 71 °C. Više u vodiču o <a href="/vodici/temperatura-pecenja-mesa">temperaturi pečenja mesa</a>.</li>
        </ol>

        <h2>Česta pitanja</h2>
        <h3>Zašto mi se ćevapi raspadaju?</h3>
        <p>
            Smjesa je prekratko mijesena, pretopla ili premokra. Mijesi dok ne postane ljepljiva, ostavi je preko noći u hladnjaku i
            oblikuj ćevape mokrim rukama tek kad je hladna. Roštilj mora biti vruć prije nego što ih staviš, a prvi put ih okreni
            tek kad se odvajaju od rešetke.
        </p>
        <h3>Zašto su ćevapi suhi i tvrdi?</h3>
        <p>
            Najčešće zbog previše posnog mesa ili predugog pečenja. Uzmi oko 20 % masnoće, dodaj gaziranu vodu i makni ćevape s
            vatre čim su pečeni.
        </p>
        <h3>Mogu li ćevape zamrznuti?</h3>
        <p>
            Mogu, sirove. Oblikovane ćevape smrzni na pladnju, pa ih prebaci u vrećicu. Traju 2 do 3 mjeseca. Odmrzavaj ih preko noći
            u hladnjaku. Vidi i <a href="/vodici/koliko-hrana-traje-hladnjak-zamrzivac">koliko hrana traje u hladnjaku i zamrzivaču</a>.
        </p>
        <p>Cijeli postupak korak po korak: <a href="/recepti/domaci-cevapi">recept za domaće ćevape</a>.</p>

        <h3>Što poslužiti uz ćevape?</h3>
        <p>
            Klasično: lepinju ili somun, sjeckani crveni luk, kajmak i ajvar. Za veće društvo i ostatak roštilja i pića
            izračunaj popis u kalkulatoru <a href="/kalkulatori/proslava">hrane i pića za proslavu</a>. Kobasice za roštilj imaju
            svoj <a href="/kalkulatori/kobasice">kalkulator začina za kobasice</a>.
        </p>
    </div>
    @include('site._ostali-kalkulatori')
@endsection

@push('scripts')
<style>
    .red3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px 18px; }
    .red3 select, .red3 input { max-width: 100%; }
    .red3 input[type=number] { max-width: 150px; }
    .kvacice { margin-top: 6px; }
    .kvacica { display: flex; align-items: flex-end; }
    .kvacica label { display: flex; gap: 8px; align-items: center; font-size: 1rem; color: var(--text); cursor: pointer; margin: 0 0 12px; }
    .kvacica input { width: 20px; height: 20px; padding: 0; accent-color: var(--o); }
    .prilagodi { margin: 18px 0 6px; }
    .prilagodi summary { cursor: pointer; font-weight: 700; color: var(--o); }
    .klizaci { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px 18px; margin: 16px 0; }
    .klizaci input[type=range] { width: 100%; max-width: none; padding: 0; border: 0; background: none; accent-color: var(--o); }
    .klizaci output { color: var(--text); font-weight: 800; margin-left: 4px; }
    .cijene { margin-bottom: 6px; }
    h3.pod { margin: 24px 0 4px; font-size: 1.05rem; }
    .sitno { display: block; color: var(--dim); font-weight: 400; font-size: .82rem; }
    .tool table.t { table-layout: auto; }
    @media (max-width: 760px) { .tool table.t td, .tool table.t th { padding: 10px 6px; } }
    table.zacini .pct { display: none; }
    @media (max-width: 560px) {
        table.zacini th:nth-child(2), table.zacini td:nth-child(2) { display: none; }
        table.zacini .pct { display: block; color: var(--dim); font-size: .8rem; margin-top: 2px; }
    }
    @media (max-width: 760px) { .red3, .klizaci { grid-template-columns: 1fr; } }
    @media print { .prilagodi { display: none; } }
</style>
<script>
(function () {
    // Mješavine mesa: [naziv, udio]; mast = izvor dodatne masnoće
    var M = {
        js: { dijelovi: [['Junetina (vrat, plećka, prsa)', 0.5], ['Svinjetina (vrat, plećka)', 0.5]], mast: 'Svinjska slanina ili masniji vrat' },
        jj: { dijelovi: [['Junetina (vrat, plećka, prsa)', 0.5], ['Janjetina (plećka, vrat)', 0.5]], mast: 'Juneći loj' },
        jsj: { dijelovi: [['Junetina (vrat, plećka, prsa)', 0.4], ['Svinjetina (vrat, plećka)', 0.3], ['Janjetina (plećka, vrat)', 0.3]], mast: 'Svinjska slanina ili juneći loj' },
        j: { dijelovi: [['Junetina (vrat, plećka, prsa)', 1]], mast: 'Juneći loj' }
    };
    var nf = new Intl.NumberFormat('hr-HR', { maximumFractionDigits: 2 }), nf1 = new Intl.NumberFormat('hr-HR', { maximumFractionDigits: 1 });
    var eur = new Intl.NumberFormat('hr-HR', { style: 'currency', currency: 'EUR' });
    function $(id) { return document.getElementById(id); }
    function num(id) { return Math.max(0, parseFloat(String($(id).value).replace(',', '.')) || 0); }
    function fmt(g, j) { j = j || 'g'; if (g >= 1000) return nf.format(g / 1000) + (j === 'ml' ? ' L' : ' kg'); return (g < 10 ? nf1.format(g) : Math.round(g)) + ' ' + j; }
    function kg(x) { return nf1.format(Math.round(x * 10) / 10) + ' kg'; }
    function kom(x, j) { var z = x % 10, s = x % 100; return x + ' ' + (z === 1 && s !== 11 ? j[0] : z >= 2 && z <= 4 && (s < 12 || s > 14) ? j[1] : j[2]); }
    var CEVAP = ['ćevap', 'ćevapa', 'ćevapa'], OSOBA = ['osobu', 'osobe', 'osoba'];

    function calc() {
        var poOsobama = $('nacin').value === 'osobe', vel = +$('velicina').value;
        $('osobeRed').hidden = !poOsobama; $('poOsobiRed').hidden = !poOsobama; $('kgRed').hidden = poOsobama;

        var osobe, komada, masa;
        if (poOsobama) {
            osobe = Math.round(num('osobe')); komada = osobe * +$('poOsobi').value; masa = komada * vel / 1000;
        } else {
            masa = num('kg'); komada = Math.round(masa * 1000 / vel); osobe = Math.max(1, Math.round(komada / 10));
        }
        var g = masa * 1000, sol = +$('sol').value, ces = +$('ces').value, voda = +$('voda').value;
        $('solV').textContent = nf1.format(sol) + ' %'; $('cesV').textContent = nf1.format(ces) + ' %'; $('vodaV').textContent = voda + ' %';

        // masnoća: meso za ćevape (vrat, plećka) ima ~15 %, loj ili slanina ~70 %
        var mx = M[$('mjesavina').value], f = +$('mast').value / 100;
        var udioMasti = Math.min(1, Math.max(0, (f - 0.15) / 0.55)), mast = masa * udioMasti, meso = masa - mast;
        var m = mx.dijelovi.map(function (d) { return '<tr><td>' + d[0] + '</td><td class="num"><strong>' + kg(meso * d[1]) + '</strong></td></tr>'; }).join('');
        if (mast > 0.005) m += '<tr><td>' + mx.mast + '</td><td class="num"><strong>' + kg(mast) + '</strong></td></tr>';
        $('meso').innerHTML = masa ? m : '';
        $('hint').innerHTML = masa ? 'Ukupno <strong>' + kg(masa) + ' mesa</strong> za ' + kom(komada, CEVAP) + ' od oko ' + vel + ' g'
            + (udioMasti > 0 ? ', od toga oko ' + Math.round(udioMasti * 100) + ' % loja ili slanine za ' + Math.round(f * 100) + ' % masnoće.' : '.') : '';

        var Z = [['Sol', sol, 'g', 0.8]];
        if (ces) Z.push(['Češnjak (svježi)', ces, 'g', 8]);
        Z.push(['Mljeveni crni papar', 0.3, 'g', 30]);
        if ($('soda').checked) Z.push(['Soda bikarbona', 0.3, 'g', 4]);
        if (voda) Z.push(['Hladna gazirana mineralna voda', voda, 'ml', 0.8]);
        var trosak = meso * num('cMeso') + mast * num('cMast'), h = '';
        Z.forEach(function (z) {
            var x = g * z[1] / 100, dod = '';
            trosak += x / 1000 * z[3];
            if (/Češnjak/.test(z[0]) && x >= 4) dod = '<span class="sitno">oko ' + Math.max(1, Math.round(x / 4)) + ' češnjeva</span>';
            if (/Soda/.test(z[0]) && x >= 1) dod = '<span class="sitno">oko ' + nf1.format(Math.round(x / 6 * 2) / 2) + ' žličice</span>';
            h += '<tr><td>' + z[0] + '<span class="pct">' + nf.format(z[1]) + ' % mase</span></td><td class="num">' + nf.format(z[1]) + ' %</td><td class="num"><strong>' + fmt(x, z[2]) + '</strong>' + dod + '</td></tr>';
        });
        $('rows').innerHTML = masa ? h : '';

        // za stol: lepinja po osobi, luk 60 g, kajmak 40 g, ajvar 40 g
        var pr = $('prilozi').checked && masa;
        $('priloziBlok').hidden = !pr;
        if (pr) {
            trosak += osobe * (num('cLepinja') + 0.06 * 1.5 + 0.04 * 12 + 0.04 * 8);
            $('stol').innerHTML = [
                ['Lepinje ili somuni', kom(osobe, ['komad', 'komada', 'komada'])],
                ['Crveni luk', kg(osobe * 0.06)],
                ['Kajmak', fmt(osobe * 40)],
                ['Ajvar', fmt(osobe * 40)]
            ].map(function (r) { return '<tr><td>' + r[0] + '</td><td class="num"><strong>' + r[1] + '</strong></td></tr>'; }).join('');
        }

        var s = [];
        if (masa) {
            s.push('Dobiješ oko <strong>' + kom(komada, CEVAP) + '</strong>, dovoljno za ' + kom(osobe, OSOBA) + (poOsobama ? '' : ' (po 10 ćevapa)'));
            s.push('Smjesu pripremi <strong>dan ranije</strong>: barem 6 sati, a najbolje preko noći u hladnjaku');
            s.push('Trošak: oko <strong>' + eur.format(trosak) + '</strong>' + (osobe ? ', odnosno ' + eur.format(trosak / osobe) + ' po osobi' : '') + ' (procjena' + (pr ? ', s prilozima' : '') + ')');
        }
        $('sazetak').innerHTML = s.join('<br>');
        $('sazetak').style.display = masa ? '' : 'none';

        var u = new URL(location.href);
        u.searchParams.delete('osobe'); u.searchParams.delete('kg');
        if (poOsobama) u.searchParams.set('osobe', String(osobe)); else u.searchParams.set('kg', String(masa));
        history.replaceState(null, '', u);
    }

    var q = new URLSearchParams(location.search);
    if (+q.get('kg') > 0) { $('nacin').value = 'kg'; $('kg').value = q.get('kg'); }
    else if (+q.get('osobe') > 0) $('osobe').value = Math.round(+q.get('osobe'));
    ['osobe', 'kg', 'sol', 'ces', 'voda', 'cMeso', 'cMast', 'cLepinja'].forEach(function (id) { $(id).addEventListener('input', calc); });
    ['nacin', 'poOsobi', 'velicina', 'mjesavina', 'mast', 'soda', 'prilozi'].forEach(function (id) { $(id).addEventListener('change', calc); });
    calc();
})();
</script>
@endpush
