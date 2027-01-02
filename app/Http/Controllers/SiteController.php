<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Javni (server-rendered) dio kulinar.app — recepti, kalkulatori, vodiči.
 * Flutter web aplikacija živi na /app, mobilne aplikacije koriste samo /api.
 */
class SiteController extends Controller
{
    /** Recept kraći od ovoga (upute + sastojci) ne indeksira se — premalo sadržaja za tražilice. */
    public const MIN_INDEX_CHARS = 600; // kraći korisnički recepti su noindex, bez oglasa i izvan sitemapa

    public const KALKULATORI = [
        'kobasice' => ['naziv' => 'Kalkulator začina za kobasice', 'ico' => '🌭', 'opis' => 'Kobasice za pečenje, češnjovke, suhe ili bijele: grami začina, meso i slanina, crijeva i trošak za tvoje kilograme.', 'kolinje' => true],
        'cevapi' => ['naziv' => 'Kalkulator za ćevape', 'ico' => '🥙', 'opis' => 'Koliko mesa, začina, sode i gazirane vode za ćevape, broj ćevapa po osobi, lepinje, luk, kajmak i ajvar za tvoje goste.'],
        'kalorije-za-mrsavljenje' => ['naziv' => 'Kalkulator kalorija za mršavljenje', 'ico' => '⚖️', 'opis' => 'Koliko kalorija dnevno trošiš i koliko jesti da smršaviš: upiši spol, dob, visinu, težinu i kretanje, pa dobiješ kalorije, bjelančevine i datum do cilja.'],
        'sarma' => ['naziv' => 'Kalkulator sarme', 'ico' => '🥬', 'opis' => 'Broj sarmi, mljeveno meso, riža i glavice kiselog kupusa za tvoj broj gostiju, uz veličinu lonca.'],
        'pecenje' => ['naziv' => 'Kalkulator pečenja', 'ico' => '🍖', 'opis' => 'Koliko kg odojka, janjetine, purice ili svinjetine kupiti za goste i koliko dugo peći.'],
        'razanj' => ['naziv' => 'Janje i odojak na ražnju', 'ico' => '🔥', 'opis' => 'Koliko kg janjeta, odojka ili praseta za tvoje goste, koliko komada naručiti, koliko dugo peći na ražnju, sol i drva.'],
        'sunka' => ['naziv' => 'Kalkulator šunke za Uskrs', 'ico' => '🍖', 'opis' => 'Koliko šunke po osobi, koliko je namakati i kuhati, te jaja, hren, mladi luk i pinca za uskrsni stol.'],
        'jaja' => ['naziv' => 'Kuhanje i bojanje jaja', 'ico' => '🥚', 'opis' => 'Koliko minuta kuhati jaja za pisanice prema veličini i koliko ljuski luka, cikle, kurkume ili kupusa za prirodne boje.'],
        'tjestenina' => ['naziv' => 'Koliko tjestenine po osobi', 'ico' => '🍝', 'opis' => 'Tjestenina, pakiranja, voda, sol i umak za tvoj broj osoba, i za svježu tjesteninu, tortelline i njoke.'],
        'krumpir' => ['naziv' => 'Koliko krumpira po osobi', 'ico' => '🥔', 'opis' => 'Kilogrami i broj krumpira za pire, pečeni, kuhani krumpir, krumpir salatu ili pomfrit, uz mlijeko, maslac i začine.'],
        'peka' => ['naziv' => 'Kalkulator za peku', 'ico' => '🔥', 'opis' => 'Teletina, janjetina, piletina ili hobotnica s krumpirom ispod peke: količine, veličina peke, vrijeme i drva.'],
        'proslava' => ['naziv' => 'Hrana i piće za proslavu', 'ico' => '🎉', 'opis' => 'Meso, kruh, kolači, pivo, vino, voda i led za rođendan, krštenje, Božić ili roštilj.'],
        'svinja' => ['naziv' => 'Koliko mesa daje svinja', 'ico' => '🐖', 'opis' => 'Upiši težinu žive svinje i vidi koliko kg buta, lopatica, slanine, masti i mesa za kobasice možeš očekivati.', 'kolinje' => true],
        'soljenje' => ['naziv' => 'Soljenje šunke, pancete i slanine', 'ico' => '🥓', 'opis' => 'Koliko soli, nitritne soli i začina za suho soljenje ili salamuru i koliko dana meso stoji u soli.', 'kolinje' => true],
        'mast-cvarci' => ['naziv' => 'Kalkulator masti i čvaraka', 'ico' => '🔥', 'opis' => 'Koliko masti i čvaraka daje slanina, koliko staklenki pripremiti i koliko soli ide u čvarke.', 'kolinje' => true],
        'kulen' => ['naziv' => 'Kalkulator za kulen', 'ico' => '🌶️', 'opis' => 'Sol, ljuta i slatka paprika i češnjak za kulen i kulenovu seku, preračunato na tvoju količinu mesa.', 'kolinje' => true],
        'susenje' => ['naziv' => 'Kalkulator sušenja mesa', 'ico' => '⚖️', 'opis' => 'Koliko kobasica, kulen, šunka ili panceta trebaju izgubiti na težini da bi bili gotovi.', 'kolinje' => true],
        'crijeva' => ['naziv' => 'Koliko crijeva treba', 'ico' => '📏', 'opis' => 'Metri crijeva za kobasice, krvavice, češnjovke i kulen prema kilogramima nadjeva.', 'kolinje' => true],
        'tripice' => ['naziv' => 'Kalkulator tripica', 'ico' => '🍲', 'opis' => 'Klasični recept za tripice preračunat za bilo koju količinu — od jedne porcije do kotlića.'],
        'kiseli-kupus' => ['naziv' => 'Kalkulator kiselog kupusa', 'ico' => '🥗', 'opis' => 'Koliko soli za ribanac ili glavice u salamuri, koliko vode i kolika posuda treba.'],
        'tursija' => ['naziv' => 'Kalkulator salamure za turšiju', 'ico' => '🥒', 'opis' => 'Koliko octa, vode, soli i šećera treba za tvoju količinu turšije.'],
    ];

