@extends('site.layout', [
    'title' => 'Kalkulator kalorija za mršavljenje — koliko kalorija dnevno da smršaviš',
    'description' => 'Upiši spol, dob, visinu, težinu i koliko se krećeš: kalkulator izračuna koliko kalorija dnevno trošiš, koliko jesti za mršavljenje, bjelančevine, ugljikohidrate i masti te kad ćeš doći do ciljne težine.',
    'nav' => 'kalkulatori',
    'narrow' => true,
    'ads' => true,
])
@section('content')
    <div class="crumbs"><a href="/">Kulinar.app</a> › <a href="/kalkulatori">Kalkulatori</a> › Kalorije za mršavljenje</div>
    @include('site._kalkulator-naslov', ['h1' => '⚖️ Kalkulator kalorija za mršavljenje'])
    <p class="lead">
        Upiši svoje podatke i koliko se krećeš. Kalkulator izračuna koliko kalorija dnevno trošiš, koliko trebaš jesti da
        smršaviš željenim tempom, koliko bjelančevina, ugljikohidrata i masti, te otprilike kad ćeš doći do ciljne težine.
    </p>
    <p class="izvori-link">📚 Formule i preporuke temelje se na znanstvenim izvorima: <a href="#izvori">pogledaj izvore</a>. Kalkulator je informativan i nije zamjena za savjet liječnika.</p>

    <div class="tool">
        <div class="red3">
            <div>
                <label for="spol">Spol</label>
                <select id="spol">
                    <option value="z" selected>žena</option>
                    <option value="m">muškarac</option>
                </select>
            </div>
            <div>
                <label for="dob">Dob</label>
                <input id="dob" type="number" min="18" max="100" step="1" value="35" inputmode="numeric"> <span class="jed">godina</span>
            </div>
            <div>
                <label for="visina">Visina</label>
                <input id="visina" type="number" min="120" max="230" step="1" value="168" inputmode="numeric"> <span class="jed">cm</span>
            </div>
            <div>
                <label for="tezina">Trenutna težina</label>
                <input id="tezina" type="number" min="35" max="300" step="0.1" value="78" inputmode="decimal"> <span class="jed">kg</span>
            </div>
            <div>
                <label for="cilj">Ciljna težina</label>
                <input id="cilj" type="number" min="35" max="300" step="0.1" value="68" inputmode="decimal"> <span class="jed">kg</span>
            </div>
            <div>
                <label for="tempo">Koliko brzo</label>
                <select id="tempo">
                    <option value="0.25">polako, 0,25 kg tjedno</option>
                    <option value="0.5" selected>umjereno, 0,5 kg tjedno</option>
                    <option value="0.75">brže, 0,75 kg tjedno</option>
                    <option value="1">najbrže, 1 kg tjedno</option>
                </select>
            </div>
        </div>
        <div style="margin-top:14px">
            <label for="akt">Koliko se krećeš</label>
            <select id="akt" style="max-width:100%">
                <option value="1.2">sjedilački posao, gotovo bez kretanja</option>
                <option value="1.375" selected>malo kretanja: šetnja ili trening 1–3 puta tjedno</option>
                <option value="1.55">umjereno: trening 3–5 puta tjedno ili posao na nogama</option>
                <option value="1.725">puno: trening 6–7 puta tjedno ili fizički posao</option>
                <option value="1.9">jako puno: težak fizički posao i trening</option>
            </select>
        </div>
        <div class="hint" id="hint"></div>

        <div class="kartice" id="kartice"></div>
        <div class="note upoz" id="upoz" hidden></div>

        <div id="detalji">
            <h3 class="pod">Bjelančevine, ugljikohidrati i masti na dan</h3>
            <table class="t makro"><thead><tr><th>Nutrijent</th><th class="num">Grama</th><th class="num">kcal</th></tr></thead><tbody id="makro"></tbody></table>
            <div class="hint">Bjelančevine čuvaju mišiće dok mršaviš i duže drže sitost. Ostatak dnevnog unosa podijeli kako ti odgovara.</div>

            <h3 class="pod">Raspored obroka</h3>
            <table class="t"><tbody id="obroci"></tbody></table>

            <h3 class="pod">Usporedba tempa</h3>
            <table class="t tempo"><thead><tr><th>Tempo</th><th class="num">kcal na dan</th><th class="num">Do cilja</th></tr></thead><tbody id="tempa"></tbody></table>
        </div>
        <div class="note" id="sazetak" style="margin:16px 0;"></div>
        <button type="button" class="btn ghost noprint" onclick="window.print()">Ispiši plan</button>
    </div>

    <div class="prose">
        <h2>Kako kalkulator računa</h2>
        <p>
            Prvo izračuna <strong>bazalni metabolizam</strong>, koliko kalorija tijelo potroši u mirovanju, po formuli
            Mifflin-St Jeor, koja se danas smatra najtočnijom za odrasle:
        </p>
        <ul>
            <li>muškarci: 10 × težina (kg) + 6,25 × visina (cm) − 5 × dob + 5</li>
            <li>žene: 10 × težina (kg) + 6,25 × visina (cm) − 5 × dob − 161</li>
        </ul>
        <p>
            Taj broj pomnoži s faktorom kretanja (od 1,2 za sjedilački život do 1,9 za težak fizički posao) i dobije
            <strong>dnevnu potrošnju</strong>: koliko kalorija možeš pojesti da ostaneš na istoj težini. Za mršavljenje od toga
            oduzme manjak. Kilogram masnog tkiva ima oko <strong>7.700 kcal</strong>, pa za 0,5 kg tjedno treba jesti oko
            550 kcal dnevno manje od potrošnje.
        </p>
        <p>
            Sve formule su procjena. Ako nakon 3 do 4 tjedna težina ne pada kako je predviđeno, smanji unos za još 100 do 200 kcal
            ili dodaj kretanja. Ako pada brže, slobodno jedi malo više.
        </p>

        <h2>Kako mršaviti u praksi</h2>
        <ol>
            <li><strong>Jedi malo manje, ali ne gladuj.</strong> Umjeren manjak od 300 do 600 kcal lakše je izdržati mjesecima. Prestrogi režim obično završi prejedanjem i vraćanjem kilograma.</li>
            <li><strong>Bjelančevine u svakom obroku.</strong> Meso, riba, jaja, svježi sir, jogurt, grah i leća drže sitost i čuvaju mišiće. Recepti s puno bjelančevina, a malo kalorija, poput <a href="/recepti/fitness-burek-od-rizinog-papira">fitness bureka od rižinog papira</a>, dobro dođu.</li>
            <li><strong>Pazi na kalorije koje se piju.</strong> Pola litre piva ima oko 210 kcal, čaša vina oko 120 kcal, a pola litre soka oko 220 kcal. Voda, čaj i kava bez šećera nemaju ih gotovo nimalo.</li>
            <li><strong>Povrće za volumen.</strong> Pola tanjura povrća daje sitost uz malo kalorija. Kruh, tjesteninu i krumpir ne moraš izbaciti, samo pazi na količinu: koliko je to na tanjuru, provjeri u <a href="/tablica-kalorija">tablici kalorija</a>.</li>
            <li><strong>Hodaj.</strong> 8.000 do 10.000 koraka dnevno potroši 250 do 400 kcal više, a ne povećava glad kao naporan trening. Trening snage 2 do 3 puta tjedno čuva mišiće.</li>
            <li><strong>Spavaj 7 do 8 sati.</strong> Neispavanost diže glad, posebno za slatkim i masnim.</li>
            <li><strong>Važi se jednom tjedno, u isto vrijeme.</strong> Težina se iz dana u dan mijenja i za kilogram zbog vode i soli. Gledaj prosjek kroz nekoliko tjedana.</li>
        </ol>

        <h2>Koliko brzo je zdravo mršaviti</h2>
        <p>
            Za većinu ljudi preporučuje se <strong>0,5 do 1 % tjelesne težine tjedno</strong>, što je uglavnom 0,5 do 1 kg.
            Brže mršavljenje češće znači gubitak mišića i vode te veći umor i glad. Kalkulator zato ne spušta unos ispod
            <strong>1.200 kcal za žene i 1.500 kcal za muškarce</strong>. Ako izabrani tempo traži manje od toga, pokaže koliko
            je stvarno realno.
        </p>

        <h2>Česta pitanja</h2>
        <h3>Zašto sam prestao/la mršaviti iako jedem isto?</h3>
        <p>
            Kako gubiš kilograme, tijelo troši manje: manje tijelo treba manje energije, a i nesvjesno se manje krećeš. Svakih
            5 kg upiši novu težinu u kalkulator i dobit ćeš novi dnevni unos.
        </p>
        <h3>Moram li brojati kalorije cijeli život?</h3>
        <p>
            Ne. Brojanje nekoliko tjedana nauči te koliko je zapravo porcija i gdje su skrivene kalorije. Poslije je dovoljno
            povremeno provjeriti i pratiti težinu.
        </p>
        <h3>Vrijedi li kalkulator za trudnice, dojilje i djecu?</h3>
        <p>
            Ne. Kalkulator je za zdrave odrasle osobe. Trudnice, dojilje, djeca, sportaši natjecatelji i osobe s bolestima poput
            dijabetesa ili bolesti štitnjače neka se o prehrani posavjetuju s liječnikom ili nutricionistom.
        </p>

        <h2 id="izvori">Izvori</h2>
        <ul class="izvori">
            <li><strong>Bazalni metabolizam (formula Mifflin-St Jeor):</strong> Mifflin MD, St Jeor ST i sur. A new predictive equation for resting energy expenditure in healthy individuals. <em>American Journal of Clinical Nutrition</em>, 1990; 51(2): 241–247. <a href="https://doi.org/10.1093/ajcn/51.2.241" target="_blank" rel="noopener">doi.org/10.1093/ajcn/51.2.241</a></li>
            <li><strong>Točnost formule u odnosu na druge:</strong> Frankenfield D i sur. Comparison of predictive equations for resting metabolic rate in healthy nonobese and obese adults: a systematic review. <em>Journal of the American Dietetic Association</em>, 2005; 105(5): 775–789. <a href="https://doi.org/10.1016/j.jada.2005.02.005" target="_blank" rel="noopener">doi.org/10.1016/j.jada.2005.02.005</a></li>
            <li><strong>Faktori tjelesne aktivnosti:</strong> FAO/WHO/UNU. Human energy requirements, Report of a Joint FAO/WHO/UNU Expert Consultation, Rim, 2004. <a href="https://www.fao.org/4/y5686e/y5686e00.htm" target="_blank" rel="noopener">fao.org</a></li>
            <li><strong>Oko 7.700 kcal po kilogramu tjelesne masti:</strong> Hall KD. What is the required energy deficit per unit weight loss? <em>International Journal of Obesity</em>, 2008; 32(3): 573–576. <a href="https://doi.org/10.1038/sj.ijo.0803720" target="_blank" rel="noopener">doi.org/10.1038/sj.ijo.0803720</a></li>
            <li><strong>Tempo mršavljenja (0,5 do 1 kg tjedno):</strong> Centers for Disease Control and Prevention (CDC). Losing Weight. <a href="https://www.cdc.gov/healthy-weight-growth/losing-weight/index.html" target="_blank" rel="noopener">cdc.gov</a></li>
            <li><strong>Najmanji dnevni unos (1.200 kcal žene, 1.500 kcal muškarci) bez nadzora liječnika:</strong> Harvard Health Publishing. Calorie counting made easy. <a href="https://www.health.harvard.edu/staying-healthy/calorie-counting-made-easy" target="_blank" rel="noopener">health.harvard.edu</a></li>
            <li><strong>Indeks tjelesne mase i zdrav raspon (18,5 do 24,9):</strong> Svjetska zdravstvena organizacija (WHO). A healthy lifestyle: WHO recommendations. <a href="https://www.who.int/europe/news-room/fact-sheets/item/a-healthy-lifestyle---who-recommendations" target="_blank" rel="noopener">who.int</a></li>
            <li><strong>Bjelančevine (oko 1,4 do 2,0 g/kg, više pri smanjenom unosu kalorija):</strong> Jäger R i sur. International Society of Sports Nutrition Position Stand: protein and exercise. <em>Journal of the International Society of Sports Nutrition</em>, 2017; 14: 20. <a href="https://doi.org/10.1186/s12970-017-0177-8" target="_blank" rel="noopener">doi.org/10.1186/s12970-017-0177-8</a></li>
            <li><strong>Udio masti (20 do 35 % energije) i preporučeni unos vode:</strong> Europska agencija za sigurnost hrane (EFSA). Dietary Reference Values for nutrients, Summary report, 2017. <a href="https://doi.org/10.2903/sp.efsa.2017.e15121" target="_blank" rel="noopener">doi.org/10.2903/sp.efsa.2017.e15121</a></li>
            <li><strong>Tjelesna aktivnost:</strong> Svjetska zdravstvena organizacija (WHO). Physical activity, fact sheet. <a href="https://www.who.int/news-room/fact-sheets/detail/physical-activity" target="_blank" rel="noopener">who.int</a></li>
            <li><strong>Kalorije u namirnicama i pićima:</strong> U.S. Department of Agriculture, FoodData Central. <a href="https://fdc.nal.usda.gov/" target="_blank" rel="noopener">fdc.nal.usda.gov</a></li>
        </ul>
        <p class="hint">Kalkulator daje procjenu za zdrave odrasle osobe i služi za informaciju. Nije medicinski savjet ni zamjena za savjet liječnika, nutricionista ili dijetetičara.</p>
    </div>
    @include('site._ostali-kalkulatori')
