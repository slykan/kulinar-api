@extends('site.layout', [
    'title' => 'Kalkulator začina za kobasice po kg mesa',
    'description' => 'Koliko soli, paprike, papra i češnjaka ide u domaće kobasice, češnjovke, suhe kobasice, bijele kobasice ili ćevape? Upiši kilograme, a kalkulator izračuna začine, meso i slaninu, crijeva i trošak. Npr. 10 kg mesa = 180 g soli.',
    'nav' => 'kalkulatori',
    'narrow' => true,
    'ads' => true,
])
@section('content')
    <div class="crumbs"><a href="/">Kulinar.app</a> › <a href="/kalkulatori">Kalkulatori</a> › Kobasice</div>
    @include('site._kalkulator-naslov', ['h1' => '🌭 Kalkulator začina za kobasice'])
    <p class="lead">
        Odaberi vrstu kobasice i upiši koliko kilograma nadjeva radiš. Kalkulator izračuna grame svakog začina, koliko mesa i
        slanine kupiti, koliko metara crijeva treba, koliko kobasica dobiješ i koliko će te sve otprilike koštati.
    </p>

    <div class="tool">
        <div class="red3">
            <div>
                <label for="vrsta">Vrsta</label>
                <select id="vrsta">
                    <option value="slavonske" selected>kobasice za pečenje (slavonske)</option>
                    <option value="cesnjovke">češnjovke (dimljene)</option>
                    <option value="suhe">suhe kobasice (sušene i dimljene)</option>
                    <option value="bijele">bijele kobasice (bez paprike)</option>
                    <option value="cevapi">ćevapi</option>
                </select>
            </div>
            <div>
                <label for="kg">Nadjev (meso + slanina)</label>
                <input id="kg" type="number" min="0.1" step="0.5" value="10" inputmode="decimal"> <span style="color:var(--muted);margin-left:4px;">kg</span>
            </div>
            <div>
                <label for="mast">Udio masnoće</label>
                <select id="mast">
                    <option value="15">15 % (posno)</option>
                    <option value="20">20 %</option>
                    <option value="25" selected>25 % (uobičajeno)</option>
                    <option value="30">30 %</option>
                    <option value="35">35 % (sočno)</option>
                </select>
            </div>
            <div>
                <label for="ljutina">Ljutina</label>
                <select id="ljutina">
                    <option value="blago">blago (samo slatka paprika)</option>
                    <option value="srednje" selected>srednje</option>
                    <option value="ljuto">ljuto</option>
                </select>
            </div>
            <div class="kvacica">
                <label><input id="bezsecera" type="checkbox"> bez šećera</label>
            </div>
        </div>
        <div class="hint" id="hint"></div>

        <details class="prilagodi">
            <summary>Prilagodi omjere i cijene</summary>
            <div class="klizaci">
                <div><label for="sol">Sol <output id="solV"></output></label><input id="sol" type="range" step="0.1"></div>
                <div id="papRed"><label for="pap">Paprika ukupno <output id="papV"></output></label><input id="pap" type="range" min="0" max="3" step="0.1"></div>
                <div><label for="ces">Češnjak <output id="cesV"></output></label><input id="ces" type="range" min="0" max="2" step="0.1"></div>
            </div>
            <div class="red3 cijene">
                <div><label for="cMeso">Meso, €/kg</label><input id="cMeso" type="number" min="0" step="0.1" inputmode="decimal"></div>
                <div><label for="cSlanina">Slanina, €/kg</label><input id="cSlanina" type="number" min="0" step="0.1" value="5" inputmode="decimal"></div>
                <div><label for="cCrijeva">Crijeva, €/m</label><input id="cCrijeva" type="number" min="0" step="0.05" value="0.6" inputmode="decimal"></div>
            </div>
            <div class="hint">Omjeri se vraćaju na zadane kad promijeniš vrstu. Cijene su okvirne, upiši svoje iz mesnice.</div>
        </details>

        <h3 class="pod">Meso za kupiti</h3>
        <table class="t"><tbody id="meso"></tbody></table>
        <h3 class="pod">Začini</h3>
        <table class="t zacini">
            <thead><tr><th>Začin</th><th class="num">% mase</th><th class="num">Količina</th></tr></thead>
            <tbody id="rows"></tbody>
        </table>
        <div class="note" id="sazetak" style="margin:0 0 16px;"></div>
        <div class="warn" id="nitrit" hidden>
            <strong>Nitritna sol</strong> (sol za salamurenje) ide <strong>umjesto</strong> obične soli, ne uz nju. U njoj je već
            propisana količina nitrita, pa ne dodaji salitru. Kod suhih kobasica nemoj smanjivati sol ispod 2,4 %, jer sol i nitrit
            čuvaju kobasicu od opasnih bakterija dok se suši.
        </div>
        <button type="button" class="btn ghost noprint" onclick="window.print()">Ispiši popis za kupnju</button>
    </div>

    <div class="prose">
        <h2>Omjeri po vrsti kobasica</h2>
        <p>
            Svi omjeri računaju se na <strong>ukupnu masu nadjeva</strong>, mesa i slanine zajedno. Za 10 kg nadjeva i 1,8 % soli
            to je 180 g soli.
        </p>
        <table class="t omjeri">
            <thead><tr><th>Vrsta</th><th class="num">Sol</th><th class="num">Paprika</th><th class="num">Češnjak</th><th class="num">Papar</th></tr></thead>
            <tr><td>Kobasice za pečenje</td><td class="num" data-l="Sol">1,8 %</td><td class="num" data-l="Paprika">1 %</td><td class="num" data-l="Češnjak">0,5 %</td><td class="num" data-l="Papar">0,3 %</td></tr>
            <tr><td>Češnjovke</td><td class="num" data-l="Sol">2 % nitritne</td><td class="num" data-l="Paprika">0,6 %</td><td class="num" data-l="Češnjak">1 %</td><td class="num" data-l="Papar">0,3 %</td></tr>
            <tr><td>Suhe kobasice</td><td class="num" data-l="Sol">2,6 % nitritne</td><td class="num" data-l="Paprika">1,6 %</td><td class="num" data-l="Češnjak">0,4 %</td><td class="num" data-l="Papar">0,3 %</td></tr>
            <tr><td>Bijele kobasice</td><td class="num" data-l="Sol">1,7 %</td><td class="num" data-l="Paprika">—</td><td class="num" data-l="Češnjak">0,2 %</td><td class="num" data-l="Papar">0,3 % bijeli</td></tr>
            <tr><td>Ćevapi</td><td class="num" data-l="Sol">1,5 %</td><td class="num" data-l="Paprika">—</td><td class="num" data-l="Češnjak">0,5 %</td><td class="num" data-l="Papar">0,3 %</td></tr>
        </table>
        <ul>
            <li><strong>Kobasice za pečenje</strong>: svježe, peku se ili kuhaju unutar par dana ili se zamrznu. Većini je ispod 1,5 % soli bljutavo, a iznad 2,2 % preslano.</li>
            <li><strong>Češnjovke</strong> imaju dvostruko više češnjaka i kratko se dime. Zbog dimljenja idu s nitritnom soli.</li>
            <li><strong>Suhe kobasice</strong> se dime i suše tjednima, pa trebaju više soli i obavezno nitritnu sol. Pogledaj i <a href="/kalkulatori/susenje">kalkulator sušenja</a>.</li>
            <li><strong>Bijele kobasice</strong> su bez paprike, s bijelim paprom, muškatnim oraščićem, koricom limuna i peršinom.</li>
            <li><strong>Ćevapi</strong> se ne pune u crijeva, nego oblikuju rukom. Soda bikarbona i gazirana voda čine ih mekanima i sočnima.</li>
        </ul>
        <div class="warn">
            <strong>Za sušene i dimljene kobasice</strong> (češnjovke, suhe kobasice, kulen) obična sol nije dovoljna. Takve
            kobasice trebaju nitritnu sol i kontrolirano dimljenje i sušenje, inače postoji rizik od opasnih bakterija. Za kulen
            koristi <a href="/kalkulatori/kulen">kalkulator za kulen</a>.
        </div>

        <h2>Koliko slanine u kobasicama</h2>
        <p>
            Za sočne kobasice uobičajeno je 20–30 % masnoće. Čisto meso (but, lopatica, vrat) i samo ima oko 10 % masnoće, a slanina
            oko 70 %, pa kalkulator iz toga izračuna koliko čega kupiti. Za 25 % masnoće to je otprilike 3 kg mesa na 1 kg slanine.
            S manje od 15 % kobasice su suhe i mrvičaste, a s više od 35 % previše se smanje pri pečenju.
            Zašto se to događa, pročitaj u vodiču <a href="/vodici/zasto-kobasica-puca-suha-mrvicasta">zašto je kobasica suha, mrvičasta ili puca</a>.
        </p>

        <h2>Postupak u kratko</h2>
        <ol>
            <li>Meso i slaninu ohladi gotovo do smrzavanja i sameljaj na srednju rešetku (8–10 mm).</li>
            <li>Začine prvo izmiješaj zasebno, pa ih ravnomjerno pospi po mesu.</li>
            <li>Mijesi rukama nekoliko minuta dok smjesa ne postane ljepljiva. Tada se dobro veže.</li>
            <li>Ispeci mali komadić i probaj sol <em>prije</em> punjenja.</li>
            <li>Napuni u isprana svinjska crijeva, ne prečvrsto, i izbockaj mjehuriće zraka.</li>
        </ol>

        <h2>Primjer: 5 kg kobasica za pečenje</h2>
        <table class="t">
            <tr><th>Začin</th><th class="num">Omjer</th><th class="num">Za 5 kg</th></tr>
            <tr><td>Sol</td><td class="num">1,8 %</td><td class="num">90 g</td></tr>
            <tr><td>Slatka paprika</td><td class="num">0,5 %</td><td class="num">25 g</td></tr>
            <tr><td>Ljuta paprika</td><td class="num">0,5 %</td><td class="num">25 g</td></tr>
            <tr><td>Češnjak (svježi)</td><td class="num">0,5 %</td><td class="num">25 g<span class="cesnjevi">oko 6–8 češnjeva</span></td></tr>
            <tr><td>Šećer</td><td class="num">0,5 %</td><td class="num">25 g</td></tr>
            <tr><td>Mljeveni papar</td><td class="num">0,3 %</td><td class="num">15 g</td></tr>
        </table>
        <p>
            Ako uzmeš 4 kg svinjskog buta i 1 kg slanine, začine računaj na 5 kg. Za manje količine začine važi na digitalnoj vagi:
            15 g papra je oko dvije žlice, a razlika od nekoliko grama soli itekako se osjeti.
        </p>

        <h2>Česta pitanja</h2>
        <h3>Koliko mi crijeva treba?</h3>
        <p>
            Za svinjska crijeva promjera 32–36 mm računa se okvirno 1 m crijeva na 0,8–1 kg nadjeva, a za deblja crijeva češnjovki
            oko 1,1 kg. Kalkulator dodaje 10 % rezerve jer se crijeva znaju potrgati. Više u vodiču
            <a href="/vodici/svinjska-crijeva-ciscenje-priprema">svinjska crijeva: čišćenje i priprema</a> i u
            <a href="/kalkulatori/crijeva">kalkulatoru crijeva</a>.
        </p>
        <h3>Koliko traju svježe kobasice?</h3>
        <p>
            U hladnjaku 1–2 dana, pa ih ispeci ili zamrzni. Zamrznute zadržavaju dobru kvalitetu nekoliko mjeseci.
            Vidi <a href="/vodici/koliko-hrana-traje-hladnjak-zamrzivac">koliko hrana traje u hladnjaku i zamrzivaču</a>.
        </p>
        <h3>Kako ih ispeći da ne popucaju?</h3>
        <p>
            Na srednjoj temperaturi, do 71 °C u sredini. Temperature i vremena za pećnicu, roštilj, tavu i air fryer su u vodiču
            <a href="/vodici/kako-peci-kobasice-pecnica-rostilj-tava-air-fryer">kako peći kobasice</a>.
        </p>
        <h3>Mogu li dodati vino ili vodu?</h3>
        <p>
            Može malo ledene vode ili bijelog vina, do 3–5 % mase. To olakšava miješanje i punjenje, a kalkulator ih navodi kao
            dodatak po želji.
        </p>

        <h2>Recepti s kobasicama</h2>
        <ul>
            <li><a href="/recepti/domace-kobasice-slavonske">Domaće slavonske kobasice</a> i <a href="/recepti/cesnjovke-domace">domaće češnjovke</a></li>
            <li><a href="/recepti/pecene-domace-kobasice-pecnica-rostilj">Pečene domaće kobasice</a>, <a href="/recepti/kobasice-u-tijestu">kobasice u tijestu</a></li>
            <li><a href="/recepti/kobasice-u-umaku-od-rajcice">Kobasice u umaku od rajčice</a>, <a href="/recepti/kobasice-s-grahom-iz-pecnice">kobasice s grahom iz pećnice</a></li>
            <li><a href="/recepti/krumpir-paprikas-s-kobasicom">krumpir paprikaš s kobasicom</a>, <a href="/recepti/grah-varivo-s-kobasicom">grah varivo s kobasicom</a></li>
        </ul>
        <p>Cijeli postupak s izborom mesa i čuvanjem kobasica opisan je u vodiču
            <a href="/vodici/domace-kobasice-za-pecenje">Domaće kobasice za pečenje</a>.</p>
    </div>
    @include('site._ostali-kalkulatori')