    public static function vodici(): array
    {
        return [
            [
                'slug' => 'zasto-kobasica-puca-suha-mrvicasta',
                'title' => 'Zašto je kobasica suha, mrvičasta ili puca: najčešće greške',
                'excerpt' => 'Premalo masnoće, toplo meso, prekratko miješanje, prečvrsto punjenje i prejaka vatra: kako prepoznati grešku i što napraviti drugačije, uz kontrolni popis prije punjenja.',
                'date' => '2026-12-04',
                'read' => '5 min',
                'kolinje' => true,
            ],
            [
                'slug' => 'kako-peci-kobasice-pecnica-rostilj-tava-air-fryer',
                'title' => 'Kako peći kobasice: pećnica, roštilj, tava i air fryer',
                'excerpt' => 'Temperature i vremena pečenja svježih i dimljenih kobasica u pećnici, na roštilju, u tavi i u air fryeru, treba li ih prije kuhati i koliko kobasica po osobi.',
                'date' => '2026-12-04',
                'read' => '5 min',
            ],
            [
                'slug' => 'smije-li-se-podgrijavati-spinat-i-gljive',
                'title' => 'Smije li se podgrijavati špinat i gljive?',
                'excerpt' => 'Odakle pravilo da se špinat i gljive ne podgrijavaju, što su nitrati i nitriti, zašto bebe ne smiju jesti podgrijani špinat i kako sigurno ohladiti, čuvati i podgrijati ostatke.',
                'date' => '2026-12-04',
                'read' => '5 min',
            ],
            [
                'slug' => 'advent-badnjak-bozic-stara-godina-jelovnik',
                'title' => 'Advent, Badnjak, Božić i Stara godina: jelovnik i plan kuhanja',
                'excerpt' => 'Što se tradicionalno jede na Badnjak, za Božić i na Staru godinu, koja jela možeš pripremiti danima unaprijed i kako rasporediti kuhanje da blagdane ne provedeš u kuhinji.',
                'date' => '2026-11-25',
                'read' => '7 min',
            ],
            [
                'slug' => 'kolinje-krvavice-svargla-pecenice',
                'title' => 'Krvavice, švargla i pečenice: kolinje korak po korak',
                'excerpt' => 'Što se radi od kojeg dijela svinje, redoslijed poslova na dan kolinja, nadjev za krvavice, kuhanje švargle i kako sve ohladiti i spremiti.',
                'date' => '2026-11-16',
                'read' => '8 min',
                'kolinje' => true,
            ],
            [
                'slug' => 'dimljenje-mesa-drvo-trajanje',
                'title' => 'Dimljenje mesa: koje drvo, koliko dana i hladni ili topli dim',
                'excerpt' => 'Kada meso ide u pušnicu, koje drvo koristiti, a koje nikako, koliko dugo dimiti kobasice, slaninu i šunku i kako izbjeći gorak ili čađav okus.',
                'date' => '2026-11-16',
                'read' => '6 min',
                'kolinje' => true,
            ],
            [
                'slug' => 'susenje-i-cuvanje-suhog-mesa',
                'title' => 'Sušenje i čuvanje suhog mesa: temperatura, vlaga i plijesan',
                'excerpt' => 'Idealni uvjeti za sušenje kobasica, kulena i šunke, kako prepoznati „zatvorenu koru”, koja je plijesan dobra, a koja nije i kako čuvati gotovo suho meso.',
                'date' => '2026-11-16',
                'read' => '7 min',
                'kolinje' => true,
            ],
            [
                'slug' => 'svinjska-crijeva-ciscenje-priprema',
                'title' => 'Svinjska crijeva: čišćenje, priprema i koja za što',
                'excerpt' => 'Tanka, debela i slijepo crijevo, kupljena ili domaća, kako ih očistiti, namočiti i čuvati te koji promjer ide za kobasice, krvavice i kulen.',
                'date' => '2026-11-16',
                'read' => '5 min',
                'kolinje' => true,
            ],
            [
                'slug' => 'domaca-mast-i-cvarci',
                'title' => 'Domaća mast i čvarci: topljenje u kotlu korak po korak',
                'excerpt' => 'Koja slanina za mast, a koja za čvarke, koliko vode na početku, kako znati da su čvarci gotovi, prešanje, soljenje i spremanje masti.',
                'date' => '2026-11-16',
                'read' => '6 min',
                'kolinje' => true,
            ],
            [
                'slug' => 'temperatura-pecenja-mesa',
                'title' => 'Temperatura pečenja mesa: kada je piletina, svinjetina i junetina gotova',
                'excerpt' => 'Sigurne unutarnje temperature za perad, mljeveno meso, svinjetinu, junetinu i ribu, stupnjevi pečenosti bifteka, kako mjeriti termometrom i zašto meso treba odmoriti.',
                'date' => '2026-10-26',
                'read' => '5 min',
            ],
            [
                'slug' => 'koliko-hrana-traje-hladnjak-zamrzivac',
                'title' => 'Koliko hrana traje u hladnjaku i zamrzivaču',
                'excerpt' => 'Rokovi za sirovo meso, ribu, kuhana jela i ostatke u hladnjaku i zamrzivaču, pravilo dva sata, sigurno odmrzavanje i kako čuvati kuhana jela.',
                'date' => '2026-10-26',
                'read' => '5 min',
            ],
            [
                'slug' => 'zimnica-sterilizacija-pasterizacija-staklenki',
                'title' => 'Zimnica: sterilizacija i pasterizacija staklenki korak po korak',
                'excerpt' => 'Kako pripremiti staklenke, koliko ih puniti, kako pasterizirati u vodenoj kupelji, kako provjeriti je li staklenka zatvorena i zašto nekiselo povrće ne ide u lonac.',
                'date' => '2026-10-26',
                'read' => '6 min',
            ],
            [
                'slug' => 'pekmez-i-dzem-omjer-secera',
                'title' => 'Pekmez i džem: koliko šećera na kilogram voća',
                'excerpt' => 'Razlika između pekmeza, džema i marmelade, klasični omjer šećera, želirni šećer 1:1, 2:1 i 3:1, pekmez od šljiva bez šećera i proba na hladnom tanjuru.',
                'date' => '2026-10-26',
                'read' => '5 min',
            ],
            [
                'slug' => 'kiseli-kupus-ribanac-omjer-soli',
                'title' => 'Kiseli kupus (ribanac): koliko soli i kako ga ukiseliti',
                'excerpt' => 'Omjer od 2–2,5 % soli s tablicom za 1 do 25 kg, posuda i uteg, temperatura fermentacije, kada je kupus gotov i po čemu se vidi da nešto nije u redu.',
                'date' => '2026-10-26',
                'read' => '5 min',
            ],
            [
                'slug' => 'domaci-kruh-omjeri-brasna-vode-kvasca',
                'title' => 'Domaći kruh: omjer brašna, vode, kvasca i soli',
                'excerpt' => 'Pekarski postoci, koliko vode za koji kruh, svježi ili suhi kvasac, mijesenje, dizanje i pečenje s parom, najčešće pogreške i kruh s kiselim tijestom.',
                'date' => '2026-10-26',
                'read' => '6 min',
            ],
            [
                'slug' => 'domace-kobasice-za-pecenje',
                'title' => 'Domaće kobasice za pečenje: meso, začini i punjenje korak po korak',
                'excerpt' => 'Koje meso odabrati, koliko masnoće, koliko soli i začina po kilogramu, kako puniti crijeva i koliko svježe kobasice traju.',
                'date' => '2026-10-13',
                'read' => '7 min',
                'kolinje' => true,
            ],
            [
                'slug' => 'tursija-salamura-omjeri',
                'title' => 'Turšija: omjer octa i vode, salamura i pasterizacija tegli',
                'excerpt' => 'Klasična salamura 1:3, koliko soli i šećera, koje povrće ide u turšiju i kako zatvoriti tegle da turšija izdrži do proljeća.',
                'date' => '2026-10-13',
                'read' => '6 min',
            ],
            [
                'slug' => 'tripice-tradicionalni-recept',
                'title' => 'Tripice na tradicionalni način: čišćenje, kuhanje i umak',
                'excerpt' => 'Kako očistiti i skuhati tripice da budu mekane, bez neugodnog mirisa, i kako napraviti gusti umak s paprikom i rajčicom.',
                'date' => '2026-10-13',
                'read' => '6 min',
            ],
            [
                'slug' => 'kuhinjske-mjere-zlica-salica-preracunavanje',
                'title' => 'Kuhinjske mjere: žlica, žličica, šalica — i kako preračunati recept',
                'excerpt' => 'Koliko je grama u žlici soli ili brašna, što znači dkg i kako recept za 4 osobe pretvoriti u recept za 10, bez pogađanja.',
                'date' => '2026-10-13',
                'read' => '5 min',
            ],
        ];
    }

