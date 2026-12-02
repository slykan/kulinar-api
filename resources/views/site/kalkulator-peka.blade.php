@extends('site.layout', [
    'title' => 'Kalkulator za peku — koliko mesa i krumpira ispod peke po osobi',
    'description' => 'Koliko teletine, janjetine, piletine ili hobotnice i koliko krumpira ide pod peku za tvoj broj osoba, kolika peka treba, koliko dugo peći i koliko drva pripremiti za žar.',
    'nav' => 'kalkulatori',
    'narrow' => true,
    'ads' => true,
])

@section('content')
    <div class="crumbs"><a href="/">Kulinar.app</a> › <a href="/kalkulatori">Kalkulatori</a> › Peka</div>
    @include('site._kalkulator-naslov', ['h1' => '🔥 Kalkulator za peku'])
    <p class="lead">
        Pod peku po osobi ide oko <strong>400 g mesa s kosti i 300 g krumpira</strong>. Odaberi meso i upiši broj osoba, a kalkulator
        izračuna koliko mesa, krumpira, povrća i začina staviti, kolika peka treba i koliko dugo peći.
    </p>

    <div class="tool">
        <div class="red3">
            <div>
                <label for="odrasli">Odraslih</label>
                <input id="odrasli" type="number" min="0" step="1" value="6" inputmode="numeric">
            </div>
            <div>
                <label for="djeca">Djece (do 10 godina)</label>
                <input id="djeca" type="number" min="0" step="1" value="0" inputmode="numeric">
            </div>
            <div>
                <label for="meso">Meso</label>
                <select id="meso">
                    <option value="teletina" selected>teletina (s kosti)</option>
                    <option value="janjetina">janjetina (s kosti)</option>
                    <option value="mijesano">pola teletina, pola janjetina</option>
                    <option value="piletina">piletina (batci, zabatci, cijelo pile)</option>
                    <option value="svinjetina">svinjetina (vrat, rebra, but)</option>
                    <option value="hobotnica">hobotnica</option>
                </select>
            </div>
            <div>
                <label for="apetit">Apetit</label>
                <select id="apetit">
                    <option value="0.85">manji, uz predjela i salate</option>
                    <option value="1" selected>uobičajen</option>
                    <option value="1.2">dobri jedači</option>
                </select>
            </div>
        </div>
        <div class="hint" id="hint"></div>

        <table class="t" style="margin-top:22px;">
            <thead><tr><th>Sastojak</th><th class="num">Količina</th></tr></thead>
            <tbody id="rows"></tbody>
        </table>
        <div class="note" id="peka" style="margin:0 0 16px;"></div>
        <button type="button" class="btn ghost noprint" onclick="window.print()">Ispiši popis za kupnju</button>
    </div>

    <div class="prose">
        <h2>Koliko mesa i krumpira po osobi</h2>
        <table class="t">
            <thead><tr><th>Meso</th><th class="num">Po osobi</th><th class="num">Za 10 osoba</th><th class="num">Pečenje</th></tr></thead>
            <tbody>
                <tr><td>Teletina s kosti</td><td class="num">400 g</td><td class="num">4 kg</td><td class="num">2–2,5 h</td></tr>
                <tr><td>Janjetina s kosti</td><td class="num">450 g</td><td class="num">4,5 kg</td><td class="num">2–2,5 h</td></tr>
                <tr><td>Piletina (batci, cijelo pile)</td><td class="num">400 g</td><td class="num">4 kg</td><td class="num">1,5 h</td></tr>
                <tr><td>Svinjetina (vrat, rebra)</td><td class="num">350 g</td><td class="num">3,5 kg</td><td class="num">2 h</td></tr>
                <tr><td>Hobotnica (sirova)</td><td class="num">400 g</td><td class="num">4 kg</td><td class="num">1–1,5 h</td></tr>
            </tbody>
        </table>
        <p>
            Uz meso računaj <strong>300 g krumpira po osobi</strong> (neoguljenog), jer je krumpir ispod peke najtraženiji dio. Hobotnica
            se pečenjem smanji skoro na pola, zato po osobi treba 400 g sirove iako je bez kosti.
        </p>

        <h2>Kolika peka treba</h2>
        <table class="t">
            <thead><tr><th>Promjer peke</th><th class="num">Meso + krumpir</th><th class="num">Osoba</th></tr></thead>
            <tbody>
                <tr><td>40 cm</td><td class="num">do 4 kg</td><td class="num">4–5</td></tr>
                <tr><td>50 cm</td><td class="num">do 7 kg</td><td class="num">8–10</td></tr>
                <tr><td>60 cm</td><td class="num">do 10 kg</td><td class="num">12–14</td></tr>
                <tr><td>70 cm</td><td class="num">do 14 kg</td><td class="num">18–20</td></tr>
            </tbody>
        </table>
        <p>
            Meso i krumpir trebaju biti u jednom do dva sloja, a ispod zvona mora ostati barem 5–6 cm prostora. Ako je peka
            pretrpana, meso se kuha u vlastitom soku umjesto da se peče. Za veće društvo bolje je ložiti dvije peke.
        </p>

        <h2>Kako se peče pod pekom</h2>
        <ol>
            <li><strong>Žar:</strong> naloži vatru od tvrdog drva (bukva, hrast, grab) barem sat vremena prije. Treba ti žar, ne plamen.</li>
            <li><strong>Zagrij mjesto:</strong> razgrni žar, na to mjesto stavi pleh ili tepsiju da se zagrije, a zvono postavi uz vatru.</li>
            <li><strong>Složi:</strong> na dno krumpir na veće komade, na njega meso, pa luk, mrkvu i papriku. Pospi solju, paprom i ružmarinom i prelij uljem.</li>
            <li><strong>Pokrij:</strong> poklopi zvonom i lopatom ga zatrpaj žarom i pepelom, tako da i oko pleha bude žara.</li>
            <li><strong>Okreni jednom:</strong> nakon otprilike pola vremena makni žar s vrha, otvori, okreni meso i krumpir, po želji podlij vinom ili juhom, pa ponovno zatrpaj žarom.</li>
            <li><strong>Završi:</strong> pred kraj otvori, provjeri je li meso mekano i krumpir zapečen, pa po potrebi još 15–20 minuta peci bez zvona na žaru da dobije boju.</li>
        </ol>

        <h2>Česta pitanja</h2>
        <h3>Koliko drva treba za peku?</h3>
        <p>
            Za jednu peku od 50 cm računaj oko <strong>15–20 kg suhog tvrdog drva</strong>: dio za početni žar, a ostalo da žar
            nadopunjavaš tijekom pečenja. Meko drvo (jela, bor) brzo izgori, puno se dimi i ne daje dovoljno žara.
        </p>
        <h3>Može li peka u pećnici?</h3>
        <p>
            Može nešto slično: meso i krumpir složi u veliku posudu s poklopcem (ili pokrij folijom) i peci 1,5–2 sata na
            180 °C, a zadnjih 30 minuta bez poklopca na 200 °C. Nema mirisa dima, ali meso ostane sočno. Vremena za pečenje
            u pećnici po vrsti mesa ima <a href="/kalkulatori/pecenje">kalkulator pečenja</a>.
        </p>
        <h3>Treba li meso marinirati?</h3>
        <p>
            Ne mora. Teletini i janjetini dovoljni su sol, papar, ružmarin i češnjak. Piletinu možeš večer prije premazati
            uljem, češnjakom i paprikom. Hobotnicu ne treba ni soliti puno, jer je slana sama od sebe; prije pečenja je možeš
            kratko prokuhati da bude sigurno mekana.
        </p>
        <h3>Što još uz peku?</h3>
        <p>
            Dovoljna je zelena salata i kruh za umakanje soka. Za veći ručak hranu i piće izračunaj u kalkulatoru
            <a href="/kalkulatori/proslava">hrane za proslavu</a>, a krumpir za ostale priloge u kalkulatoru
            <a href="/kalkulatori/krumpir">koliko krumpira po osobi</a>.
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

    // g sirovog mesa po odrasloj osobi, vrijeme pod pekom, tekućina za podlijevanje (ml po osobi)
    var MESO = {
        teletina:   { g: 400, vrijeme: '2–2,5 sata', tek: ['Bijelo vino ili juha (podlijevanje)', 40] },
        janjetina:  { g: 450, vrijeme: '2–2,5 sata', tek: ['Bijelo vino ili juha (podlijevanje)', 40] },
        mijesano:   { g: 425, vrijeme: '2–2,5 sata', tek: ['Bijelo vino ili juha (podlijevanje)', 40] },
        piletina:   { g: 400, vrijeme: 'oko 1,5 sat', tek: ['Bijelo vino (podlijevanje)', 30] },
        svinjetina: { g: 350, vrijeme: 'oko 2 sata', tek: ['Pivo ili bijelo vino (podlijevanje)', 40] },
        hobotnica:  { g: 400, vrijeme: '1–1,5 sat', tek: ['Bijelo vino', 50] }
    };
    var PEKE = [[4000, 40], [7000, 50], [10000, 60], [14000, 70]];

    function calc() {
        var odrasli = Math.max(0, parseInt(v('odrasli'), 10) || 0), djeca = Math.max(0, parseInt(v('djeca'), 10) || 0),
            osobe = (odrasli + 0.6 * djeca) * (+v('apetit')), vr = v('meso'), m = MESO[vr], rows = [];
        var meso = osobe * m.g, krumpir = osobe * 300, f = osobe / 6; // f = koliko puta "peka za 6 osoba"
        if (osobe) {
            if (vr === 'mijesano') rows.push(['Teletina s kosti', g(meso / 2)], ['Janjetina s kosti', g(meso / 2)]);
            else rows.push([{ teletina: 'Teletina s kosti', janjetina: 'Janjetina s kosti', piletina: 'Piletina (batci, zabatci)', svinjetina: 'Svinjetina (vrat, rebra, but)', hobotnica: 'Hobotnica (sirova, očišćena)' }[vr], g(meso)]);
            rows.push(
                ['Krumpir (neoguljeni)', g(krumpir)],
                ['Crveni luk', kom(3 * f, 'glavica', 'glavice', 'glavica')],
                ['Mrkva', kom(3 * f, 'komad', 'komada', 'komada')],
                [vr === 'hobotnica' ? 'Češnjak' : 'Češnjak (po želji)', kom(6 * f, 'češanj', 'češnja', 'češnjeva')],
                ['Paprika (po želji)', kom(2 * f, 'komad', 'komada', 'komada')],
                [vr === 'hobotnica' ? 'Maslinovo ulje' : 'Ulje ili maslinovo ulje', ml(120 * f)],
                [m.tek[0], ml(m.tek[1] * osobe)],
                ['Sol', vr === 'hobotnica' ? 'malo, hobotnica je slana' : pola(2.5 * f, 'žlic')],
                ['Ružmarin', vr === 'hobotnica' ? '2–3 grančice i peršin' : kom(3 * f, 'grančica', 'grančice', 'grančica')],
                ['Papar', 'po ukusu']
            );
        }
        document.getElementById('rows').innerHTML = rows.map(function (r) { return '<tr><td>' + r[0] + '</td><td class="num"><strong>' + r[1] + '</strong></td></tr>'; }).join('');
        document.getElementById('hint').innerHTML = osobe ? 'Ukupno pod pekom oko <strong>' + g(meso + krumpir) + '</strong> mesa i krumpira. Pečenje pod pekom: <strong>' + m.vrijeme + '</strong>.' : '';

        var p = '', ukupno = meso + krumpir;
        if (osobe) {
            var peka = PEKE.filter(function (x) { return ukupno <= x[0]; })[0];
            if (peka) {
                p = '<strong>Peka: barem ' + peka[1] + ' cm</strong> promjera.';
            } else {
                var n = Math.ceil(ukupno / 10000);
                p = '<strong>Treba ' + kom(n, 'peka', 'peke', 'peka') + ' od 60 cm</strong> (ili jedna od 70 cm i jedna manja).';
            }
            var drva = Math.ceil(ukupno / 7000) * 15;
            p += ' Drva: oko ' + drva + '–' + Math.round(drva * 1.3) + ' kg suhog tvrdog drva, vatru naloži sat vremena prije.';
        }
        document.getElementById('peka').innerHTML = p;
    }
    ['meso', 'apetit'].forEach(function (id) { document.getElementById(id).addEventListener('change', calc); });
    ['odrasli', 'djeca'].forEach(function (id) { document.getElementById(id).addEventListener('input', calc); });
    calc();
})();
</script>
@endpush
