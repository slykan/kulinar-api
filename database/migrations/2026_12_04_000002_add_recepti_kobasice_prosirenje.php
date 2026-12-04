<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Urednički recepti 04.12.2026. uz prošireni kalkulator kobasica: češnjovke, kobasice u umaku od rajčice,
 * kobasice s grahom iz pećnice, krumpir paprikaš s kobasicom, kobasice u tijestu (originalni tekstovi).
 * Slike u database/data/recepti/{slug}.jpg, izvori u config/slike.php. Idempotentno po slugu.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private function recepti(): array
    {
        return [
            [
                'slug' => 'cesnjovke-domace',
                'title' => 'Domaće češnjovke',
                'excerpt' => 'Dimljene kobasice s puno češnjaka, kakve se rade na kolinju: meso i slanina 3:1, nitritna sol, češnjak namočen u vodi i par dana hladnog dima. Količine su za 5 kg nadjeva, a za drugu količinu koristi kalkulator za kobasice.',
                'servings' => 20,
                'sat' => '08:00',
                'sastojci' => [
                    ['3750', 'g', 'svinjskog mesa (but, lopatica, vrat)'],
                    ['1250', 'g', 'leđne slanine ili potrbušine'],
                    ['100', 'g', 'nitritne soli (umjesto obične soli)'],
                    ['50', 'g', 'češnjaka (oko 12–14 češnjeva)'],
                    ['25', 'g', 'slatke mljevene paprike'],
                    ['5', 'g', 'ljute mljevene paprike'],
                    ['15', 'g', 'mljevenog crnog papra'],
                    ['15', 'g', 'šećera'],
                    ['150', 'ml', 'ledene vode'],
                    ['6', 'm', 'svinjskih crijeva promjera 36–40 mm'],
                ],
                'koraci' => [
                    'Večer prije češnjak oguli, zgnječi i prelij s 150 ml vode. Ostavi ga preko noći u hladnjaku. Voda tako upije okus češnjaka, a u kobasicama nema ljutih komadića.',
                    'Meso i slaninu nareži na kocke i stavi u zamrzivač na 30–60 minuta, dok se ne stvrdnu na rubovima. Crijeva namoči 1–2 sata u mlakoj vodi i isperi iznutra.',
                    'Meso sameljaj na rešetku od 8 mm, a slaninu na istu ili za nijansu sitniju. Sve drži hladnim.',
                    'Nitritnu sol, papriku, papar i šećer izmiješaj zasebno, pa ih ravnomjerno pospi po mesu. Procijedi češnjak i dodaj vodu s okusom češnjaka.',
                    'Mijesi rukama 4–5 minuta dok smjesa ne postane ljepljiva i ne počne ostajati na dlanu.',
                    'Mali komadić smjese ispeci u tavi i probaj. Ako treba, dodaj malo češnjaka ili papra. Sol ne povećavaj iznad 2,2 %.',
                    'Napuni crijeva, ne prečvrsto, i podvezuj ih na komade od oko 25 cm. Mjehuriće zraka probuši tankom iglom.',
                    'Objesi ih na hladno i prozračno mjesto, ispod 10 °C, na 12–24 sata da se površina osuši.',
                    'Dimi ih hladnim dimom, ispod 25 °C, 2–3 dana po nekoliko sati dnevno, dok ne dobiju tamnocrvenu boju. Koristi bukvu ili grab, nikako četinjače.',
                    'Prije jela češnjovke kuhaj 20 minuta u vodi koja samo lagano drhti ili ih ispeci. Čuvaj ih u hladnjaku do 2 tjedna ili ih vakumiraj i zamrzni.',
                ],
            ],
            [
                'slug' => 'kobasice-u-umaku-od-rajcice',
                'title' => 'Kobasice u umaku od rajčice',
                'excerpt' => 'Svježe kobasice zapečene u tavi pa pirjane u gustom umaku od rajčice s paprikom, lukom i malo crnog vina. Ručak za 40 minuta, uz pire, palentu ili tjesteninu.',
                'servings' => 4,
                'sat' => '09:00',
                'sastojci' => [
                    ['8', 'kom', 'svježih kobasica za pečenje (oko 800 g)'],
                    ['2', 'žlice', 'ulja'],
                    ['1', 'kom', 'glavica crvenog luka'],
                    ['2', 'češnja', 'češnjaka'],
                    ['1', 'kom', 'crvene paprike'],
                    ['700', 'g', 'pasirane rajčice'],
                    ['1', 'žlica', 'koncentrata rajčice'],
                    ['100', 'ml', 'crnog vina (po želji)'],
                    ['1', 'žličica', 'slatke mljevene paprike'],
                    ['½', 'žličice', 'šećera'],
                    ['1', 'žličica', 'suhog origana'],
                    ['1', 'list', 'lovora'],
                    ['', '', 'sol, papar i svježi peršin'],
                ],
                'koraci' => [
                    'Kobasice izvadi iz hladnjaka 20 minuta ranije. U širokoj tavi zagrij ulje i peci ih na srednjoj vatri 6–8 minuta, okrećući, dok ne dobiju boju sa svih strana. Ne bockaj ih. Izvadi ih na tanjur.',
                    'U istoj masnoći pirjaj sitno sjeckan luk 5 minuta, pa dodaj papriku narezanu na trakice i pirjaj još 3 minute.',
                    'Dodaj sjeckani češnjak i koncentrat rajčice i miješaj 1 minutu. Makni tavu s vatre, umiješaj slatku papriku pa podlij vinom i pusti da ispari.',
                    'Dodaj pasiranu rajčicu, šećer, origano i lovor. Posoli i popapri, pa kuhaj otklopljeno 10 minuta.',
                    'Vrati kobasice u umak, poklopi i pirjaj na laganoj vatri 15–20 minuta, dok kobasice ne budu gotove do sredine (71 °C) i umak se ne zgusne.',
                    'Izvadi lovor, pospi peršinom i poslužuj uz pire krumpir, palentu, tjesteninu ili kruh za umakanje.',
                ],
            ],
            [
                'slug' => 'kobasice-s-grahom-iz-pecnice',
                'title' => 'Kobasice s grahom iz pećnice',
                'excerpt' => 'Bijeli grah s dimljenom slaninom, mrkvom i rajčicom, zapečen u pećnici s kobasicama na vrhu dok ne dobije hrskavu koricu. Malo posla, puno vremena u pećnici i još bolji drugi dan.',
                'servings' => 6,
                'sat' => '10:00',
                'sastojci' => [
                    ['500', 'g', 'suhog bijelog graha (tetovac ili zrnasti)'],
                    ['6', 'kom', 'domaćih kobasica (oko 800 g)'],
                    ['150', 'g', 'dimljene slanine'],
                    ['2', 'kom', 'glavice crvenog luka'],
                    ['3', 'češnja', 'češnjaka'],
                    ['2', 'kom', 'mrkve'],
                    ['400', 'g', 'sjeckane rajčice iz konzerve'],
                    ['1', 'žlica', 'slatke mljevene paprike'],
                    ['2', 'lista', 'lovora'],
                    ['1', 'žličica', 'majčine dušice'],
                    ['500', 'ml', 'juhe ili vode od kuhanja graha'],
                    ['2', 'žlice', 'krušnih mrvica'],
                    ['', '', 'sol i papar'],
                ],
                'koraci' => [
                    'Grah namoči preko noći u hladnoj vodi. Ocijedi ga, prelij svježom vodom i kuhaj s jednim listom lovora 50–60 minuta, dok ne omekša, ali se ne raspada. Sol dodaj tek pred kraj. Sačuvaj 500 ml vode od kuhanja.',
                    'Pećnicu zagrij na 180 °C. U tavi na srednjoj vatri isprži slaninu narezanu na kockice, dok ne pusti mast.',
                    'Dodaj sjeckani luk i mrkvu narezanu na kolutiće i pirjaj 8 minuta. Dodaj češnjak, makni s vatre i umiješaj papriku.',
                    'Dodaj rajčicu, majčinu dušicu i drugi list lovora, posoli i popapri, pa kuhaj 5 minuta.',
                    'U vatrostalnu ili glinenu posudu izmiješaj grah, umak i vodu od kuhanja graha. Tekućina treba biti tik ispod površine graha.',
                    'Peci 30 minuta. U međuvremenu kobasice kratko zapeci u tavi da dobiju boju.',
                    'Utisni kobasice u grah do pola, pospi krušnim mrvicama i peci još 30–35 minuta, dok se na vrhu ne stvori zlatna korica, a kobasice ne budu gotove.',
                    'Pusti da odstoji 10 minuta prije posluživanja, da se grah slegne. Poslužuj uz kiseli kupus ili salatu i kruh.',
                ],
            ],
            [
                'slug' => 'krumpir-paprikas-s-kobasicom',
                'title' => 'Krumpir paprikaš s kobasicom',
                'excerpt' => 'Krumpir i dimljena kobasica kuhani u gustom umaku s lukom i paprikom, kakav se u Slavoniji kuha kad treba brzo nahraniti puno ljudi. Jedan lonac, sat vremena i malo novca.',
                'servings' => 4,
                'sat' => '11:00',
                'sastojci' => [
                    ['1200', 'g', 'krumpira'],
                    ['400', 'g', 'dimljene kobasice (češnjovke ili kranjske)'],
                    ['2', 'kom', 'glavice crvenog luka'],
                    ['2', 'žlice', 'svinjske masti ili ulja'],
                    ['1', 'kom', 'crvene paprike'],
                    ['1', 'žlica', 'slatke mljevene paprike'],
                    ['½', 'žličice', 'ljute mljevene paprike'],
                    ['1', 'žlica', 'koncentrata rajčice'],
                    ['½', 'žličice', 'kima'],
                    ['1', 'list', 'lovora'],
                    ['1', 'l', 'vode ili juhe'],
                    ['2', 'žlice', 'kiselog vrhnja (po želji)'],
                    ['', '', 'sol, papar i vlasac ili peršin'],
                ],
                'koraci' => [
                    'Luk sitno nasjeckaj i pirjaj na masti 8–10 minuta, dok ne postane mekan i zlatan. Što je luk bolje popirjan, umak je gušći i slađi.',
                    'Dodaj papriku narezanu na kockice i kobasicu narezanu na kolutove od 1 cm. Pirjaj 3–4 minute, dok kobasica ne pusti malo masti.',
                    'Makni lonac s vatre i umiješaj slatku i ljutu papriku i koncentrat rajčice. Paprika na jakoj vatri lako zagori i postane gorka.',
                    'Dodaj krumpir oguljen i narezan na kocke od 3 cm, kim i lovor. Nalij vodu ili juhu tako da krumpir bude tek prekriven, posoli i popapri.',
                    'Kuhaj poklopljeno na laganoj vatri 25–30 minuta, dok krumpir ne omekša. Povremeno promiješaj da se ne hvata za dno.',
                    'Ako je umak prerijedak, zgnječi nekoliko komada krumpira o rub lonca i promiješaj. Krumpirov škrob zgusne umak bez brašna.',
                    'Probaj sol, pa poslužuj pospano vlascem ili peršinom, po želji sa žlicom kiselog vrhnja i kruhom.',
                ],
            ],
            [
                'slug' => 'kobasice-u-tijestu',
                'title' => 'Kobasice u tijestu',
                'excerpt' => 'Mekano dizano tijesto omotano oko hrenovki ili tankih kobasica i posuto sirom. Pecivo za užinu, rođendane i školu, koje se dobro zamrzava i podgrijava.',
                'servings' => 8,
                'sat' => '12:00',
                'sastojci' => [
                    ['500', 'g', 'glatkog brašna'],
                    ['250', 'ml', 'mlakog mlijeka'],
                    ['7', 'g', 'suhog kvasca (1 vrećica)'],
                    ['1', 'žličica', 'šećera'],
                    ['1', 'žličica', 'soli'],
                    ['60', 'ml', 'ulja'],
                    ['1', 'kom', 'jaje'],
                    ['16', 'kom', 'hrenovki ili tankih kobasica (oko 800 g)'],
                    ['100', 'g', 'ribanog sira (gauda ili trapist)'],
                    ['1', 'kom', 'žumanjak i 1 žlica mlijeka za premaz'],
                    ['', '', 'sezam ili sušeni peršin, kečap po želji'],
                ],
                'koraci' => [
                    'U mlako mlijeko umiješaj kvasac i šećer i ostavi 10 minuta da se zapjeni.',
                    'U zdjeli pomiješaj brašno i sol, dodaj mlijeko s kvascem, ulje i jaje. Mijesi 8–10 minuta, dok tijesto ne postane glatko i elastično i ne odvaja se od zdjele.',
                    'Poklopi i ostavi na toplom 45–60 minuta, dok se tijesto ne udvostruči.',
                    'Tijesto podijeli na 16 jednakih kuglica od oko 55 g. Svaku razvaljaj u traku dugu oko 35 cm.',
                    'Traku spiralno omotaj oko hrenovke, tako da krajevi kobasice malo vire. Krajeve tijesta pritisni da se ne odmotaju i složi peciva na lim s papirom za pečenje.',
                    'Ostavi ih da se dižu još 20 minuta. U međuvremenu zagrij pećnicu na 190 °C.',
                    'Premaži ih žumanjkom razmućenim s mlijekom, pospi sirom i po želji sezamom ili peršinom.',
                    'Peci 18–22 minute, dok ne porumene. Ohlađena peciva možeš zamrznuti i podgrijati 10 minuta na 160 °C.',
                ],
            ],
        ];
    }

    public function up(): void
    {
        $userId = DB::table('users')->where('email', self::EMAIL)->value('id')
            ?? DB::table('users')->insertGetId([
                'name' => 'Kulinar.app',
                'email' => self::EMAIL,
                'password' => Hash::make(Str::random(40)),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        foreach ($this->recepti() as $r) {
            if (DB::table('posts')->where('slug', $r['slug'])->exists()) {
                continue;
            }

            $slika = null;
            $izvor = database_path('data/recepti/'.$r['slug'].'.jpg');
            if (is_file($izvor)) {
                $slika = 'posts/recept-'.$r['slug'].'.jpg';
                Storage::disk('public')->put($slika, file_get_contents($izvor));
            }

            $kada = Carbon::parse('2026-12-04 '.$r['sat'].':00');
            DB::table('posts')->insert([
                'user_id' => $userId,
                'title' => $r['title'],
                'slug' => $r['slug'],
                'excerpt' => $r['excerpt'],
                'servings' => $r['servings'],
                'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $r['sastojci']), JSON_UNESCAPED_UNICODE),
                'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $r['koraci'], array_keys($r['koraci']))),
                'image' => $slika,
                'published' => true,
                'published_at' => $kada,
                'created_at' => $kada,
                'updated_at' => $kada,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('posts')->whereIn('slug', array_column($this->recepti(), 'slug'))->delete();
    }
};