    public function home(): View
    {
        return view('site.home', [
            'recepti' => $this->withRatings(Post::with('user')->vidljivo()->latest('published_at')->take(6)->get()),
            'vodici' => self::vodici(),
            'kalkulatori' => self::KALKULATORI,
            'brojRecepata' => Post::where('published', true)->count(),
        ]);
    }

    /** Popisi recepata po oznaci (/recepti/ispod-500-kcal, /recepti/fitness, /recepti/zdravi-obroci, /recepti/low-carb). */
    public const POPISI = [
        'ispod-500-kcal' => ['naslov' => 'Recepti ispod 500 kcal', 'opis' => 'Obroci s najviše 500 kcal po porciji, za mršavljenje i laganu večeru. Kalorije, bjelančevine, ugljikohidrati i masti izračunati su za svaku porciju.'],
        'fitness' => ['naslov' => 'Fitness recepti', 'opis' => 'Obroci s puno bjelančevina (barem 25 g) i najviše 600 kcal po porciji, za trening, rast mišića i sitost bez puno kalorija.'],
        'zdravi-obroci' => ['naslov' => 'Zdravi recepti i obroci', 'opis' => 'Lakši domaći recepti s više povrća, ribe i nemasnog mesa, s manje prženja i masnoće. Uz svaki recept su kalorije i makronutrijenti po porciji.'],
        'low-carb' => ['naslov' => 'Low carb recepti', 'opis' => 'Obroci s najviše 20 g ugljikohidrata po porciji, za prehranu s malo ugljikohidrata (low carb, keto). Kalorije, bjelančevine, ugljikohidrati i masti izračunati su za svaku porciju.'],
    ];