@endsection

@push('scripts')
<style>
    .red3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px 18px; }
    .red3 select, .red3 input { max-width: 100%; }
    .red3 input[type=number] { max-width: 150px; }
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
    .cesnjevi { display: block; color: var(--dim); font-weight: 400; font-size: .82rem; }
    .tool table.t { table-layout: auto; }
    @media (max-width: 760px) { .tool table.t td, .tool table.t th { padding: 10px 6px; } }
    table.zacini .pct { display: none; }
    @media (max-width: 560px) {
        table.zacini th:nth-child(2), table.zacini td:nth-child(2) { display: none; }
        table.zacini .pct { display: block; color: var(--dim); font-size: .8rem; margin-top: 2px; }
        table.omjeri thead { display: none; }
        table.omjeri, table.omjeri tbody, table.omjeri tr { display: block; }
        table.omjeri tr { display: grid; grid-template-columns: repeat(4, 1fr); gap: 2px 8px; padding: 12px 0; border-bottom: 1px solid var(--line); }
        table.omjeri td { border: 0; padding: 0; text-align: left !important; white-space: normal !important; font-size: .9rem; }
        table.omjeri td:first-child { grid-column: 1 / -1; font-weight: 700; color: #fff; margin-bottom: 4px; }
        table.omjeri td[data-l]::before { content: attr(data-l); display: block; color: #ffb27a; font-size: .72rem; font-weight: 700; }
    }
    @media (max-width: 760px) { .red3, .klizaci { grid-template-columns: 1fr; } }
    @media print { .prilagodi { display: none; } }
</style>
<script>
(function () {
    // Omjeri su % mase nadjeva (meso + slanina). c = cijena €/kg ili €/L (procjena za trošak).
    var V = {
        slavonske: { fat: 25, sol: 1.8, solMin: 1.2, solMax: 2.4, nitrit: false, pap: 1.0, ljuta: 0.5, ces: 0.5, papar: ['Mljeveni papar', 0.3], secer: 0.5,
            extra: [['Ledena voda ili bijelo vino (po želji)', 3, 'ml', 2]], crijeva: ['svinjska crijeva 32–36 mm', 0.9], komG: 180, kom: ['kobasica', 'kobasice', 'kobasica'], porcija: 250, meso: 'Svinjsko meso (but, lopatica, vrat)', cMeso: 7.5 },
        cesnjovke: { fat: 25, sol: 2.0, solMin: 1.8, solMax: 2.4, nitrit: true, pap: 0.6, ljuta: 0.25, ces: 1.0, papar: ['Mljeveni papar', 0.3], secer: 0.3,
            extra: [['Ledena voda (po želji)', 3, 'ml', 0.3]], crijeva: ['svinjska crijeva 36–40 mm', 1.1], komG: 250, kom: ['češnjovka', 'češnjovke', 'češnjovki'], porcija: 250, meso: 'Svinjsko meso (but, lopatica, vrat)', cMeso: 7.5 },
        suhe: { fat: 30, sol: 2.6, solMin: 2.4, solMax: 3.0, nitrit: true, pap: 1.6, ljuta: 0.4, ces: 0.4, papar: ['Mljeveni papar', 0.3], secer: 0.3, secerNaziv: 'Šećer ili dekstroza',
            extra: [], crijeva: ['svinjska crijeva 32–36 mm', 0.9], komG: 200, kom: ['kobasica', 'kobasice', 'kobasica'], porcija: 0, gubitak: 0.35, meso: 'Svinjsko meso (but, lopatica, obrezci)', cMeso: 7 },
        bijele: { fat: 25, sol: 1.7, solMin: 1.2, solMax: 2.2, nitrit: false, pap: 0, ljuta: 0, ces: 0.2, papar: ['Mljeveni bijeli papar', 0.3], secer: 0,
            extra: [['Muškatni oraščić', 0.05, 'g', 60], ['Naribana korica limuna', 0.1, 'g', 10], ['Svježi peršin, sitno sjeckan', 0.5, 'g', 15], ['Bijelo vino, hladno', 3, 'ml', 4]],
            crijeva: ['svinjska crijeva 28–32 mm', 0.7], komG: 120, kom: ['kobasica', 'kobasice', 'kobasica'], porcija: 250, meso: 'Svinjsko meso (vrat, lopatica)', cMeso: 7.5 },
        cevapi: { fat: 20, sol: 1.5, solMin: 1.0, solMax: 2.0, nitrit: false, pap: 0, ljuta: 0, ces: 0.5, papar: ['Mljeveni papar', 0.3], secer: 0,
            extra: [['Soda bikarbona', 0.3, 'g', 4], ['Gazirana mineralna voda', 10, 'ml', 0.8]], crijeva: null, komG: 30, kom: ['ćevap', 'ćevapa', 'ćevapa'], porcija: 300, cevapi: true, cMeso: 10 }
    };
    var C = { sol: 0.8, nitrit: 3, pap: 20, ces: 8, papar: 30, secer: 1.2 };
    var nf = new Intl.NumberFormat('hr-HR', { maximumFractionDigits: 2 }), nf1 = new Intl.NumberFormat('hr-HR', { maximumFractionDigits: 1 });
    var eur = new Intl.NumberFormat('hr-HR', { style: 'currency', currency: 'EUR' });
    function $(id) { return document.getElementById(id); }
    function num(id) { return Math.max(0, parseFloat(String($(id).value).replace(',', '.')) || 0); }
    function fmt(g, j) { j = j || 'g'; if (g >= 1000) return nf.format(g / 1000) + (j === 'ml' ? ' L' : ' kg'); return (g < 10 ? nf1.format(g) : Math.round(g)) + ' ' + j; }
    function kg(x) { return nf1.format(Math.round(x * 10) / 10) + ' kg'; }
    function kom(x, j) { var z = x % 10, s = x % 100; return x + ' ' + (z === 1 && s !== 11 ? j[0] : z >= 2 && z <= 4 && (s < 12 || s > 14) ? j[1] : j[2]); }

    function postavi(reset) {
        var v = V[$('vrsta').value];
        $('sol').min = v.solMin; $('sol').max = v.solMax;
        if (reset) {
            $('sol').value = v.sol; $('pap').value = v.pap; $('ces').value = v.ces;
            $('mast').value = String(v.fat); $('cMeso').value = v.cMeso; $('bezsecera').checked = false;
        }
        $('papRed').style.display = v.pap ? '' : 'none';
        $('ljutina').disabled = !v.pap;
        $('bezsecera').disabled = !v.secer;
        $('nitrit').hidden = !v.nitrit;
        $('cCrijeva').parentNode.style.display = v.crijeva ? '' : 'none';
    }

    function calc() {
        var vr = $('vrsta').value, v = V[vr], masa = num('kg'), g = masa * 1000;
        var sol = +$('sol').value, pap = v.pap ? +$('pap').value : 0, ces = +$('ces').value;
        $('solV').textContent = nf1.format(sol) + ' %'; $('papV').textContent = nf1.format(pap) + ' %'; $('cesV').textContent = nf1.format(ces) + ' %';
        var lj = { blago: 0, srednje: v.ljuta, ljuto: 0.75 }[$('ljutina').value];
        var secer = $('bezsecera').checked ? 0 : v.secer;

        var Z = [[v.nitrit ? 'Nitritna sol (umjesto obične)' : 'Sol', sol, 'g', v.nitrit ? C.nitrit : C.sol]];
        if (pap) {
            if (pap * (1 - lj) > 0) Z.push(['Slatka paprika', pap * (1 - lj), 'g', C.pap]);
            if (pap * lj > 0) Z.push(['Ljuta paprika', pap * lj, 'g', C.pap]);
        }
        if (ces) Z.push(['Češnjak (svježi)', ces, 'g', C.ces]);
        Z.push([v.papar[0], v.papar[1], 'g', C.papar]);
        if (secer) Z.push([v.secerNaziv || 'Šećer', secer, 'g', C.secer]);
        v.extra.forEach(function (e) { Z.push(e); });

        var sum = 0, trosakZacina = 0, h = '';
        Z.forEach(function (z) {
            var x = g * z[1] / 100; trosakZacina += x / 1000 * z[3];
            if (z[2] === 'g') sum += x;
            var dod = '';
            if (/Češnjak/.test(z[0]) && x >= 5) dod = '<span class="cesnjevi">oko ' + Math.max(1, Math.round(x / 4)) + ' češnjeva</span>';
            h += '<tr><td>' + z[0] + '<span class="pct">' + nf.format(z[1]) + ' % mase</span></td><td class="num">' + nf.format(z[1]) + ' %</td><td class="num"><strong>' + fmt(x, z[2]) + '</strong>' + dod + '</td></tr>';
        });
        h += '<tr class="total"><td>Ukupno suhih začina</td><td class="num"></td><td class="num">' + fmt(sum) + '</td></tr>';
        $('rows').innerHTML = masa ? h : '';

        // masnoća: čisto meso ~10 %, slanina ~70 %
        var f = +$('mast').value / 100, udioSlanine = Math.min(1, Math.max(0, (f - 0.10) / 0.60));
        var slanina = masa * udioSlanine, meso = masa - slanina, m = '';
        if (v.cevapi) m = '<tr><td>Junetina (vrat, plećka)</td><td class="num"><strong>' + kg(meso / 2) + '</strong></td></tr><tr><td>Svinjetina ili janjetina</td><td class="num"><strong>' + kg(meso / 2) + '</strong></td></tr>';
        else m = '<tr><td>' + v.meso + '</td><td class="num"><strong>' + kg(meso) + '</strong></td></tr>';
        m += '<tr><td>' + (v.cevapi ? 'Masnije meso ili slanina' : 'Slanina (leđna ili potrbušina)') + '</td><td class="num"><strong>' + kg(slanina) + '</strong></td></tr>';
        $('meso').innerHTML = masa ? m : '';
        $('hint').innerHTML = masa ? 'Na ' + kg(masa) + ' nadjeva s ' + Math.round(f * 100) + ' % masnoće ide oko <strong>' + Math.round(udioSlanine * 100) + ' % slanine</strong> i ' + Math.round((1 - udioSlanine) * 100) + ' % mesa.' : '';

        // crijeva, broj komada, porcije, trošak
        var s = [], trosak = meso * num('cMeso') + slanina * num('cSlanina') + trosakZacina;
        if (masa) {
            if (v.crijeva) {
                var metri = Math.ceil(masa / v.crijeva[1] * 1.1 * 2) / 2;
                trosak += metri * num('cCrijeva');
                s.push('Crijeva: <strong>oko ' + nf1.format(metri) + ' m</strong> (' + v.crijeva[0] + ', s 10 % rezerve)');
            } else {
                s.push('Crijeva ne trebaju, ćevapi se oblikuju rukom na komade od oko 30 g');
            }
            s.push('Dobiješ oko <strong>' + kom(Math.max(1, Math.round(g / v.komG)), v.kom) + '</strong> (po ' + v.komG + ' g)');
            if (v.gubitak) s.push('Nakon sušenja ostaje oko <strong>' + kg(masa * (1 - v.gubitak)) + '</strong> suhih kobasica (gube 30–40 % mase)');
            if (v.porcija) s.push('Dovoljno za oko <strong>' + Math.max(1, Math.round(g / v.porcija)) + ' porcija</strong> (' + v.porcija + ' g po osobi)');
            s.push('Trošak: oko <strong>' + eur.format(trosak) + '</strong>, odnosno ' + eur.format(trosak / masa) + ' po kg (procjena)');
        }
        $('sazetak').innerHTML = s.join('<br>');
        $('sazetak').style.display = masa ? '' : 'none';

        var u = new URL(location.href);
        if (vr === 'slavonske') u.searchParams.delete('vrsta'); else u.searchParams.set('vrsta', vr);
        history.replaceState(null, '', u);
    }

    var q = new URLSearchParams(location.search);
    if (V[q.get('vrsta')]) $('vrsta').value = q.get('vrsta');
    if (+q.get('kg') > 0) $('kg').value = q.get('kg');
    postavi(true);
    $('vrsta').addEventListener('change', function () { postavi(true); calc(); });
    ['kg', 'sol', 'pap', 'ces', 'cMeso', 'cSlanina', 'cCrijeva'].forEach(function (id) { $(id).addEventListener('input', calc); });
    ['mast', 'ljutina', 'bezsecera'].forEach(function (id) { $(id).addEventListener('change', calc); });
    calc();
})();
</script>
@endpush
