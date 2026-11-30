@extends('site.layout', [
    'title' => 'Oglašavanje na Kulinaru',
    'description' => 'Banner na Kulinar.app: recepti, kolinje, zimnica i kalkulatori za domaću kuhinju. Jasno označen oglas, mjesečna statistika prikaza i klikova, cijena na upit.',
    'narrow' => true,
    'oglasMjesto' => false,
])

@section('content')
    <span class="eyebrow">Oglašavanje</span>
    <h1 class="title">Vaš oglas pred ljudima koji upravo kuhaju</h1>
    <p class="lead" style="margin-top:12px;">
        Kulinar.app čitaju ljudi koji traže domaće recepte, spremaju kolinje, kobasice, kulen i zimnicu ili računaju
        koliko začina i soli treba. To su kupci mesa, začina, opreme i domaćih proizvoda, i to baš kada ih trebaju.
    </p>

    <div class="prose" style="margin-top:28px;">
        <h2>Kome je oglas namijenjen</h2>
        <ul>
            <li><strong>mesnice i klaonice</strong>: svinje za kolinje, meso za kobasice i kulen, crijeva;</li>
            <li><strong>začini i dodaci</strong>: paprika, papar, češnjak, sol za salamurenje;</li>
            <li><strong>oprema</strong>: mašine za mljevenje i punjenje, pušnice, kotlovi, posuđe, staklenke;</li>
            <li><strong>OPG-ovi i domaći proizvodi</strong>: kulen, kobasice, med, ulje, vino, sir;</li>
            <li><strong>trgovine i restorani</strong> s domaćom kuhinjom.</li>
        </ul>

        <h2>Gdje se oglas prikazuje</h2>
        <table class="t">
            <thead><tr><th>Mjesto</th><th>Sadržaj</th></tr></thead>
            <tbody>
                <tr><td>Naslovna</td><td>prva stranica Kulinara</td></tr>
                <tr><td>Recepti</td><td>popis recepata i svaki pojedini recept</td></tr>
                <tr><td>Kolinje</td><td>vodič kroz kolinje s kalkulatorima</td></tr>
                <tr><td>Kalkulatori</td><td>kobasice, kulen, svinja, mast i čvarci, soljenje, sušenje, crijeva, turšija, tripice</td></tr>
                <tr><td>Vodiči</td><td>vodiči za domaću kuhinju i blagdanske jelovnike</td></tr>
            </tbody>
        </table>
        <p>
            Oglas se može prikazivati na svim mjestima ili samo na nekima, npr. samo uz kolinje i kalkulatore u sezoni
            kolinja. Na jednoj stranici prikazuje se najviše jedan banner, pa oglas nije zatrpan drugim oglasima.
        </p>

        <h2>Kako izgleda oglas</h2>
        <ul>
            <li><strong>Banner sa slikom</strong> na dnu sadržaja stranice, preko cijele širine (preporuka 1200 × 250 px).</li>
            <li><strong>Posebna slika za mobitel</strong> (preporuka 600 × 400 px), da oglas i na malom ekranu izgleda dobro.</li>
            <li><strong>Poveznica</strong> na vašu web stranicu, web trgovinu, Facebook ili Instagram profil.</li>
            <li>Oglas je jasno označen oznakom <strong>„Oglas“</strong>.</li>
        </ul>
        <p>
            Ako nemate gotov banner, možemo ga izraditi prema vašem logotipu i fotografijama.
        </p>

        <h2>Što dobivate</h2>
        <ul>
            <li><strong>Trajanje po dogovoru</strong>: mjesec, sezona (npr. kolinje od studenog do veljače) ili cijela godina.</li>
            <li><strong>Mjesečna statistika</strong>: koliko je puta oglas bio prikazan i koliko je puta kliknut, po mjestu na stranici.</li>
            <li><strong>Brojimo pošteno</strong>: prikaz se broji tek kad je oglas stvarno bio na ekranu, a pretraživače i robote ne brojimo.</li>
            <li><strong>Bez praćenja posjetitelja</strong>: naši oglasi ne koriste kolačiće za praćenje.</li>
        </ul>

        <h2>Sponzorirani recept ili vodič</h2>
        <p>
            Uz banner moguć je i sponzorirani recept ili vodič, npr. recept s vašim proizvodom ili vodič o opremi za
            kolinje. Sadržaj pišemo tako da bude koristan čitateljima, a jasno je označen kao sponzoriran.
        </p>

        <h2>Cijena i dogovor</h2>
        <p>
            Cijena ovisi o mjestima, trajanju i sezoni, a dogovaramo je pojedinačno. Pošaljite nam što nudite i koliko
            biste se dugo željeli oglašavati, pa vam šaljemo ponudu i aktualne brojke posjeta.
        </p>
    </div>

    <div class="cta">
        <div>
            <h3>Javite nam se</h3>
            <p>kontakt@kulinar.app</p>
        </div>
        <a class="btn" href="mailto:kontakt@kulinar.app?subject={{ rawurlencode('Oglašavanje na Kulinaru') }}">Pošalji upit</a>
    </div>
@endsection