    public function popis(Request $request, string $oznaka): View
    {
        $posts = Post::with('user')->vidljivo()->sOznakom($oznaka)
            ->orderByRaw('kcal IS NULL')->orderBy('kcal')->latest('published_at')
            ->paginate(24);
        $this->withRatings($posts->getCollection());

        return view('site.recepti', ['posts' => $posts, 'q' => '', 'oznaka' => $oznaka, 'popis' => self::POPISI[$oznaka]]);
    }

    public function recepti(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $posts = Post::with('user')->vidljivo()
            ->when($q !== '', fn ($w) => $w->where('title', 'like', '%'.$q.'%'))
            ->latest('published_at')
            ->paginate(24)
            ->withQueryString();

        $this->withRatings($posts->getCollection());

        return view('site.recepti', ['posts' => $posts, 'q' => $q]);
    }

    /** Stranica autora: slika, ime, brojke i svi njegovi objavljeni recepti. Bez objavljenih recepata nema stranice. */
    public function kuhar(string $kljuc): View|\Illuminate\Http\RedirectResponse
    {
        $user = \App\Models\User::findOrFail((int) $kljuc);
        $upit = Post::with('user')->where('published', true)->where('user_id', $user->id);
        abort_unless((clone $upit)->exists(), 404);
        if ('/kuhari/'.$kljuc !== $user->profilUrl()) {
            return redirect($user->profilUrl(), 301);
        }

        $posts = (clone $upit)->latest('published_at')->paginate(24);
        $this->withRatings($posts->getCollection());
        $slugovi = (clone $upit)->pluck('slug');
        $ocjena = null;
        try {
            $ocjena = DB::table('ratings')->whereIn('post_id', (clone $upit)->pluck('id'))->selectRaw('AVG(rating) AS p, COUNT(*) AS n')->first();
        } catch (\Throwable) {
        }

        return view('site.kuhar', [
            'kuhar' => $user,
            'posts' => $posts,
            'brojRecepata' => $slugovi->count(),
            'pregleda' => $slugovi->sum(fn ($s) => \App\Support\Pregledi::broj('recept', $s)),
            'ocjena' => $ocjena && $ocjena->n ? ['prosjek' => round((float) $ocjena->p, 1), 'broj' => (int) $ocjena->n] : null,
            'prvi' => (clone $upit)->min('published_at'),
        ]);
    }

