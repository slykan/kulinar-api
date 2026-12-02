@extends('site.layout', [
    'title' => 'Kalkulator hrane i pića za proslavu — koliko za X osoba',
    'description' => 'Koliko mesa, kruha, kolača, pića i leda za rođendan, krštenje, pričest, Božić ili roštilj. Upiši goste i trajanje i dobiješ popis za kupnju, npr. za 30 odraslih i 8 djece: oko 12 kg mesa, 72 boce piva i 15 boca vina.',
    'nav' => 'kalkulatori',
    'narrow' => true,
    'ads' => true,
])

@section('content')
    <div class="crumbs"><a href="/">Kulinar.app</a> › <a href="/kalkulatori">Kalkulatori</a> › Proslava</div>
    @include('site._kalkulator-naslov', ['h1' => '🎉 Kalkulator hrane i pića za proslavu'])
    <p class="lead">Rođendan, krštenje, pričest, krizma, Božić ili roštilj u dvorištu: upiši koliko dolazi odraslih i djece, kakva je gozba i koliko traje, a kalkulator složi popis hrane, pića i leda.</p>

    <div class="tool">
        <div class="red3">
            <div>
                <label for="vrsta">Kakva je gozba</label>
                <select id="vrsta">
                    <option value="rucak" selected>Svečani ručak ili večera (juha, pečenje, prilozi)</option>
                    <option value="hladni">Hladni stol (narezak, sir, salate, slani zalogaji)</option>
                    <option value="rostilj">Roštilj</option>
                </select>
            </div>
            <div>
                <label for="sati">Trajanje</label>
                <input id="sati" type="number" min="1" max="12" step="1" value="5" inputmode="numeric"> <span style="color:var(--muted);margin-left:4px;">sati</span>
            </div>
            <div>
                <label for="odrasli">Odraslih</label>
                <input id="odrasli" type="number" min="0" step="1" value="30" inputmode="numeric">
            </div>
            <div>
                <label for="djeca">Djece (do 12 godina)</label>
                <input id="djeca" type="number" min="0" step="1" value="8" inputmode="numeric">
            </div>
            <div>
                <label for="alk">Od alkohola se više pije</label>
                <select id="alk">
                    <option value="0.7">pivo</option>
                    <option value="0.5" selected>podjednako pivo i vino</option>
                    <option value="0.3">vino</option>
                </select>
            </div>
            <div>
                <label for="sezona">Godišnje doba</label>
                <select id="sezona">
                    <option value="zima" selected>hladnije (jesen, zima)</option>
                    <option value="ljeto">toplo (proljeće, ljeto)</option>
                </select>
            </div>
        </div>
        <div class="hint" id="hint"></div>

        <h3 class="pr-nasl">Hrana</h3>
        <table class="t"><tbody id="hrana"></tbody></table>
        <h3 class="pr-nasl">Piće</h3>
        <table class="t"><tbody id="pice"></tbody></table>
        <h3 class="pr-nasl">Ostalo</h3>
        <table class="t"><tbody id="ostalo"></tbody></table>
        <div class="note" style="margin:0 0 16px;">Količine su procjena za prosječno društvo, s malo rezerve. Ako znaš da su gosti dobri jedači ili da proslava zna potrajati, dodaj još 10–15 %. Bolje je da ostane nego da fali.</div>
        <button type="button" class="btn ghost noprint" onclick="window.print()">Ispiši popis za kupnju</button>
    </div>

    <div class="prose">
        <h2>Kako kalkulator računa</h2>
        <p>
            Hrana se računa <strong>po odrasloj osobi</strong>, a dijete do 12 godina jede otprilike pola toga. Meso je uvijek
            <strong>sirovo, onako kako ga kupuješ</strong>, jer pečenjem i roštiljanjem izgubi četvrtinu do trećinu težine.
            Kolače i kruh brojimo po osobi, neovisno o trajanju, a piće ovisi o tome koliko proslava traje.
        </p>
        <table class="t">
            <thead><tr><th>Po odrasloj osobi</th><th class="num">Ručak</th><th class="num">Hladni stol</th><th class="num">Roštilj</th></tr></thead>
            <tbody>
                <tr><td>Meso (sirovo)</td><td class="num">350 g</td><td class="num">—</td><td class="num">400 g</td></tr>
                <tr><td>Narezak i sir</td><td class="num">100 g (predjelo)</td><td class="num">250 g</td><td class="num">—</td></tr>
                <tr><td>Kruh i pecivo</td><td class="num">150 g</td><td class="num">200 g</td><td class="num">200 g</td></tr>
                <tr><td>Salate</td><td class="num">150 g</td><td class="num">200 g</td><td class="num">200 g</td></tr>
                <tr><td>Kolači</td><td class="num">4 kom</td><td class="num">4 kom</td><td class="num">3 kom</td></tr>
            </tbody>
        </table>

        <h2>Koliko pića</h2>
        <p>
            Uobičajeno pravilo za alkohol je <strong>dva pića prvi sat i po jedno svaki sljedeći sat</strong>, po odrasloj osobi
            koja pije. Kalkulator računa da pije oko 80 % odraslih. Jedno piće je boca piva od 0,5 L ili čaša vina od 1,5 dl,
            pa iz boce vina od 0,75 L izađe pet čaša. Vode treba oko 3 dl po osobi i još 2 dl po satu, ljeti
            više. Sokove piju i djeca i oni koji voze.
        </p>
        <h3>Primjer: krštenje, 30 odraslih i 8 djece, 5 sati</h3>
        <p>
            Uz pivo i vino podjednako kalkulator predlaže oko 72 boce piva od 0,5 L i 15 boca vina, 50 litara vode i 35 litara
            sokova. Ako se veći dio proslave pije gemišt, vina treba manje, a mineralne više. Neotvorene boce trgovine ponekad
            primaju natrag, pa pitaj prije kupnje.
        </p>

        <h2>Led i hlađenje</h2>
        <p>
            Zimi je dovoljno oko pola kilograma leda po osobi, ljeti i kilogram ili više, osobito ako se piće hladi u
            kadi ili frižideru s ledom. Piće ohladi dan ranije, a led kupi na dan proslave.
        </p>

        <h2>Česta pitanja</h2>
        <h3>Koliko mesa za roštilj po osobi?</h3>
        <p>
            Oko <strong>400 g sirovog mesa po odrasloj osobi</strong> ako je roštilj glavno jelo: npr. 150 g ćevapa ili pljeskavica,
            150 g vrata ili krmenadli i jedna kobasica. Za djecu pola toga. Ugljena treba otprilike kilogram na 2 kg mesa.
        </p>
        <h3>Koliko kolača za krštenje ili pričest?</h3>
        <p>
            Računaj 4 sitna kolača po osobi i, ako ima torte, po krišku torte za svakog. Torta od 26 cm daje 12–16 kriški.
            Kolači se dijele i za doma, pa ih mnogi namjerno peku ili naručuju 20–30 % više.
        </p>
        <h3>Što se može pripremiti dan ranije?</h3>
        <p>
            Juha, sarma, umaci, francuska salata, kolači i narezak na pladnjevima (pokriven folijom u hladnjaku) mogu se
            pripremiti dan ranije. Pečenje, zelena salata i kruh neka budu svježi.
        </p>

        <p>
            Za pečenje izračunaj točnu količinu u kalkulatoru <a href="/kalkulatori/pecenje">pečenja</a>, a ako je na stolu
            sarma, broj sarmi i količinu mesa dobiješ u kalkulatoru <a href="/kalkulatori/sarma">sarme</a>.
            Blagdanski jelovnik je u vodiču <a href="/vodici/advent-badnjak-bozic-stara-godina-jelovnik">Advent, Badnjak, Božić i Stara godina</a>.
        </p>
    </div>

    @include('site._ostali-kalkulatori')