@endsection

@push('scripts')
<style>
    .red3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px 18px; }
    .red3 select, .red3 input { max-width: 100%; }
    .red3 input[type=number] { max-width: 120px; }
    .jed { color: var(--muted); margin-left: 4px; }
    h3.pod { margin: 24px 0 4px; font-size: 1.05rem; }
    .sitno { display: block; color: var(--dim); font-weight: 400; font-size: .82rem; }
    .tool table.t { table-layout: auto; }
    .kartice { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin: 18px 0 6px; }
    .kartica { background: var(--card2, rgba(255,255,255,.04)); border: 1px solid var(--line); border-radius: 14px; padding: 14px 16px; }
    .kartica .k-n { color: var(--muted); font-size: .85rem; font-weight: 600; }
    .kartica .k-b { font-size: 1.7rem; font-weight: 800; line-height: 1.15; margin-top: 4px; }
    .kartica .k-b small { font-size: .85rem; font-weight: 600; color: var(--muted); margin-left: 3px; }
    .kartica .k-o { color: var(--dim); font-size: .82rem; margin-top: 4px; }
    .kartica.glavna { border-color: var(--o); background: var(--ol, rgba(255,120,40,.08)); }
    .kartica.glavna .k-b { color: var(--o); }
    .upoz { border-color: #e0a020; margin: 12px 0 0; }
    @media (max-width: 760px) {
        .red3 { grid-template-columns: 1fr 1fr; }
        .kartice { grid-template-columns: 1fr 1fr; }
        .tool table.t td, .tool table.t th { padding: 10px 6px; }
    }
</style>
<script>
(function () {
    var nf = new Intl.NumberFormat('hr-HR', { maximumFractionDigits: 1 }), nf2 = new Intl.NumberFormat('hr-HR', { maximumFractionDigits: 2 }), n0 = new Intl.NumberFormat('hr-HR', { maximumFractionDigits: 0 });
    function $(id) { return document.getElementById(id); }
    function num(id) { return Math.max(0, parseFloat(String($(id).value).replace(',', '.')) || 0); }
    function kcal(x) { return n0.format(Math.round(x / 10) * 10); }
    function datum(d) { return String(d.getDate()).padStart(2, '0') + '.' + String(d.getMonth() + 1).padStart(2, '0') + '.' + d.getFullYear() + '.'; }
    function trajanje(tj) {
        if (tj < 1) return 'manje od tjedan dana';
        if (tj < 9) { var t = Math.ceil(tj); return t + (t === 1 ? ' tjedan' : t < 5 ? ' tjedna' : ' tjedana'); }
        var mj = Math.round(tj / 4.345); return mj + (mj === 1 ? ' mjesec' : mj < 5 ? ' mjeseca' : ' mjeseci');
    }
    function kartica(naziv, broj, jed, opis, glavna) {
        return '<div class="kartica' + (glavna ? ' glavna' : '') + '"><div class="k-n">' + naziv + '</div><div class="k-b">' + broj + '<small>' + jed + '</small></div>' + (opis ? '<div class="k-o">' + opis + '</div>' : '') + '</div>';
    }

    function calc() {
        var m = $('spol').value === 'm', dob = num('dob'), vis = num('visina'), kg = num('tezina'), cilj = num('cilj');
        var akt = +$('akt').value, tempo = +$('tempo').value, ok = dob >= 15 && vis >= 120 && kg >= 30;
        $('detalji').hidden = !ok;
        if (!ok) { $('kartice').innerHTML = ''; $('sazetak').style.display = 'none'; $('hint').textContent = 'Upiši dob, visinu i težinu.'; return; }

        // Mifflin-St Jeor, pa faktor kretanja
        var bmr = 10 * kg + 6.25 * vis - 5 * dob + (m ? 5 : -161), tdee = bmr * akt;
        var bmi = kg / Math.pow(vis / 100, 2), zdravoOd = 18.5 * Math.pow(vis / 100, 2), zdravoDo = 24.9 * Math.pow(vis / 100, 2);
        var bmiOpis = bmi < 18.5 ? 'pothranjenost' : bmi < 25 ? 'normalna težina' : bmi < 30 ? 'prekomjerna težina' : 'pretilost';
        var minimum = m ? 1500 : 1200, mrsavi = cilj > 0 && cilj < kg;

        function plan(t) {
            var cil = tdee - t * 7700 / 7, stvarno = t, ogr = false;
            if (cil < minimum) { cil = minimum; stvarno = Math.max(0, (tdee - minimum) * 7 / 7700); ogr = true; }
            return { kcal: cil, tjedno: stvarno, tjedana: stvarno > 0 ? (kg - cilj) / stvarno : Infinity, ogranicen: ogr };
        }
        var p = mrsavi ? plan(tempo) : { kcal: tdee, tjedno: 0, tjedana: 0, ogranicen: false };

        $('hint').innerHTML = 'BMI <strong>' + nf.format(bmi) + '</strong> (' + bmiOpis + '). Zdrava težina za tvoju visinu je otprilike <strong>'
            + n0.format(zdravoOd) + '–' + n0.format(zdravoDo) + ' kg</strong>.';

        var k = kartica(mrsavi ? 'Jedi dnevno za mršavljenje' : 'Jedi dnevno da zadržiš težinu', kcal(p.kcal), 'kcal', mrsavi ? 'oko ' + nf2.format(Math.round(p.tjedno * 20) / 20) + ' kg manje tjedno' : '', true)
            + kartica('Dnevna potrošnja', kcal(tdee), 'kcal', 's ovoliko ostaješ na istoj težini')
            + kartica('Bazalni metabolizam', kcal(bmr), 'kcal', 'potrošnja u mirovanju');
        if (mrsavi && isFinite(p.tjedana)) {
            var d = new Date(); d.setDate(d.getDate() + Math.round(p.tjedana * 7));
            k += kartica('Do cilja', trajanje(p.tjedana), '', 'oko ' + datum(d) + ' za ' + nf.format(kg - cilj) + ' kg', false);
        }
        $('kartice').innerHTML = k;

        // upozorenja: minimum kalorija, cilj ispod zdrave težine, prebrz tempo
        var u = [];
        if (p.ogranicen) u.push('Za tempo od ' + nf2.format(tempo) + ' kg tjedno trebalo bi jesti manje od ' + n0.format(minimum) + ' kcal, a ispod toga se bez liječnika ne preporučuje ići. Zato je računano s ' + n0.format(minimum) + ' kcal i oko ' + nf.format(p.tjedno) + ' kg tjedno. Brže možeš uz više kretanja.');
        if (mrsavi && cilj < zdravoOd) u.push('Ciljna težina je ispod zdravog raspona za tvoju visinu (BMI ispod 18,5). Razmisli o višem cilju.');
        if (mrsavi && tempo > kg * 0.01) u.push('Tempo od ' + nf2.format(tempo) + ' kg tjedno je više od 1 % tvoje težine. Sporije mršavljenje lakše se održi i manje troši mišiće.');
        $('upoz').hidden = !u.length; $('upoz').innerHTML = u.join('<br><br>');

        // makronutrijenti: bjelančevine 1,8 g/kg ciljne težine (kod pretilosti računato od gornje zdrave težine), masti 25 % (barem 0,6 g/kg), ostatak UH
        var refKg = Math.min(mrsavi ? cilj : kg, zdravoDo + 0.1 * Math.max(0, kg - zdravoDo));
        var bj = Math.round(1.8 * refKg), ma = Math.max(Math.round(p.kcal * 0.25 / 9), Math.round(0.6 * refKg)), uh = Math.max(50, Math.round((p.kcal - bj * 4 - ma * 9) / 4));
        $('makro').innerHTML = [['Bjelančevine', bj, 4], ['Ugljikohidrati', uh, 4], ['Masti', ma, 9]].map(function (r) {
            return '<tr><td>' + r[0] + '</td><td class="num"><strong>' + r[1] + ' g</strong></td><td class="num">' + kcal(r[1] * r[2]) + '</td></tr>';
        }).join('') + '<tr><td>Voda</td><td class="num"><strong>' + nf.format(Math.round(kg * 0.035 * 10) / 10) + ' L</strong></td><td class="num">0</td></tr>';

        $('obroci').innerHTML = [['Doručak', 0.25], ['Ručak', 0.35], ['Užina', 0.1], ['Večera', 0.3]].map(function (r) {
            return '<tr><td>' + r[0] + '</td><td class="num"><strong>' + kcal(p.kcal * r[1]) + ' kcal</strong><span class="sitno">' + Math.round(bj * r[1]) + ' g bjelančevina</span></td></tr>';
        }).join('');

        $('tempa').innerHTML = mrsavi ? [0.25, 0.5, 0.75, 1].map(function (t) {
            var x = plan(t);
            return '<tr' + (t === tempo ? ' style="font-weight:800"' : '') + '><td>' + nf2.format(t) + ' kg tjedno' + (x.ogranicen ? '<span class="sitno">ispod minimuma, stvarno ' + nf.format(x.tjedno) + ' kg</span>' : '') + '</td><td class="num">' + kcal(x.kcal) + '</td><td class="num">' + (isFinite(x.tjedana) ? trajanje(x.tjedana) : '–') + '</td></tr>';
        }).join('') : '<tr><td colspan="3">Ciljna težina nije manja od trenutne, pa je prikazan unos za održavanje.</td></tr>';

        var s = [];
        if (mrsavi) {
            s.push('Jedi oko <strong>' + kcal(p.kcal) + ' kcal</strong> dnevno, od toga <strong>' + bj + ' g bjelančevina</strong>');
            s.push('To je oko <strong>' + kcal(tdee - p.kcal) + ' kcal manje</strong> od tvoje potrošnje, ili ' + kcal((tdee - p.kcal) * 7) + ' kcal tjedno');
            s.push('Svakih 5 kg manje upiši novu težinu: potrošnja se smanjuje kako mršaviš');
        } else {
            s.push('Za održavanje težine jedi oko <strong>' + kcal(tdee) + ' kcal</strong> dnevno');
        }
        $('sazetak').innerHTML = s.join('<br>'); $('sazetak').style.display = '';

        var url = new URL(location.href);
        [['spol', $('spol').value], ['dob', dob], ['visina', vis], ['tezina', kg], ['cilj', cilj], ['akt', akt], ['tempo', tempo]].forEach(function (x) { url.searchParams.set(x[0], String(x[1])); });
        history.replaceState(null, '', url);
    }

    // podaci iz linka (podijeljeni izračun)
    var q = new URLSearchParams(location.search);
    ['spol', 'dob', 'visina', 'tezina', 'cilj', 'akt', 'tempo'].forEach(function (id) {
        var v = q.get(id); if (v === null || v === '') return;
        var el = $(id);
        if (el.tagName === 'SELECT') { if ([].some.call(el.options, function (o) { return o.value === v; })) el.value = v; } else if (+v > 0) el.value = v;
    });
    ['dob', 'visina', 'tezina', 'cilj'].forEach(function (id) { $(id).addEventListener('input', calc); });
    ['spol', 'akt', 'tempo'].forEach(function (id) { $(id).addEventListener('change', calc); });
    calc();
})();
</script>
@endpush
