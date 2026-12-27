@extends('site.layout', [
    'title' => 'Kalkulator šunke za Uskrs — koliko šunke po osobi i koliko dugo kuhati',
    'description' => 'Koliko dimljene šunke kupiti za uskrsni doručak, koliko je dugo namakati i kuhati (oko 30 minuta po kg s kosti), te koliko jaja, hrena, mladog luka i pince treba za tvoj broj osoba.',
    'nav' => 'kalkulatori',
    'narrow' => true,
    'ads' => true,
])

@section('content')
    <div class="crumbs"><a href="/">Kulinar.app</a> › <a href="/kalkulatori">Kalkulatori</a> › Šunka za Uskrs</div>
    @include('site._kalkulator-naslov', ['h1' => '🍖 Kalkulator šunke za Uskrs'])
    <p class="lead">Upiši koliko vas je za uskrsnim stolom ili koliko je teška šunka koju imaš. Kalkulator izračuna koliko šunke treba, koliko je dugo namakati i kuhati, te koliko jaja, hrena, mladog luka, rotkvica i pince staviti uz nju.</p>

    <div class="tool">
        <div class="red3">
            <div>
                <label for="vrsta">Šunka</label>
                <select id="vrsta">
                    <option value="kost" selected>dimljena, s kosti</option>
                    <option value="bez">dimljena, bez kosti (u mrežici)</option>
                </select>
            </div>
            <div>
                <label for="sol">Koliko je slana</label>
                <select id="sol">
                    <option value="domaca" selected>domaća, jače soljena i dimljena</option>
                    <option value="blaga">kupovna, blago dimljena</option>
                </select>
            </div>
            <div>
                <label for="odrasli">Odraslih</label>
                <input id="odrasli" type="number" min="0" step="1" value="8" inputmode="numeric">
            </div>
            <div>
                <label for="djeca">Djece (do 12 godina)</label>
                <input id="djeca" type="number" min="0" step="1" value="0" inputmode="numeric">
            </div>
            <div>
                <label for="imam">Već imam šunku od (kg)</label>
                <input id="imam" type="number" min="0" step="0.1" placeholder="npr. 3,2" inputmode="decimal">
                <div class="hint">nije obavezno, za točno vrijeme kuhanja</div>
            </div>
        </div>
        <div class="hint" id="hint"></div>

        <table class="t" style="margin-top:22px;">
            <tbody id="rows"></tbody>
        </table>
        <h3 style="margin:18px 0 6px;">Uz šunku na stolu</h3>
        <table class="t">
            <tbody id="uz"></tbody>
        </table>
        <div class="note" id="savjet" style="margin:0 0 16px;"></div>
        <button type="button" class="btn ghost noprint" onclick="window.print()">Ispiši</button>
    </div>

    <div class="prose">
        <h2>Koliko šunke po osobi</h2>
        <p>
            Za uskrsni doručak, kad je šunka glavno jelo uz jaja i hren, računaj oko <strong>25 dag šunke s kosti</strong> ili
            <strong>20 dag šunke bez kosti</strong> po odrasloj osobi. Kost i koža čine dobar dio težine, a šunka kuhanjem
            izgubi i dio vode. Šunka koja ostane jede se još danima, pa nije šteta uzeti malo veću.
        </p>
        <table class="t">
            <thead><tr><th>Osoba</th><th class="num">S kosti</th><th class="num">Bez kosti</th></tr></thead>
            <tbody>
                <tr><td>4</td><td class="num">1 kg</td><td class="num">0,8 kg</td></tr>
                <tr><td>6</td><td class="num">1,5 kg</td><td class="num">1,2 kg</td></tr>
                <tr><td>10</td><td class="num">2,5 kg</td><td class="num">2 kg</td></tr>
                <tr><td>15</td><td class="num">3,75 kg</td><td class="num">3 kg</td></tr>
            </tbody>
        </table>

        <h2>Koliko dugo kuhati</h2>
        <table class="t">
            <thead><tr><th>Korak</th><th>Šunka s kosti</th><th>Šunka bez kosti</th></tr></thead>
            <tbody>
                <tr><td>Namakanje u hladnoj vodi</td><td colspan="2">domaća slana preko noći (8–12 sati), blago dimljena 2–3 sata</td></tr>
                <tr><td>Kuhanje od vrenja, na tihoj vatri</td><td>oko 30 min po kg</td><td>oko 25 min po kg</td></tr>
                <tr><td>Gotovo kad</td><td>se kost lako pomiče ili je iznutra oko 70 °C</td><td>je iznutra oko 70 °C</td></tr>
                <tr><td>Hlađenje u vodi od kuhanja</td><td colspan="2">barem 1 sat, pa u hladnjak</td></tr>
            </tbody>
        </table>
        <p>
            Šunka se stavi u hladnu vodu tako da bude potpuno pokrivena, doda se lovor, papar, luk, mrkva i češnjak. Kad
            voda proključa, skine se pjena i vatra smanji toliko da se voda jedva miče. Na jakom ključanju meso postane
            žilavo i suho. Cijeli postupak je u receptu <a href="/recepti/kuhana-sunka-s-hrenom">kuhana šunka s hrenom za Uskrs</a>.
        </p>

        <h2>Česte pogreške</h2>
        <ul>
            <li><strong>Preslana šunka.</strong> Domaća šunka bez namakanja zna biti preslana za jelo. Ako ne znaš koliko je
                slana, odreži tanku plošku, kratko je skuhaj i probaj prije nego odlučiš koliko je namakati.</li>
            <li><strong>Jako ključanje.</strong> Brže nije bolje: šunka se kuha tiho, a vrijeme se broji od trenutka kad voda
                proključa.</li>
            <li><strong>Vađenje iz vruće vode.</strong> Šunka izvađena odmah iz lonca brzo se osuši. Ostavi je da se hladi u
                vodi barem sat vremena.</li>
            <li><strong>Prolijevanje vode od šunke.</strong> Procijeđena voda je odličan temeljac za juhu od graška, grah ili
                ričet. U njoj se mogu skuhati i jaja, ako nije preslana.</li>
        </ul>

        <h2>Česta pitanja</h2>
        <h3>Koliko jaja po osobi za Uskrs?</h3>
        <p>
            Uz šunku se obično računaju dva jaja po odrasloj osobi, a jedno po djetetu. Za bojanje i darivanje skuhaj koje više.
            Vrijeme kuhanja i boje izračunaj u <a href="/kalkulatori/jaja">kalkulatoru kuhanja i bojanja jaja</a>.
        </p>
        <h3>Koliko dugo stoji kuhana šunka?</h3>
        <p>
            Dobro zamotana u hladnjaku 3–4 dana. Za duže čuvanje nareži je i zamrzni u porcijama.
        </p>
        <h3>Može li se šunka kuhati dan ranije?</h3>
        <p>
            Može i često je bolje: ohlađena šunka lakše se reže na tanke ploške. Skuhaj je na Veliku subotu, ohladi u vodi
            i spremi u hladnjak.
        </p>

        <p>
            Uz šunku pripremi <a href="/recepti/domaci-hren">domaći hren</a> ili <a href="/recepti/hren-s-jabukom">hren s jabukom</a>,
            <a href="/recepti/jaja-bojana-ljuskom-luka">pisanice bojane ljuskom luka</a> i <a href="/recepti/uskrsna-pinca">uskrsnu pincu</a>.
            Za ručak poslije doručka pogledaj <a href="/kalkulatori/razanj">janje i odojak na ražnju</a>.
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
    var S = { kost: { po: 0.25, minKg: 30, ime: 's kosti' }, bez: { po: 0.2, minKg: 25, ime: 'bez kosti' } };
    var nf = new Intl.NumberFormat('hr-HR', { maximumFractionDigits: 2 });
    function el(id) { return document.getElementById(id); }
    function n(id) { return Math.max(0, parseFloat(String(el(id).value).replace(',', '.')) || 0); }
    function sati(min) { var h = Math.floor(min / 60), m = Math.round((min % 60) / 5) * 5; if (m === 60) { h++; m = 0; } return [h ? h + ' h' : '', m ? m + ' min' : ''].join(' ').trim() || '5 min'; }
    function cijelo(x) { return Math.max(1, Math.ceil(x)); }
    function calc() {
        var s = S[el('vrsta').value], odr = n('odrasli'), dj = n('djeca'), osobe = odr + dj / 2, imam = n('imam');
        var treba = Math.round(osobe * s.po * 10) / 10, sunka = imam || treba, h = '';
        if (!osobe && !imam) { el('rows').innerHTML = ''; el('uz').innerHTML = ''; el('savjet').textContent = 'Upiši broj osoba ili težinu šunke.'; el('hint').textContent = ''; return; }
        if (osobe) h += '<tr><td>Šunke ' + s.ime + ' za ' + nf.format(osobe) + ' osoba</td><td class="num"><strong>' + nf.format(treba) + ' kg</strong></td></tr>';
        if (imam && osobe) h += '<tr><td>Tvoja šunka je dovoljna za</td><td class="num">oko ' + Math.floor(imam / s.po) + ' odraslih</td></tr>';
        h += '<tr><td>Namakanje u hladnoj vodi</td><td class="num">' + (el('sol').value === 'domaca' ? 'preko noći, 8–12 h' : '2–3 h') + '</td></tr>';
        h += '<tr><td>Kuhanje od vrenja' + (imam ? ' (' + nf.format(imam) + ' kg)' : '') + '</td><td class="num"><strong>oko ' + sati(Math.max(30, sunka * s.minKg)) + '</strong></td></tr>';
        h += '<tr><td>Hlađenje u vodi</td><td class="num">barem 1 h</td></tr>';
        el('rows').innerHTML = h;
        var u = '';
        if (osobe) {
            u += '<tr><td>Jaja (2 po odraslom, 1 po djetetu)</td><td class="num">' + (odr * 2 + dj) + '</td></tr>';
            u += '<tr><td>Svježi hren (korijen)</td><td class="num">' + Math.max(50, Math.round(osobe * 25 / 10) * 10) + ' g</td></tr>';
            u += '<tr><td>Mladi luk</td><td class="num">' + cijelo(osobe / 5) + ' ' + (cijelo(osobe / 5) === 1 ? 'vezica' : cijelo(osobe / 5) < 5 ? 'vezice' : 'vezica') + '</td></tr>';
            u += '<tr><td>Rotkvice</td><td class="num">' + cijelo(osobe / 6) + ' ' + (cijelo(osobe / 6) === 1 ? 'vezica' : cijelo(osobe / 6) < 5 ? 'vezice' : 'vezica') + '</td></tr>';
            u += '<tr><td>Pinca (oko 50 dag)</td><td class="num">' + cijelo(osobe / 6) + '</td></tr>';
        }
        el('uz').innerHTML = u;
        el('hint').textContent = osobe ? 'Računam za ' + nf.format(osobe) + ' osoba' + (dj ? ' (dijete = pola odrasle osobe)' : '') + '.' : '';
        el('savjet').textContent = 'Vrijeme se broji od trenutka kad voda proključa, na tihoj vatri. Prvu provjeru napravi 15 minuta ranije: šunka je gotova kad je iznutra oko 70 °C' + (el('vrsta').value === 'kost' ? ' ili se kost lako pomiče.' : '.');
    }
    ['vrsta', 'sol'].forEach(function (id) { el(id).addEventListener('change', calc); });
    ['odrasli', 'djeca', 'imam'].forEach(function (id) { el(id).addEventListener('input', calc); });
    calc();
})();
</script>
@endpush