    public function recept(string $slug): View
    {
        $post = Post::with('user')->where('published', true)->where('slug', $slug)->firstOrFail();
        $this->withRatings(collect([$post]));

        $koraci = collect(preg_split('/\r?\n+/', (string) $post->content))
            ->map(fn ($l) => trim(preg_replace('/^\s*\d+[\.\)]\s*/', '', $l)))
            ->filter()
            ->values();

        $sastojci = collect($post->ingredients ?? [])
            ->filter(fn ($s) => trim($s['name'] ?? '') !== '')
            ->map(fn ($s) => trim(implode(' ', array_filter([trim($s['quantity'] ?? ''), trim($s['unit'] ?? ''), trim($s['name'])]))))
            ->values();

        // isti sastojci rastavljeni na količinu i ostatak, za preračun po broju osoba na stranici recepta
        $sastojciKol = collect($post->ingredients ?? [])
            ->filter(fn ($s) => trim($s['name'] ?? '') !== '')
            ->map(fn ($s) => ['q' => trim($s['quantity'] ?? ''), 'j' => trim($s['unit'] ?? ''), 'ime' => trim($s['name'])])
            ->values();

        $duljina = self::duljina($post);

        $slicni = $this->withRatings(Post::with('user')->vidljivo()->where('id', '!=', $post->id)
            ->latest('published_at')->take(3)->get());

        return view('site.recept', [
            'post' => $post,
            'koraci' => $koraci,
            'sastojci' => $sastojci,
            'sastojciKol' => $sastojciKol,
            'indeksiraj' => $duljina >= self::MIN_INDEX_CHARS,
            'slicni' => $slicni,
            'pregleda' => \App\Support\Pregledi::zabiljezi(request(), 'recept', $post->slug),
            'mojaOcjena' => auth()->check() ? DB::table('ratings')->where('user_id', auth()->id())->where('post_id', $post->id)->value('rating') : null,
            'popisi' => auth()->check() ? \App\Models\Popis::zaKorisnika(auth()->user()) : collect(),
            'spremljen' => auth()->check() && DB::table('bookmarks')->where('user_id', auth()->id())->where('post_id', $post->id)->exists(),
            'blokiran' => auth()->check() && $post->user_id && DB::table('blokade')->where('user_id', auth()->id())->where('blokiran_id', $post->user_id)->exists(),
        ]);
    }

    public function kalkulatori(): View
    {
        return view('site.kalkulatori', ['kalkulatori' => self::KALKULATORI]);
    }

    /** Kratki nazivi kalkulatora za podnožje. */
    private const KRATKO = ['kobasice' => 'Začini za kobasice', 'cevapi' => 'Ćevapi', 'kalorije-za-mrsavljenje' => 'Kalorije za mršavljenje', 'sarma' => 'Sarma',
        'pecenje' => 'Pečenje za goste', 'tjestenina' => 'Tjestenina po osobi', 'krumpir' => 'Krumpir po osobi', 'peka' => 'Peka', 'proslava' => 'Hrana za proslavu',
        'svinja' => 'Koliko mesa daje svinja', 'soljenje' => 'Soljenje šunke i slanine', 'mast-cvarci' => 'Mast i čvarci', 'kulen' => 'Kulen', 'susenje' => 'Sušenje mesa',
        'crijeva' => 'Koliko crijeva treba', 'tripice' => 'Tripice', 'kiseli-kupus' => 'Kiseli kupus', 'tursija' => 'Salamura za turšiju',
        'razanj' => 'Janje i odojak na ražnju', 'sunka' => 'Šunka za Uskrs', 'jaja' => 'Kuhanje i bojanje jaja'];

