<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 26.12.2026.: šaran na rašljama i perkelt od soma, slavonsko-baranjska riblja jela (uredništvo, vlastiti tekst).
 * Slike s Commonsa (izvori u config/slike.php). Nutritivne vrijednosti po porciji (4 porcije).
 * Usput ispravljen tipfeler u naslovu "Kremasta tjetenina s lososom" (slug ostaje zbog postojećih poveznica). Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    public function up(): void
    {
        DB::table('posts')->where('slug', 'kremasta-tjetenina-s-lososom')->where('title', 'Kremasta tjetenina s lososom')
            ->update(['title' => 'Kremasta tjestenina s lososom']);

        $userId = DB::table('users')->where('email', self::EMAIL)->value('id');
        if (! $userId) {
            return;
        }

        foreach ($this->recepti() as $r) {
            if (DB::table('posts')->where('slug', $r['slug'])->exists()) {
                continue;
            }
            $kada = Carbon::parse($r['kada']);
            DB::table('posts')->insert([
                'user_id' => $userId,
                'title' => $r['title'],
                'slug' => $r['slug'],
                'excerpt' => $r['excerpt'],
                'servings' => 4,
                'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $r['sastojci']), JSON_UNESCAPED_UNICODE),
                'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $r['koraci'], array_keys($r['koraci']))),
                'image' => null,
                'kcal' => $r['nutri'][0],
                'bjelancevine' => $r['nutri'][1],
                'ugljikohidrati' => $r['nutri'][2],
                'masti' => $r['nutri'][3],
                'obrok' => true,
                'zdravo' => false,
                'nutri_po' => 'porcija',
                'published' => true,
                'published_at' => $kada,
                'created_at' => $kada,
                'updated_at' => $kada,
            ]);

            $izvor = database_path('data/recepti/'.$r['izvor']);
            if (is_file($izvor)) {
                Storage::disk('public')->put($r['slika'], file_get_contents($izvor));
                DB::table('posts')->where('slug', $r['slug'])->update(['image' => $r['slika']]);
            }
        }
    }

    public function down(): void
    {
        DB::table('posts')->whereIn('slug', array_column($this->recepti(), 'slug'))->delete();
    }

    /** @return list<array{title: string, slug: string, excerpt: string, kada: string, slika: string, izvor: string, nutri: array{int, int, int, int}, sastojci: list<array{string, string, string}>, koraci: list<string>}> */
    private function recepti(): array
    {
        return [
            [
                'title' => 'Šaran na rašljama',
                'slug' => 'saran-na-rasljama',
                'excerpt' => 'Šaran rasječen po leđima, zarezan i premazan paprikom, češnjakom i uljem, razapet na rašlje od vrbe ili lijeske i pečen uz vatru od tvrdog drva. Slavonsko i baranjsko jelo s Dunava i Drave, za druženje vani.',
                'kada' => '2026-12-26 10:00:00',
                'slika' => 'posts/recept-saran-na-rasljama.jpg',
                'izvor' => 'saran-na-rasljama.jpg',
                'nutri' => [525, 58, 3, 31],
                'sastojci' => [
                    ['2,5', 'kg', 'šarana (jedan veći ili dva manja)'],
                    ['2', 'žlice', 'krupne soli'],
                    ['3', 'žlice', 'slatke mljevene paprike'],
                    ['1', 'žličica', 'ljute mljevene paprike'],
                    ['4', 'režnja', 'češnjaka'],
                    ['100', 'ml', 'ulja'],
                    ['1', 'kom', 'limun'],
                    ['1', 'kom', 'svježa grana vrbe ili lijeske s račvom, oko 1,5 m'],
                    ['4', 'kom', 'tanke šibe ili drvena štapića za razapinjanje'],
                    ['10', 'kg', 'tvrdog drva (hrast, bukva ili grab)'],
                ],
                'koraci' => [
                    'Šarana očisti od ljuske, izvadi utrobu i škrge, i dobro ga operi hladnom vodom. Najbolji je šaran od 2 do 3 kg: manji se presuši, a veći se teško ispeče do kosti.',
                    'Ribu rasijeci duž leđa, uz hrptenu kost, od glave do repa, ali trbuh ne prereži. Rasklopi je kao knjigu, tako da koža bude s vanjske strane. Glavu po želji prepolovi da se riba ravno raširi.',
                    'S unutarnje strane meso zareži nožem u mrežicu, svakih 1 do 1,5 cm, sve do kože, ali kožu ne prereži. Zarezi pomažu da se meso brže ispeče, a sitne kosti prepeku i ne smetaju.',
                    'Marinada: u ulje umiješaj slatku i ljutu papriku i sitno zgnječen češnjak. Ribu posoli s obje strane, utrljaj sol u zareze i premaži meso marinadom. Ostavi je sat vremena na hladnom, ili preko noći u hladnjaku. Ostatak marinade sačuvaj za premazivanje.',
                    'Rašlje: svježoj grani vrbe ili lijeske, debljine palca, oguli koru s gornjeg dijela, na kojem će stajati riba. Rasklopljenog šarana umetni u račvu, a poprečno kroz meso provuci tri do četiri tanke šibe, da riba ostane raširena i ne sklizne. Vrh račve stegni žicom.',
                    'Vatra: naloži tvrdo drvo i pusti da gori dok se ne napravi jaka vatra s dosta žara. Rašlje zabij u zemlju malo nakoso, 40 do 50 cm od vatre, s mesom okrenutim prema vatri. Šaran se peče toplinom vatre sa strane, a ne iznad plamena. Ako puše vjetar, rašlje stavi tako da vjetar nosi toplinu prema ribi.',
                    'Pečenje: prvih 40 do 50 minuta šaran neka bude mesom prema vatri. Svakih 10 do 15 minuta premaži ga marinadom, a vatru drži jednakom, dodaj drva sa strane. Ako se rubovi prebrzo rumene, odmakni rašlje dalje od vatre.',
                    'Zadnjih 10 do 15 minuta okreni rašlje kožom prema vatri, da koža postane hrskava. Ukupno se šaran od 2 do 3 kg peče oko sat do sat i pol, ovisno o vatri i vjetru.',
                    'Kada je gotov: meso je bijelo i neprozirno do kože, zarezi se rašire, a meso se vilicom lako odvaja od kosti. Uz kralježnicu ne smije biti staklasto.',
                    'Posluživanje: šarana pažljivo skini s rašlji na dasku, poprskaj ga limunom i nareži na komade. Poslužuj uz kruh, crveni luk, salatu od rajčice i paprike, krumpir salatu i ljute papričice.',
                    'Savjet: ako nemaš rašlje, rasklopljenog šarana stavi u dvostruku rešetku za ribu i postavi je uspravno uz vatru, na istoj udaljenosti. Na isti način možeš peći i soma ili amura.',
                ],
            ],
            [
                'title' => 'Perkelt od soma',
                'slug' => 'perkelt-od-soma',
                'excerpt' => 'Gusti perkelt od soma na puno luka i slatke paprike, s malo ljute, kuhan bez miješanja da komadi ribe ostanu cijeli. Slavonsko jelo iz kotlića ili lonca, uz domaće rezance.',
                'kada' => '2026-12-26 10:05:00',
                'slika' => 'posts/recept-perkelt-od-soma.jpg',
                'izvor' => 'perkelt-od-soma.jpg',
                'nutri' => [1190, 82, 98, 53],
                'sastojci' => [
                    ['1,5', 'kg', 'soma (odresci)'],
                    ['1', 'kg', 'crvenog luka'],
                    ['3', 'žlice', 'svinjske masti ili 80 ml ulja'],
                    ['2', 'kom', 'babure (crvena i žuta)'],
                    ['3', 'režnja', 'češnjaka'],
                    ['2', 'žlice', 'slatke mljevene paprike'],
                    ['1', 'žličica', 'ljute mljevene paprike ili 1 ljuta papričica'],
                    ['2', 'žlice', 'koncentrata rajčice'],
                    ['200', 'ml', 'suhog bijelog vina'],
                    ['200', 'ml', 'vode'],
                    ['1', 'žličica', 'soli i po ukusu'],
                    ['200', 'g', 'kiselog vrhnja (po želji)'],
                    ['400', 'g', 'domaćih širokih rezanaca'],
                ],
                'koraci' => [
                    'Soma očisti i odreži mu glavu i rep (od njih možeš skuhati temeljac). Koža soma je sluzava: ostruži je nožem ili istrljaj krupnom soli pa isperi, a možeš je i skinuti. Ribu nareži na odreske debljine 3 do 4 cm, posoli ih i ostavi pola sata na hladnom.',
                    'Luk sitno nasjeckaj. Na masti ga pirjaj na laganoj vatri 20 do 25 minuta, dok se ne raspadne i postane zlatan. Ako počne zagorijevati, podlij ga s malo vode. Puno luka daje perkeltu gustoću, zato ga nemoj štedjeti.',
                    'Dodaj babure narezane na trakice i zgnječen češnjak i pirjaj još 5 minuta, dok babura ne omekša.',
                    'Lonac makni s vatre i umiješaj slatku i ljutu papriku. Paprika ne smije zagorjeti, jer postane gorka, zato je odmah zalij s malo vode i dodaj koncentrat rajčice.',
                    'Vrati lonac na vatru i kuhaj 10 minuta, da se umak sjedini. Ako voliš glatki umak, sada ga izmiksaj štapnim mikserom.',
                    'U umak složi odreske soma u jedan sloj, pa podlij vinom i vodom, tek toliko da riba bude do pola potopljena. Od sada perkelt ne miješaj žlicom, nego povremeno protresi lonac, da se komadi ribe ne raspadnu.',
                    'Kuhaj poklopljeno na laganoj vatri 20 do 25 minuta, dok meso soma ne postane bijelo i ne počne se odvajati od kosti. Kušaj i dosoli. Umak mora ostati gust, a ako se previše zgusne, dolij malo vode.',
                    'Po želji kiselo vrhnje razmuti s par žlica vrućeg umaka, ulij ga u lonac i protresi. Kuhaj još 3 do 4 minute, da se vrhnje ugrije.',
                    'Za to vrijeme skuhaj rezance u slanoj vodi, prema uputi na pakiranju, i ocijedi ih. Perkelt poslužuj preko rezanaca ili uz njih, s kruhom i ljutim papričicama.',
                    'Savjet: u kotliću na otvorenoj vatri postupak je isti, samo vatru drži slabom dok se luk pirja. Som ima čvrsto meso i malo kostiju, pa je najbolji za perkelt, a isto možeš skuhati i od šarana ili smuđa, uz nešto kraće kuhanje ribe.',
                ],
            ],
        ];
    }
};