@endsection

@push('scripts')
<style>
    .red3 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px 18px; }
    .red3 select, .red3 input { max-width: 100%; }
    .red3 input { max-width: 160px; }
    .pr-nasl { margin: 24px 0 2px; color: #ffb27a; font-size: 1rem; }
    @media (max-width: 760px) { .red3 { grid-template-columns: 1fr; } }
</style>
<script>
(function () {
    var nf = new Intl.NumberFormat('hr-HR', { maximumFractionDigits: 1 });
    function el(id) { return document.getElementById(id); }
    function n(id) { return Math.max(0, parseFloat(String(el(id).value).replace(',', '.')) || 0); }
    function kg(x) { return x < 1 ? Math.ceil(x * 10) * 100 + ' g' : nf.format(Math.ceil(x * 2) / 2) + ' kg'; }
    function l(x) { return nf.format(Math.ceil(x)) + ' L'; }
    function kom(x) { return Math.ceil(x) + ' kom'; }
    function boca(x) { x = Math.max(1, Math.ceil(x)); var z = x % 10, s = x % 100; return x + (z === 1 && s !== 11 ? ' boca' : z >= 2 && z <= 4 && (s < 12 || s > 14) ? ' boce' : ' boca'); }
    function red(a) { return a.map(function (r) { return '<tr><td>' + r[0] + '</td><td class="num"><strong>' + r[1] + '</strong>' + (r[2] ? '<br><span style="color:var(--dim);font-size:.82rem;font-weight:400;">' + r[2] + '</span>' : '') + '</td></tr>'; }).join(''); }
    function calc() {
        var v = el('vrsta').value, h = Math.max(1, n('sati')), o = n('odrasli'), d = n('djeca'), p = o + d / 2,
            pivo = parseFloat(el('alk').value), ljeto = el('sezona').value === 'ljeto', H = [], P = [], O = [];
        if (v === 'rucak') {
            H.push(['Juha', l(p * 0.3), 'goveđa ili kokošja, s rezancima']);
            H.push(['Meso za pečenje (sirovo)', kg(p * 0.35), 'npr. pola svinjetina, pola puretina ili teletina']);
            H.push(['Narezak i sir za predjelo', kg(p * 0.1)]);
            H.push(['Krumpir (prilog)', kg(p * 0.25)]);
            H.push(['Riža ili mlinci', kg(p * 0.05)]);
            H.push(['Salate', kg(p * 0.15), 'zelena, kupus, cikla']);
            H.push(['Kruh', kg(p * 0.15)]);
        } else if (v === 'hladni') {
            H.push(['Narezak (šunka, kulen, pršut, salama)', kg(p * 0.15)]);
            H.push(['Sir', kg(p * 0.1)]);
            H.push(['Kruh i pecivo', kg(p * 0.2)]);
            H.push(['Salate (francuska, tjestenina, povrće)', kg(p * 0.2)]);
            H.push(['Slani zalogaji (pogačice, štapići, punjena jaja)', kom(p * 4)]);
            H.push(['Kiseli krastavci, masline, povrće', kg(p * 0.05)]);
        } else {
            H.push(['Meso za roštilj (sirovo)', kg(p * 0.4), 'npr. ' + kg(p * 0.15) + ' ćevapa/pljeskavica, ' + kg(p * 0.15) + ' vrata, ' + kom(p * 0.9) + ' kobasica']);
            H.push(['Lepinje ili kruh', kg(p * 0.2)]);
            H.push(['Salate', kg(p * 0.2), 'zelena, rajčica, krumpir salata']);
            H.push(['Ajvar, senf, umaci', kg(p * 0.04)]);
            H.push(['Luk (za ćevape)', kg(p * 0.05)]);
        }
        H.push(['Kolači', kom(p * (v === 'rostilj' ? 3 : 4)), 'uz to torta ako je ima (12–16 kriški po torti od 26 cm)']);

        var pijuca = o * 0.8, pica = pijuca * (2 + (h - 1));
        if (o) {
            P.push(['Pivo (boce 0,5 L)', boca(pica * pivo), l(pica * pivo * 0.5)]);
            P.push(['Vino (boce 0,75 L)', boca(pica * (1 - pivo) / 5), 'za gemišt dodaj isto toliko litara mineralne']);
            P.push(['Rakija i liker (boce 0,7 L)', boca(o * 0.03 / 0.7), 'za dobrodošlicu, oko 1 čašica po osobi']);
        }
        P.push(['Voda (negazirana i mineralna)', l((o + d) * (0.3 + 0.2 * h) * (ljeto ? 1.4 : 1))]);
        P.push(['Sokovi', l((o * 0.15 + d * 0.3) * h * (ljeto ? 1.3 : 1))]);
        if (o) P.push(['Kava', Math.ceil(o * 1.2) + ' šalica', kg(o * 1.2 * 0.008) + ' mljevene kave']);

        O.push(['Led', kg((o + d) * (ljeto ? 1 : 0.5))]);
        if (v === 'rostilj') O.push(['Ugljen', kg(p * 0.4 / 2 + 2)]);
        O.push(['Salvete', kom((o + d) * 3)]);
        if (v !== 'rucak') O.push(['Jednokratni tanjuri (ako ih koristiš)', kom((o + d) * 2.5)]);

        el('hrana').innerHTML = red(H);
        el('pice').innerHTML = red(P);
        el('ostalo').innerHTML = red(O);
        el('hint').textContent = (o + d) ? 'Ukupno gostiju: ' + (o + d) + '. Dijete za hranu računamo kao pola odrasle osobe, pa je ukupno ' + nf.format(p) + ' porcija.' : 'Upiši broj gostiju.';
    }
    ['vrsta', 'alk', 'sezona'].forEach(function (id) { el(id).addEventListener('change', calc); });
    ['sati', 'odrasli', 'djeca'].forEach(function (id) { el(id).addEventListener('input', calc); });
    calc();
})();
</script>
@endpush