    /** @return array<string, string> najposjećeniji kalkulatori (slug => kratki naziv), za podnožje */
    public static function najposjecenijiKalkulatori(int $koliko = 5): array
    {
        return collect(self::KALKULATORI)
            ->map(fn (array $k, string $slug) => \App\Support\Pregledi::broj('kalkulator', $slug))
            ->sortDesc()->take($koliko)
            ->map(fn (int $n, string $slug) => self::KRATKO[$slug] ?? self::KALKULATORI[$slug]['naziv'])
            ->all();
    }

    public function kalkulator(string $slug): View
    {
        abort_unless(isset(self::KALKULATORI[$slug]), 404);

        // ocjene kalkulatora (tablica možda još ne postoji prije migracije)
        $ocjene = ['prosjek' => null, 'broj' => 0, 'moja' => null];
        try {
            $r = DB::table('kalkulator_ocjene')->where('slug', $slug)->selectRaw('AVG(ocjena) AS p, COUNT(*) AS n')->first();
            $ocjene = [
                'prosjek' => $r && $r->n ? round((float) $r->p, 1) : null,
                'broj' => (int) ($r->n ?? 0),
                'moja' => auth()->check() ? DB::table('kalkulator_ocjene')->where('slug', $slug)->where('user_id', auth()->id())->value('ocjena') : null,
            ];
        } catch (\Throwable) {
        }

        $og = public_path('og/kalkulatori/'.$slug.'.png');

        return view('site.kalkulator-'.$slug, [
            'k' => self::KALKULATORI[$slug],
            'slug' => $slug,
            'ocjene' => $ocjene,
            'ogImage' => is_file($og) ? url('og/kalkulatori/'.$slug.'.png').'?v='.filemtime($og) : null,
            'ogImageSize' => [1200, 630],
            'pregleda' => \App\Support\Pregledi::zabiljezi(request(), 'kalkulator', $slug),
            'ostali' => array_diff_key(self::KALKULATORI, [$slug => true]),
        ]);
    }

    /** Tablica kalorija i UH na 100 g (config/nutritivne.php, iz USDA FoodData Central). */
    public function kalorije(): View
    {
        $tablica = require config_path('nutritivne.php');
        $sve = collect($tablica)->flatten(1)->keyBy('n');
        // [opis porcije, namirnica, grama]
        $primjeri = collect([
            ['Kriška bijelog kruha (40 g)', 'Bijeli kruh', 40],
            ['Tanjur kuhane riže (150 g)', 'Bijela riža, kuhana', 150],
            ['Tanjur kuhane tjestenine (200 g)', 'Tjestenina, kuhana', 200],
            ['Srednja banana (120 g)', 'Banana', 120],
            ['Srednja jabuka (150 g)', 'Jabuka', 150],
            ['Jaje (55 g)', 'Jaje, cijelo', 55],
            ['Pivo, 0,5 L', 'Pivo, svijetlo', 500],
            ['Čaša crnog vina, 1,5 dl', 'Vino, crno', 150],
            ['Čašica rakije, 0,3 dl', 'Rakija, votka, viski (40 %)', 30],
            ['Limenka kole, 0,33 L', 'Kola', 330],
            ['Žlica meda (20 g)', 'Med', 20],
            ['Četiri kockice mliječne čokolade (25 g)', 'Mliječna čokolada', 25],
        ])->filter(fn ($p) => $sve->has($p[1]))->map(fn ($p) => [
            $p[0],
            (int) round($sve[$p[1]]['kcal'] * $p[2] / 100),
            number_format(($sve[$p[1]]['uh'] ?? 0) * $p[2] / 100, 1, ',', ''),
        ])->values()->all();

        return view('site.kalorije', ['tablica' => $tablica, 'ukupno' => $sve->count(), 'primjeri' => $primjeri,
            'pregleda' => \App\Support\Pregledi::zabiljezi(request(), 'stranica', 'tablica-kalorija')]);
    }

    /** Recepti koji se vežu uz kolinje (slugovi uredničkih recepata). */
    public const RECEPTI_KOLINJE = ['krvavice-domace', 'svargla-tlacenka', 'cvarci-domaci', 'pogacice-sa-cvarcima', 'pecene-kobasice-s-kiselim-kupusom', 'sarma-od-kiselog-kupusa', 'grah-varivo-s-kobasicom'];

    /** Kolinje: sve na jednom mjestu — kalkulatori, vodiči i recepti. */
    public function kolinje(): View
    {
        $recepti = Post::with('user')->vidljivo()->whereIn('slug', self::RECEPTI_KOLINJE)->get()
            ->sortBy(fn (Post $p) => array_search($p->slug, self::RECEPTI_KOLINJE))->values();

        return view('site.kolinje', [
            'kalkulatori' => array_filter(self::KALKULATORI, fn ($k) => $k['kolinje'] ?? false),
            'vodici' => array_values(array_filter(self::vodici(), fn ($v) => $v['kolinje'] ?? false)),
            'recepti' => $this->withRatings($recepti),
        ]);
    }

