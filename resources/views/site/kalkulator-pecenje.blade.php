@extends('site.layout', [
    'title' => 'Kalkulator pečenja — koliko kg odojka, janjetine ili purice po osobi',
    'description' => 'Koliko odojka, janjetine, purice ili svinjetine kupiti za X osoba i koliko dugo peći u pećnici. Npr. za 15 osoba oko 9 kg odojka, u pećnici u dva dijela po 2–2,5 sata na 180 °C.',
    'nav' => 'kalkulatori',
    'narrow' => true,
    'ads' => true,
])

@section('content')
    <div class="crumbs"><a href="/">Kulinar.app</a> › <a href="/kalkulatori">Kalkulatori</a> › Pečenje</div>
    @include('site._kalkulator-naslov', ['h1' => '🍖 Kalkulator pečenja'])
    <p class="lead">Koliko mesa kupiti za tvoje goste i koliko ga dugo peći. Odaberi meso, upiši broj odraslih i djece, a kalkulator izračuna kilograme, temperaturu pećnice, okvirno vrijeme i kada je meso gotovo.</p>

    <div class="tool">
        <div class="red3">
            <div>
                <label for="vrsta">Meso</label>
                <select id="vrsta">
                    <option value="odojak" selected>Odojak (cijeli ili polovica)</option>
                    <option value="janje">Janjetina (s kosti)</option>
                    <option value="purica">Purica (cijela)</option>
                    <option value="but">Svinjski but ili lopatica (s kosti)</option>
                    <option value="pecenica">Svinjska pečenica ili vrat (bez kosti)</option>
                    <option value="pile">Pile (cijelo)</option>
                </select>
            </div>
            <div>
                <label for="uloga">Na stolu je</label>
                <select id="uloga">
                    <option value="1" selected>glavno i jedino meso</option>
                    <option value="0.7">uz još jedno meso ili sarmu</option>
                    <option value="0.5">jedno od više jela</option>
                </select>
            </div>
            <div>
                <label for="odrasli">Odraslih</label>
                <input id="odrasli" type="number" min="0" step="1" value="10" inputmode="numeric">
            </div>
            <div>
                <label for="djeca">Djece (do 12 godina)</label>
                <input id="djeca" type="number" min="0" step="1" value="0" inputmode="numeric">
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
        <h2>Koliko mesa po osobi</h2>
        <p>
            Kod pečenja s kosti velik dio težine su kosti, koža i ono što se ispeče, pa po osobi treba kupiti više nego što
            se pojede. Ovo su količine <strong>sirovog mesa koje kupuješ</strong>, za odraslu osobu kad je pečenje glavno jelo:
        </p>
        <table class="t">
            <thead><tr><th>Meso</th><th class="num">Po osobi (sirovo)</th><th class="num">Za 10 osoba</th></tr></thead>
            <tbody>
                <tr><td>Odojak</td><td class="num">0,5–0,7 kg</td><td class="num">oko 6 kg</td></tr>
                <tr><td>Janjetina s kosti</td><td class="num">0,45–0,6 kg</td><td class="num">oko 5 kg</td></tr>
                <tr><td>Purica, cijela</td><td class="num">0,5–0,6 kg</td><td class="num">oko 5,5 kg</td></tr>
                <tr><td>Svinjski but ili lopatica s kosti</td><td class="num">0,35–0,45 kg</td><td class="num">oko 4 kg</td></tr>
                <tr><td>Svinjska pečenica ili vrat bez kosti</td><td class="num">0,22–0,3 kg</td><td class="num">oko 2,5 kg</td></tr>
                <tr><td>Pile, cijelo</td><td class="num">0,4–0,5 kg</td><td class="num">oko 4,5 kg</td></tr>
            </tbody>
        </table>
        <p>
            Dijete do 12 godina kalkulator broji kao pola odrasle osobe. Ako je na stolu još jedno meso, sarma ili hladni
            narezak, svakog pečenja treba manje. To odabereš u polju „Na stolu je”.
        </p>

        <h2>Koliko dugo peći</h2>
        <p>
            Vrijeme u kalkulatoru je <strong>okvirno</strong> i vrijedi za pećnicu zagrijanu na navedenu temperaturu i komad
            koji je prije pečenja stajao sat vremena na sobnoj temperaturi. Svaka pećnica peče malo drukčije, a velik
            komad iz hladnjaka peče se i pola sata dulje. Pouzdano je samo mjerenje termometrom u najdebljem dijelu, ne uz kost:
        </p>
        <table class="t">
            <thead><tr><th>Meso</th><th class="num">Pećnica</th><th class="num">Unutarnja temperatura</th></tr></thead>
            <tbody>
                <tr><td>Odojak</td><td class="num">180 °C</td><td class="num">70–75 °C (meso se odvaja od kosti)</td></tr>
                <tr><td>Janjetina</td><td class="num">180 °C</td><td class="num">63 °C ružičasto, 70–75 °C pečeno</td></tr>
                <tr><td>Purica</td><td class="num">170 °C</td><td class="num">74 °C u bataku i prsima</td></tr>
                <tr><td>Svinjski but, lopatica</td><td class="num">170 °C</td><td class="num">70–75 °C (za sočno čupanje i do 90 °C)</td></tr>
                <tr><td>Pečenica, vrat</td><td class="num">180 °C</td><td class="num">63 °C + odmor</td></tr>
                <tr><td>Pile</td><td class="num">200 °C</td><td class="num">74 °C u bataku</td></tr>
            </tbody>
        </table>
        <p>
            Kad je pečeno, meso pokrij folijom i ostavi 15–20 minuta da odmori, a odojak i purica i do pola sata. Tako se
            sokovi vrate u meso i lakše se reže. Više o tome u vodiču
            <a href="/vodici/temperatura-pecenja-mesa">Temperatura pečenja mesa</a>.
        </p>

        <h2>Česta pitanja</h2>
        <h3>Koliki odojak stane u pećnicu?</h3>
        <p>
            U običnu kućnu pećnicu stane odojak od otprilike 6–8 kg, i to obično polovica ili savijen. Za veći broj gostiju
            peci ga u dva dijela, naruči pečenje u pekari ili ga peci na ražnju. Kalkulator ti predloži na koliko komada
            podijeliti meso da stane u pećnicu.
        </p>
        <h3>Koliko traje pečenje na ražnju?</h3>
        <p>
            Odojak od 10–15 kg na ražnju se peče oko <strong>3–4 sata</strong>, a janje od 10–12 kg oko <strong>2,5–3,5 sata</strong>.
            Najviše ovisi o žaru i udaljenosti od vatre. Prvi sat ražanj neka bude dalje od žara da se meso ispeče iznutra,
            a pred kraj ga približi da koža postane hrskava.
        </p>
        <h3>Kako dobiti hrskavu kožu na odojku?</h3>
        <p>
            Kožu dan ranije posoli i ostavi nepokrivenu u hladnjaku da se osuši. Za vrijeme pečenja premazuj je uljem ili
            pivom, a zadnjih 20–30 minuta pojačaj pećnicu na 220 °C. Pazi da se koža ne zapeče.
        </p>
        <h3>Treba li puricu peći pokrivenu?</h3>
        <p>
            Prva dva sata peci je pokrivenu folijom, s malo vode ili temeljca na dnu tepsije, i povremeno je zalijevaj
            sokom. Zadnjih 45 minuta skini foliju da dobije boju. Nadjev peci odvojeno, u posebnoj posudi: punjena purica
            peče se dulje, a nadjev u sredini sporo dosegne sigurnu temperaturu.
        </p>

        <p>
            Recepti: <a href="/recepti/prasetina-u-pecnici-s-krumpirom">prasetina u pećnici s krumpirom</a>,
            <a href="/recepti/janjetina-u-pecnici-s-krumpirom">janjetina u pećnici s krumpirom</a>,
            <a href="/recepti/purica-s-mlincima">purica s mlincima</a> i <a href="/recepti/prase-s-raznja">prase s ražnja</a>.
            Za pečenje na ražnju koristi kalkulator <a href="/kalkulatori/razanj">janje i odojak na ražnju</a>.
        </p>
        <p>
            Uz pečenje izračunaj i ostalo za stol u kalkulatoru <a href="/kalkulatori/proslava">hrane i pića za proslavu</a>,
            a za blagdanski jelovnik pogledaj vodič <a href="/vodici/advent-badnjak-bozic-stara-godina-jelovnik">Advent, Badnjak, Božić i Stara godina</a>.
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
    // po: kg sirovog po odrasloj osobi [od, do]; t: pećnica °C; a + b·kg = minuta za jedan komad; max: najveći komad za kućnu pećnicu
    var M = {
        odojak:   { ime: 'odojka', po: [0.5, 0.7], t: 180, a: 60, b: 18, max: 8, gotovo: '70–75 °C, meso se odvaja od kosti', komad: 'odojka (ili polovice)', raz: 'Na ražnju: oko 3–4 sata za odojak od 10–15 kg.' },
        janje:    { ime: 'janjetine', po: [0.45, 0.6], t: 180, a: 30, b: 25, max: 6, gotovo: '63 °C za ružičasto, 70–75 °C za pečeno', komad: 'komada', raz: 'Na ražnju: oko 2,5–3,5 sata za janje od 10–12 kg.' },
        purica:   { ime: 'purice', po: [0.5, 0.6], t: 170, a: 30, b: 32, max: 8, gotovo: '74 °C u bataku i prsima', komad: 'purice' },
        but:      { ime: 'buta ili lopatice', po: [0.35, 0.45], t: 170, a: 30, b: 40, max: 5, gotovo: '70–75 °C', komad: 'komada' },
        pecenica: { ime: 'pečenice ili vrata', po: [0.22, 0.3], t: 180, a: 20, b: 35, max: 3, gotovo: '63 °C, pa 10 minuta odmora', komad: 'komada' },
        pile:     { ime: 'piletine', po: [0.4, 0.5], t: 200, a: 20, b: 40, max: 2.5, gotovo: '74 °C u bataku', komad: 'pileta' }
    };
    var nf = new Intl.NumberFormat('hr-HR', { maximumFractionDigits: 1 });
    function el(id) { return document.getElementById(id); }
    function n(id) { return Math.max(0, parseFloat(String(el(id).value).replace(',', '.')) || 0); }
    function kg(x) { return nf.format(Math.round(x * 2) / 2 || 0.5) + ' kg'; }
    function sati(min) { var h = Math.floor(min / 60), m = Math.round((min % 60) / 15) * 15; if (m === 60) { h++; m = 0; } return [h ? h + ' h' : '', m ? m + ' min' : ''].join(' ').trim() || '15 min'; }
    function calc() {
        var m = M[el('vrsta').value], f = parseFloat(el('uloga').value),
            osobe = n('odrasli') + n('djeca') / 2, od = osobe * m.po[0] * f, doo = osobe * m.po[1] * f, sred = (od + doo) / 2;
        if (!osobe) { el('rows').innerHTML = ''; el('savjet').textContent = 'Upiši broj gostiju.'; el('hint').textContent = ''; return; }
        var komada = Math.max(1, Math.ceil(sred / m.max)), poKomadu = sred / komada,
            min = m.a + m.b * poKomadu, h = '';
        h += '<tr><td>Kupiti ' + m.ime + ' (sirovo)</td><td class="num"><strong>' + kg(sred) + '</strong></td></tr>';
        h += '<tr><td>Raspon</td><td class="num">' + kg(od) + ' – ' + kg(doo) + '</td></tr>';
        if (komada > 1) h += '<tr><td>Za kućnu pećnicu</td><td class="num">' + komada + ' ' + m.komad + ' po oko ' + kg(poKomadu) + '</td></tr>';
        h += '<tr><td>Temperatura pećnice</td><td class="num">' + m.t + ' °C</td></tr>';
        h += '<tr><td>Vrijeme pečenja' + (komada > 1 ? ' (jedan komad)' : '') + '</td><td class="num"><strong>oko ' + sati(min) + '</strong></td></tr>';
        h += '<tr><td>Gotovo kad je iznutra</td><td class="num">' + m.gotovo + '</td></tr>';
        el('rows').innerHTML = h;
        var oc = osobe % 1 ? ' osoba' : osobe % 10 === 1 && osobe % 100 !== 11 ? ' osobu' : osobe % 10 >= 2 && osobe % 10 <= 4 && (osobe % 100 < 12 || osobe % 100 > 14) ? ' osobe' : ' osoba';
        el('hint').textContent = 'Računam za ' + nf.format(osobe) + oc + (n('djeca') ? ' (dijete = pola odrasle osobe)' : '') + '.';
        el('savjet').innerHTML = 'Vrijeme je okvirno, od ' + sati(min * 0.85) + ' do ' + sati(min * 1.15) + '. Prvu provjeru termometrom napravi pola sata ranije. ' +
            (m.raz ? m.raz + ' ' : '') + 'Pečeno meso ostavi 15–30 minuta pokriveno folijom prije rezanja.';
    }
    ['vrsta', 'uloga'].forEach(function (id) { el(id).addEventListener('change', calc); });
    ['odrasli', 'djeca'].forEach(function (id) { el(id).addEventListener('input', calc); });
    calc();
})();
</script>
@endpush
