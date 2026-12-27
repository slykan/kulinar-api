@extends('site.layout', [
    'title' => 'Janje i odojak na ražnju — koliko kg po osobi i koliko dugo peći',
    'description' => 'Koliko janjetine, odojka ili praseta na ražnju za X osoba, koliko komada, koliko dugo se peče, koliko soli i drva treba. Npr. za 20 osoba odojak od oko 12 kg, 3–3,5 sata na žaru.',
    'nav' => 'kalkulatori',
    'narrow' => true,
    'ads' => true,
])

@section('content')
    <div class="crumbs"><a href="/">Kulinar.app</a> › <a href="/kalkulatori">Kalkulatori</a> › Ražanj</div>
    @include('site._kalkulator-naslov', ['h1' => '🔥 Janje i odojak na ražnju'])
    <p class="lead">Za Uskrs, krštenje, svadbu ili proslavu u dvorištu. Upiši broj gostiju, a kalkulator izračuna koliko je kilograma očišćenog janjeta, odojka ili praseta potrebno, koliko komada naručiti, okvirno vrijeme pečenja na ražnju, sol i drva.</p>

    <div class="tool">
        <div class="red3">
            <div>
                <label for="vrsta">Na ražnju je</label>
                <select id="vrsta">
                    <option value="janje" selected>Janje (8–16 kg očišćeno)</option>
                    <option value="odojak">Odojak (10–20 kg očišćeno)</option>
                    <option value="prase">Prase (25–60 kg očišćeno)</option>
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
                <input id="odrasli" type="number" min="0" step="1" value="20" inputmode="numeric">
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
            Janje, odojak i prase naručuju se <strong>očišćeni</strong>, bez iznutrica, a težina koju ti mesar kaže je težina
            koja ide na ražanj. U njoj su glava, kosti i koža, a pečenjem meso izgubi još trećinu težine. Zato po osobi treba
            računati više nego kod pečenja bez kosti:
        </p>
        <table class="t">
            <thead><tr><th>Na ražnju</th><th class="num">Po odrasloj osobi</th><th class="num">Za 20 osoba</th><th class="num">Uobičajena veličina</th></tr></thead>
            <tbody>
                <tr><td>Janje</td><td class="num">0,5–0,7 kg</td><td class="num">oko 12 kg</td><td class="num">8–16 kg</td></tr>
                <tr><td>Odojak</td><td class="num">0,5–0,7 kg</td><td class="num">oko 12 kg</td><td class="num">10–20 kg</td></tr>
                <tr><td>Prase</td><td class="num">0,45–0,6 kg</td><td class="num">oko 10,5 kg</td><td class="num">25–60 kg</td></tr>
            </tbody>
        </table>
        <p>
            Dijete do 12 godina kalkulator broji kao pola odrasle osobe. Ako na stolu ima još mesa, sarme ili hladnog
            narezka, svakog pečenja treba manje, što odabereš u polju „Na stolu je”. Kad je potrebna količina veća od
            uobičajene veličine jednog komada, kalkulator predloži dva ili više manjih: dva janjeta od 12 kg ispeku se
            ravnomjernije i brže od jednog od 24 kg, a i lakše ih je naći kod mesara.
        </p>

        <h2>Koliko traje pečenje</h2>
        <p>
            Vrijeme na ražnju najviše ovisi o žaru, vjetru i udaljenosti od vatre, pa je u kalkulatoru <strong>okvirno</strong>.
            Ovo su uobičajena vremena za dobar, ujednačen žar od tvrdog drva:
        </p>
        <table class="t">
            <thead><tr><th>Komad</th><th class="num">Vrijeme</th><th class="num">Gotovo kad je u butu uz kost</th></tr></thead>
            <tbody>
                <tr><td>Janje 10–12 kg</td><td class="num">2,5–3,5 sata</td><td class="num">70–75 °C</td></tr>
                <tr><td>Odojak 12–15 kg</td><td class="num">3–4 sata</td><td class="num">72–75 °C</td></tr>
                <tr><td>Prase 30–40 kg</td><td class="num">5–6,5 sati</td><td class="num">72–75 °C</td></tr>
            </tbody>
        </table>
        <p>
            Prvi sat meso drži dalje od žara, oko 50–60 cm, da se ispeče iznutra, a zatim ga spusti na 30–40 cm. Dobra vatra
            je ona iznad koje ruku na visini mesa možeš držati 5–6 sekundi. Svakih 20–30 minuta dodaj svježi žar ispod
            plećki i butova, jer su to najdeblji dijelovi. Pouzdan znak da je gotovo je termometar u butu uz kost, a sok koji
            izlazi mora biti bistar.
        </p>

        <h2>Sol i drva</h2>
        <ul>
            <li><strong>Sol:</strong> 20–25 g krupne soli po kilogramu mesa, iznutra i izvana, dan ranije. Meso preko noći
                stoji pokriveno na hladnom (2–4 °C).</li>
            <li><strong>Drva:</strong> okvirno 2 kg tvrdog drva (bukva, grab, hrast) po kilogramu mesa, uz zalihu. Crnogorica
                ne dolazi u obzir jer daje smolu i gorak dim. Po vjetru drva ide i više.</li>
            <li><strong>Vatra se loži</strong> sat vremena prije pečenja, da drva izgore u žar. Sa strane neka stalno gori manja
                vatra s koje se uzima novi žar.</li>
        </ul>

        <h2>Česte pogreške</h2>
        <ul>
            <li><strong>Prejak žar na početku.</strong> Koža prerano porumeni i otvrdne, a meso uz kost ostane sirovo.</li>
            <li><strong>Meso klizi po ražnju.</strong> Kralježnicu i noge treba čvrsto vezati žicom, inače se teža strana
                stalno okreće prema dolje i peče neravnomjerno.</li>
            <li><strong>Premalo vremena.</strong> Gosti dolaze u podne, a ražanj je počeo u deset. Računaj vrijeme iz
                kalkulatora, pa dodaj sat za loženje i pola sata za odmaranje mesa.</li>
            <li><strong>Jedan prevelik komad.</strong> Veliko prase od 60 kg treba jak ražanj, motor i cijeli dan. Za isti broj
                ljudi često je lakše peći dva manja.</li>
        </ul>

        <h2>Česta pitanja</h2>
        <h3>Koliko je ljudi za janje od 12 kg?</h3>
        <p>
            Janje od 12 kg dovoljno je za 17–24 odrasle osobe kad je glavno meso, ili za tridesetak kad uz njega ima još
            mesa i priloga.
        </p>
        <h3>Koliki odojak uzeti za 30 ljudi?</h3>
        <p>
            Oko 18 kg očišćenog odojka kad je jedino meso. Za 40 i više gostiju bolje su dva odojka ili jedno prase od 25–30 kg.
        </p>
        <h3>Može li se ražanj peći dan ranije?</h3>
        <p>
            Može, ali koža izgubi hrskavost. Ako moraš, ispečeno meso brzo ohladi, drži u hladnjaku i podgrij ga u pećnici
            na 180 °C, s kožom prema gore, dok iznutra ne bude vruće.
        </p>

        <p>
            Cijeli postupak korak po korak opisan je u receptu <a href="/recepti/prase-s-raznja">Prase s ražnja</a>.
            Ako pečeš u pećnici, pogledaj <a href="/kalkulatori/pecenje">kalkulator pečenja</a> i recepte
            <a href="/recepti/prasetina-u-pecnici-s-krumpirom">prasetina u pećnici s krumpirom</a> i
            <a href="/recepti/janjetina-u-pecnici-s-krumpirom">janjetina u pećnici s krumpirom</a>. Kruh, priloge i piće za
            sve goste izračunaj u kalkulatoru <a href="/kalkulatori/proslava">hrane i pića za proslavu</a>.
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
    // po: kg očišćenog po odrasloj osobi [od, do]; min/max: uobičajena veličina komada; a + b·kg = minuta na ražnju za jedan komad
    var M = {
        janje:  { ime: 'janjetine', jed: ['janje', 'janjeta', 'janjadi'], po: [0.5, 0.7], min: 8, max: 16, a: 45, b: 11 },
        odojak: { ime: 'odojka', jed: ['odojak', 'odojka', 'odojaka'], po: [0.5, 0.7], min: 10, max: 20, a: 60, b: 12 },
        prase:  { ime: 'praseta', jed: ['prase', 'praseta', 'prasadi'], po: [0.45, 0.6], min: 25, max: 60, a: 90, b: 7 }
    };
    var nf = new Intl.NumberFormat('hr-HR', { maximumFractionDigits: 1 });
    function el(id) { return document.getElementById(id); }
    function n(id) { return Math.max(0, parseFloat(String(el(id).value).replace(',', '.')) || 0); }
    function kg(x) { return nf.format(Math.round(x * 2) / 2 || 0.5) + ' kg'; }
    function sati(min) { var h = Math.floor(min / 60), m = Math.round((min % 60) / 15) * 15; if (m === 60) { h++; m = 0; } return [h ? h + ' h' : '', m ? m + ' min' : ''].join(' ').trim() || '15 min'; }
    function kom(b, j) { return b + ' ' + (b === 1 ? j[0] : b < 5 ? j[1] : j[2]); }
    function calc() {
        var m = M[el('vrsta').value], f = parseFloat(el('uloga').value),
            osobe = n('odrasli') + n('djeca') / 2, od = osobe * m.po[0] * f, doo = osobe * m.po[1] * f, sred = (od + doo) / 2;
        if (!osobe) { el('rows').innerHTML = ''; el('savjet').textContent = 'Upiši broj gostiju.'; el('hint').textContent = ''; return; }
        var komada = Math.max(1, Math.ceil(sred / m.max)), poKomadu = Math.max(m.min, sred / komada),
            ukupno = poKomadu * komada, min = m.a + m.b * poKomadu, h = '';
        h += '<tr><td>Potrebno ' + m.ime + ' (očišćeno)</td><td class="num"><strong>' + kg(sred) + '</strong></td></tr>';
        h += '<tr><td>Raspon</td><td class="num">' + kg(od) + ' – ' + kg(doo) + '</td></tr>';
        h += '<tr><td>Naruči</td><td class="num"><strong>' + kom(komada, m.jed) + ' po oko ' + kg(poKomadu) + '</strong></td></tr>';
        h += '<tr><td>Pečenje na ražnju' + (komada > 1 ? ' (svaki komad, istodobno)' : '') + '</td><td class="num"><strong>oko ' + sati(min) + '</strong></td></tr>';
        h += '<tr><td>Krupna sol (20–25 g/kg)</td><td class="num">' + nf.format(Math.round(ukupno * 22.5 / 50) * 50 / 1000) + ' kg</td></tr>';
        h += '<tr><td>Tvrdo drvo (okvirno)</td><td class="num">oko ' + Math.round(ukupno * 2 / 5) * 5 + ' kg</td></tr>';
        h += '<tr><td>Pečenog mesa s kostima</td><td class="num">oko ' + kg(ukupno * 0.65) + '</td></tr>';
        el('rows').innerHTML = h;
        var oc = osobe % 1 ? ' osoba' : osobe % 10 === 1 && osobe % 100 !== 11 ? ' osobu' : osobe % 10 >= 2 && osobe % 10 <= 4 && (osobe % 100 < 12 || osobe % 100 > 14) ? ' osobe' : ' osoba';
        el('hint').textContent = 'Računam za ' + nf.format(osobe) + oc + (n('djeca') ? ' (dijete = pola odrasle osobe)' : '') + '.';
        var savjet = 'Vrijeme je okvirno, od ' + sati(min * 0.85) + ' do ' + sati(min * 1.15) + ', uz još oko sat za loženje vatre i 15–20 minuta odmora mesa prije rezanja.';
        if (sred < m.min) savjet += ' Za ovoliko gostiju i najmanji komad (' + m.min + ' kg) bit će dovoljan, a ostatak se lako pojede hladan.';
        el('savjet').textContent = savjet;
    }
    ['vrsta', 'uloga'].forEach(function (id) { el(id).addEventListener('change', calc); });
    ['odrasli', 'djeca'].forEach(function (id) { el(id).addEventListener('input', calc); });
    calc();
})();
</script>
@endpush
