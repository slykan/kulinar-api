@extends('site.layout', [
    'title' => 'Kuhanje i bojanje jaja za Uskrs — koliko minuta i koliko boje',
    'description' => 'Koliko dugo kuhati jaja za pisanice prema veličini, koliko ljuski luka, cikle, kurkume ili crvenog kupusa i octa treba za prirodno bojanje, i koliko vode za tvoj broj jaja.',
    'nav' => 'kalkulatori',
    'narrow' => true,
    'ads' => true,
])

@section('content')
    <div class="crumbs"><a href="/">Kulinar.app</a> › <a href="/kalkulatori">Kalkulatori</a> › Kuhanje i bojanje jaja</div>
    @include('site._kalkulator-naslov', ['h1' => '🥚 Kuhanje i bojanje jaja'])
    <p class="lead">Koliko jaja skuhati za Uskrs, koliko ih dugo kuhati da budu tvrda, a ne popucaju, i koliko ljuski luka, cikle, kurkume ili crvenog kupusa treba za prirodne boje. Upiši broj osoba ili broj jaja.</p>

    <div class="tool">
        <div class="red3">
            <div>
                <label for="osobe">Osoba za stolom</label>
                <input id="osobe" type="number" min="0" step="1" value="6" inputmode="numeric">
                <div class="hint">2 jaja po osobi + nekoliko za darivanje</div>
            </div>
            <div>
                <label for="broj">Ili točan broj jaja</label>
                <input id="broj" type="number" min="0" step="1" placeholder="npr. 20" inputmode="numeric">
            </div>
            <div>
                <label for="vel">Veličina jaja</label>
                <select id="vel">
                    <option value="S">S (manja od 53 g)</option>
                    <option value="M" selected>M (53–63 g)</option>
                    <option value="L">L (63–73 g)</option>
                    <option value="XL">XL (73 g i više)</option>
                </select>
            </div>
            <div>
                <label for="temp">Jaja su</label>
                <select id="temp">
                    <option value="hl" selected>iz hladnjaka</option>
                    <option value="sob">na sobnoj temperaturi</option>
                </select>
            </div>
            <div>
                <label for="boja">Boja</label>
                <select id="boja">
                    <option value="luk" selected>ljuske luka (smeđe-crvena)</option>
                    <option value="cikla">cikla (ružičasta)</option>
                    <option value="kurkuma">kurkuma (žuta)</option>
                    <option value="kupus">crveni kupus (plava)</option>
                    <option value="kupovna">kupovna boja za jaja</option>
                </select>
            </div>
        </div>
        <div class="hint" id="hint"></div>

        <table class="t" style="margin-top:22px;">
            <tbody id="rows"></tbody>
        </table>
        <div class="note" id="savjet" style="margin:0 0 16px;"></div>
        <button type="button" class="btn ghost noprint" onclick="window.print()">Ispiši</button>
    </div>

    <div class="prose">
        <h2>Koliko dugo kuhati jaja za pisanice</h2>
        <p>
            Za pisanice jaja moraju biti <strong>tvrdo kuhana</strong>. Vrijeme se broji od trenutka kad voda proključa, a
            zatim se vatra smanji da voda samo lagano vri. Na jakom ključanju jaja udaraju jedno o drugo i pucaju.
        </p>
        <table class="t">
            <thead><tr><th>Veličina</th><th class="num">Sobna temperatura</th><th class="num">Iz hladnjaka</th></tr></thead>
            <tbody>
                <tr><td>S</td><td class="num">8 min</td><td class="num">9 min</td></tr>
                <tr><td>M</td><td class="num">9 min</td><td class="num">10 min</td></tr>
                <tr><td>L</td><td class="num">10 min</td><td class="num">11 min</td></tr>
                <tr><td>XL</td><td class="num">11 min</td><td class="num">12 min</td></tr>
            </tbody>
        </table>
        <p>
            Skuhana jaja odmah prelij hladnom vodom. Tako se zaustavi kuhanje i žutanjak ne dobije sivozeleni rub, koji se
            pojavi kad se jaja kuhaju predugo. Jaja iz hladnjaka najbolje je izvaditi sat ranije, jer naglo zagrijavanje
            češće probije ljusku. Malo octa ili soli u vodi pomaže da se bjelanjak brzo zgruša ako jaje ipak pukne.
        </p>

        <h2>Prirodne boje za jaja</h2>
        <table class="t">
            <thead><tr><th>Boja</th><th>Na 1 litru vode</th><th>Postupak</th></tr></thead>
            <tbody>
                <tr><td>Smeđe-crvena</td><td>oko 35 g suhih ljuski luka (šaka i pol) i 1–2 žlice octa</td><td>ljuske kuhaj 30 min, ohladi, jaja u njoj kuhaj i ostavi 30–60 min</td></tr>
                <tr><td>Ružičasta</td><td>oko 50 dag naribane cikle i 2 žlice octa</td><td>kuhaj 20 min, procijedi, kuhana jaja drži u boji nekoliko sati</td></tr>
                <tr><td>Žuta</td><td>3 žlice kurkume i 2 žlice octa</td><td>kuhaj 10 min, kuhana jaja drži u boji 30–60 min</td></tr>
                <tr><td>Plava</td><td>pola glavice crvenog kupusa (oko 50 dag) i 2 žlice octa</td><td>kuhaj 30 min, procijedi, kuhana jaja preko noći u hladnjaku</td></tr>
            </tbody>
        </table>
        <p>
            Bijela jaja daju svjetlije i čišće boje, a smeđa tamnije. Ocat pomaže da boja bolje prihvati ljusku, a jaja prije
            bojanja treba oprati i obrisati octom. Za uzorke se na jaje položi navlaženi listić peršina ili djeteline i čvrsto
            stegne starom najlonskom čarapom. Postupak je u receptu
            <a href="/recepti/jaja-bojana-ljuskom-luka">pisanice bojane ljuskom luka</a>.
        </p>

        <h2>Česte pogreške</h2>
        <ul>
            <li><strong>Prepuni lonac.</strong> Jaja trebaju biti u jednom redu i pokrivena vodom barem 2–3 cm. Za veliki broj
                kuhaj ih u dvije ture.</li>
            <li><strong>Jaja ravno iz hladnjaka u kipuću vodu.</strong> To je najčešći razlog pucanja. Stavi ih u hladnu ili
                mlaku vodu i zagrijavaj zajedno.</li>
            <li><strong>Predugo kuhanje.</strong> Žutanjak dobije zeleni rub i miris sumpora. Drži se vremena iz tablice.</li>
            <li><strong>Pisanice cijeli dan na stolu.</strong> Kuhana jaja koja se jedu ne trebaju stajati izvan hladnjaka dulje
                od dva sata. Jaja koja su ukras na stolu ili u košari po toplom ne jedi.</li>
        </ul>

        <h2>Česta pitanja</h2>
        <h3>Koliko jaja skuhati za Uskrs?</h3>
        <p>
            Uz šunku i hren obično dva jaja po odrasloj osobi i jedno po djetetu, a za darivanje i tucanje jajima još nekoliko.
            Kalkulator dodaje 20 % više, najmanje dva jaja.
        </p>
        <h3>Koliko dugo traju kuhana jaja?</h3>
        <p>
            Tvrdo kuhana jaja u ljusci traju u hladnjaku do tjedan dana. Oguljena jaja pojedi u roku od dan-dva.
        </p>
        <h3>Mogu li jaja kuhati u vodi od šunke?</h3>
        <p>
            Mogu, ako voda nije preslana: jaja dobiju blagi okus dima i svijetlosmeđu boju. Preslanu vodu razrijedi
            običnom vodom.
        </p>

        <p>
            Za cijeli uskrsni stol izračunaj šunku, hren, mladi luk i pincu u <a href="/kalkulatori/sunka">kalkulatoru šunke za Uskrs</a>,
            a recept za <a href="/recepti/uskrsna-pinca">uskrsnu pincu</a> je ovdje.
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
    var MIN = { S: 8, M: 9, L: 10, XL: 11 };
    // količina po litri vode, vrijeme kuhanja boje, koliko jaja stoje u boji
    var B = {
        luk:     { tvar: function (l) { return 'Suhe ljuske luka: oko ' + Math.round(l * 35 / 5) * 5 + ' g (ljuske ' + Math.round(l * 7) + '–' + Math.round(l * 8) + ' glavica)'; }, ocat: 1.5, kuha: 'ljuske kuhaj 30 min, ohladi, pa u njoj skuhaj jaja', stoji: '30–60 min (preko noći za tamnu boju)' },
        cikla:   { tvar: function (l) { return 'Naribana cikla: oko ' + Math.round(l * 50) / 100 + ' kg'; }, ocat: 2, kuha: 'kuhaj 20 min i procijedi', stoji: 'nekoliko sati ili preko noći u hladnjaku' },
        kurkuma: { tvar: function (l) { return 'Kurkuma: ' + Math.max(1, Math.round(l * 3)) + ' žlice'; }, ocat: 2, kuha: 'kuhaj 10 min', stoji: '30–60 min' },
        kupus:   { tvar: function (l) { return 'Crveni kupus: oko ' + Math.round(l * 50) / 100 + ' kg (pola glavice na litru)'; }, ocat: 2, kuha: 'kuhaj 30 min i procijedi', stoji: 'preko noći u hladnjaku' },
        kupovna: { tvar: function () { return 'Kupovna boja: prema uputi na vrećici'; }, ocat: 0, kuha: 'obično jedna vrećica na 250 ml vruće vode i žlicu octa po boji', stoji: 'prema uputi, obično nekoliko minuta' }
    };
    var nf = new Intl.NumberFormat('hr-HR', { maximumFractionDigits: 1 });
    function el(id) { return document.getElementById(id); }
    function n(id) { return Math.max(0, parseFloat(String(el(id).value).replace(',', '.')) || 0); }
    function calc() {
        var broj = Math.round(n('broj')) || (n('osobe') ? Math.ceil(n('osobe') * 2 * 1.2) : 0);
        if (n('osobe') && !n('broj')) broj = Math.max(broj, n('osobe') * 2 + 2);
        if (!broj) { el('rows').innerHTML = ''; el('savjet').textContent = 'Upiši broj osoba ili jaja.'; el('hint').textContent = ''; return; }
        var min = MIN[el('vel').value] + (el('temp').value === 'hl' ? 1 : 0),
            ture = Math.ceil(broj / 12), litara = Math.max(1, Math.ceil(Math.min(broj, 12) / 8 * 2) / 2),
            b = B[el('boja').value], h = '';
        h += '<tr><td>Jaja</td><td class="num"><strong>' + broj + '</strong>' + (n('broj') ? '' : ' (2 po osobi + 20 %)') + '</td></tr>';
        h += '<tr><td>Kuhanje od vrenja, tvrdo</td><td class="num"><strong>' + min + ' min</strong></td></tr>';
        h += '<tr><td>Lonac</td><td class="num">' + (ture > 1 ? ture + ' ture po 12 jaja, ' : '') + 'oko ' + nf.format(litara) + ' l vode</td></tr>';
        h += '<tr><td>Za boju (' + nf.format(litara) + ' l vode)</td><td class="num">' + b.tvar(litara) + '</td></tr>';
        if (b.ocat) h += '<tr><td>Ocat</td><td class="num">' + nf.format(Math.round(litara * b.ocat * 2) / 2) + ' žlice</td></tr>';
        h += '<tr><td>Priprema boje</td><td class="num">' + b.kuha + '</td></tr>';
        h += '<tr><td>Jaja u boji</td><td class="num">' + b.stoji + '</td></tr>';
        el('rows').innerHTML = h;
        el('hint').textContent = ture > 1 ? 'Za ovoliko jaja kuhaj u ' + ture + ' ture, da budu u jednom redu.' : '';
        el('savjet').textContent = 'Jaja stavi u hladnu ili mlaku vodu i zagrijavaj zajedno. Kad proključa, smanji vatru i broji ' + min +
            ' minuta, pa ih prelij hladnom vodom. Pisanice koje se jedu drži u hladnjaku i pojedi u roku od tjedan dana.';
    }
    ['vel', 'temp', 'boja'].forEach(function (id) { el(id).addEventListener('change', calc); });
    ['osobe', 'broj'].forEach(function (id) { el(id).addEventListener('input', calc); });
    calc();
})();
</script>
@endpush