    public function vodiciIndex(): View
    {
        return view('site.vodici', ['vodici' => self::vodici()]);
    }

    public function vodic(string $slug): View
    {
        $v = collect(self::vodici())->firstWhere('slug', $slug);
        abort_unless($v && view()->exists('site.vodici.'.$slug), 404);

        return view('site.vodic', [
            'v' => $v,
            'ostali' => collect(self::vodici())->where('slug', '!=', $slug)->values()->all(),
            'pregleda' => \App\Support\Pregledi::zabiljezi(request(), 'vodic', $slug),
        ]);
    }

    public function sitemap(): Response
    {
        $urls = [
            [url('/'), '1.0', null],
            [url('/recepti'), '0.9', null],
            [url('/kalkulatori'), '0.9', null],
            [url('/vodici'), '0.8', null],
            [url('/kolinje'), '0.9', '2026-11-16'],
            [url('/tablica-kalorija'), '0.9', '2026-12-01'],
            [url('/recepti/ispod-500-kcal'), '0.8', '2026-12-19'],
            [url('/recepti/fitness'), '0.8', '2026-12-19'],
            [url('/recepti/zdravi-obroci'), '0.8', '2026-12-19'],
            [url('/recepti/low-carb'), '0.8', '2027-01-02'],
        ];
        foreach (array_keys(self::KALKULATORI) as $k) {
            $urls[] = [url('/kalkulatori/'.$k), '0.9', null];
        }
        foreach (self::vodici() as $v) {
            $urls[] = [url('/vodici/'.$v['slug']), '0.8', $v['date']];
        }
        foreach (Post::where('published', true)->latest('published_at')->get(['slug', 'content', 'ingredients', 'updated_at']) as $p) {
            $duljina = self::duljina($p);
            if ($duljina >= self::MIN_INDEX_CHARS) {
                $urls[] = [url('/recepti/'.$p->slug), '0.7', $p->updated_at?->toDateString()];
            }
        }
        foreach (['o-nama', 'kontakt', 'oglasavanje', 'privatnost'] as $s) {
            $urls[] = [url('/'.$s), '0.3', null];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as [$loc, $prio, $mod]) {
            $xml .= '  <url><loc>'.e($loc).'</loc>'.($mod ? '<lastmod>'.$mod.'</lastmod>' : '').'<priority>'.$prio.'</priority></url>'."\n";
        }

        return response($xml.'</urlset>'."\n", 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /** Prosječna ocjena i broj ocjena (tablica ratings možda još ne postoji na starijim instalacijama). */
    private function withRatings($posts)
    {
        $ids = collect($posts)->pluck('id');
        $data = collect();
        try {
            $data = DB::table('ratings')->whereIn('post_id', $ids)->groupBy('post_id')
                ->selectRaw('post_id, AVG(rating) as avg_rating, COUNT(*) as cnt')->get()->keyBy('post_id');
        } catch (\Throwable) {
        }
        foreach ($posts as $p) {
            $p->rating_average = isset($data[$p->id]) ? round($data[$p->id]->avg_rating, 1) : 0;
            $p->rating_count = isset($data[$p->id]) ? (int) $data[$p->id]->cnt : 0;
        }

        return $posts;
    }

    /** Broj znakova sadržaja recepta (upute + sastojci) — mjera je li recept dovoljno opširan za indeksiranje. */
    public static function duljina(Post $p): int
    {
        $sastojci = collect($p->ingredients ?? [])->map(fn ($s) => implode(' ', array_filter([$s['quantity'] ?? '', $s['unit'] ?? '', $s['name'] ?? ''])))->implode(' ');

        return mb_strlen((string) $p->content) + mb_strlen($sastojci);
    }

    /** „4 osobe", „6 osoba" — s $za: „za 1 osobu", „za 4 osobe", „za 6 osoba". */
    /** Kategorija recepta za schema.org (recipeCategory), iz naslova jer recepti nemaju kategoriju u bazi. */
    public static function receptKategorija(string $naslov): string
    {
        $t = mb_strtolower($naslov);
        $ima = fn (array $rijeci) => collect($rijeci)->contains(fn ($r) => str_contains($t, $r));
        return match (true) {
            $ima(['fitness', 'rižin papir', 'rižinog papira']) => 'Fitness',
            $ima(['vino', 'napitak', 'sok', 'čaj', 'liker']) => 'Napitak',
            $ima(['kolač', 'fritule', 'palačink', 'buhtle', 'orahnjač', 'medenjac', 'kiflice', 'torta', 'kolači']) => 'Desert',
            $ima(['kiseli kupus', 'zimnica', 'ajvar', 'turšij']) => 'Zimnica',
            $ima(['krvavice', 'švargla', 'čvarci', 'domaće kobasice', 'domaće češnjovke', 'kulen']) => 'Kolinje',
            $ima(['kruh', 'pecivo', 'pogačice', 'burek']) => 'Kruh i pecivo',
            $ima(['salata', 'namaz']) => 'Predjelo',
            $ima(['juha', 'čorba']) => 'Juha',
            default => 'Glavno jelo',
        };
    }

    /** Ključne riječi recepta (schema.org keywords). */
    public static function receptKljucneRijeci(string $naslov, bool $nutritivne = false): string
    {
        $cisto = trim(preg_replace('/\s*[(—].*$/u', '', str_replace('"', '', $naslov)));
        $nutri = $nutritivne ? [mb_strtolower($cisto).' kalorije', 'kalorije', 'nutritivne vrijednosti', 'proteini', 'ugljikohidrati', 'masti'] : [];

        return implode(', ', array_unique([mb_strtolower($cisto), 'recept', ...$nutri, mb_strtolower(self::receptKategorija($naslov)), 'domaća kuhinja', 'hrvatska kuhinja']));
    }

    /** „470 kcal po osobi (47 g proteina, 39 g UH, 14 g masti)" ili „… na 100 g …"; null bez vrijednosti. */
    public static function nutriKratko(Post $p): ?string
    {
        if (! $p->kcal) {
            return null;
        }

        return $p->kcal.' kcal '.($p->poPorciji() && $p->servings ? 'po osobi' : 'na 100 g')
            .' ('.$p->bjelancevine.' g proteina, '.$p->ugljikohidrati.' g UH, '.$p->masti.' g masti)';
    }

    /** Meta opis recepta: nutritivne vrijednosti pa sažetak (da ih Google vidi u rezultatu). */
    public static function receptOpis(Post $p, int $n = 155): string
    {
        $nutri = self::nutriKratko($p);

        return $nutri ? Str::limit($nutri.'. '.self::sazetak($p, 300), $n) : self::sazetak($p, $n);
    }

    public static function osobe(int $n, bool $za = false): string
    {
        $zadnja = $n % 10;
        $oblik = ($n % 100 >= 11 && $n % 100 <= 14) ? 'osoba'
            : ($zadnja === 1 ? ($za ? 'osobu' : 'osoba') : ($zadnja >= 2 && $zadnja <= 4 ? 'osobe' : 'osoba'));

        return ($za ? 'za ' : '').$n.' '.$oblik;
    }

    /** Potpis ispod slike s Wikimedia Commonsa: „Foto: autor, licenca (Wikimedia Commons)” ili null ako slika nema upisan izvor. */
    public static function izvorSlike(?string $path): ?string
    {
        $i = $path ? (config('slike') ?? [])[ltrim($path, '/')] ?? null : null;
        if (! $i) {
            return null;
        }
        $licenca = $i['licenca_url'] ? '<a href="'.e($i['licenca_url']).'" target="_blank" rel="noopener nofollow">'.e($i['licenca']).'</a>' : e($i['licenca']);

        return 'Foto: '.e($i['autor']).', '.$licenca.', <a href="'.e($i['izvor']).'" target="_blank" rel="noopener nofollow">'.e($i['platforma'] ?? 'Wikimedia Commons').'</a>';
    }

    /** Slika s public diska (storage) s potpisom autora. */
    public static function slikaSIzvorom(string $path, string $alt): string
    {
        return '<figure class="slika-izvor"><img src="'.e(self::slika($path)).'" alt="'.e($alt).'" loading="lazy">'
            .(($izvor = self::izvorSlike($path)) ? '<figcaption>'.$izvor.'</figcaption>' : '').'</figure>';
    }

    public static function slika(?string $path): ?string
    {
        return $path ? url('/storage/'.ltrim($path, '/')) : null;
    }

    public static function sazetak(Post $p, int $n = 140): string
    {
        $t = trim((string) ($p->excerpt ?: preg_replace('/\s+/', ' ', preg_replace('/^\s*\d+[\.\)]\s*/m', '', (string) $p->content))));

        return Str::limit($t, $n);
    }
}
