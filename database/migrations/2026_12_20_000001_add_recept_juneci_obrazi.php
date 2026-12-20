<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 20.12.2026.: juneći obrazi u crnom vinu s pire krumpirom. Uredništvo, slika s Commonsa (izvor u config/slike.php).
 * Nutritivne vrijednosti po porciji (4 porcije, s pireom). Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private const SLUG = 'juneci-obrazi-u-crnom-vinu';

    public function up(): void
    {
        $userId = DB::table('users')->where('email', self::EMAIL)->value('id');
        if (! $userId || DB::table('posts')->where('slug', self::SLUG)->exists()) {
            return;
        }

        $sastojci = [
            ['1,2', 'kg', 'junećih obraza (4 do 6 komada)'],
            ['2', 'žlice', 'glatkog brašna'],
            ['3', 'žlice', 'ulja'],
            ['2', 'kom', 'glavice luka'],
            ['2', 'kom', 'mrkve'],
            ['1', 'kom', 'manji korijen celera (oko 100 g)'],
            ['3', 'češnja', 'češnjaka'],
            ['1', 'žlica', 'koncentrata rajčice'],
            ['500', 'ml', 'suhog crnog vina (plavac, merlot ili frankovka)'],
            ['500', 'ml', 'goveđeg temeljca ili vode'],
            ['2', 'lista', 'lovora'],
            ['2', 'grančice', 'timijana ili ružmarina'],
            ['1', 'žličica', 'soli (i po ukusu)'],
            ['1/2', 'žličice', 'svježe mljevenog papra'],
            ['1', 'kg', 'krumpira za pire'],
            ['150', 'ml', 'toplog mlijeka'],
            ['40', 'g', 'maslaca'],
        ];

        $koraci = [
            'Obraze očisti od vanjske srebrnaste opne i viška masnoće, ali ne pretjeruj: želatinozno tkivo u mesu je ono što ga nakon dugog kuhanja čini mekanim i sočnim. Meso dobro posuši kuhinjskim papirom, posoli, popapri i lagano uvaljaj u brašno, a višak otresi.',
            'U širem loncu s debelim dnom ili tavi koja ide u pećnicu dobro zagrij ulje. Obraze peci na jakoj vatri 3 do 4 minute sa svake strane, dok ne dobiju tamnu koricu. Ne stavljaj sve odjednom ako ih je previše, jer će se meso kuhati umjesto pržiti. Pečene obraze izvadi na tanjur.',
            'Luk nasjeckaj, a mrkvu i celer nareži na kockice. Stavi ih u isti lonac na masnoću od mesa i pirjaj 8 do 10 minuta na srednjoj vatri, dok luk ne omekša i ne porumeni. Dodaj nasjeckani češnjak i koncentrat rajčice i miješaj još minutu.',
            'Ulij crno vino i drvenom kuhačom ostruži sve zapečeno s dna lonca. Kuhaj 5 minuta da alkohol ishlapi i da se vino malo reducira.',
            'Vrati obraze u lonac, dodaj temeljac, lovor i timijan. Tekućina treba pokriti meso barem do tri četvrtine, a po potrebi dolij još malo temeljca ili vode. Zakuhaj, poklopi i kuhaj na najslabijoj vatri 3 do 3,5 sata. Možeš i u pećnici na 150 °C, poklopljeno, isto vrijeme. Svakih sat vremena okreni meso i provjeri ima li dovoljno tekućine.',
            'Obrazi su gotovi kad se raspadaju pod vilicom. Izvadi ih na toplo i lagano pokrij folijom. Izvadi lovor i grančice timijana, a umak štapnim mikserom izmiksaj u glatko ili ga ostavi s komadićima povrća. Ako je prerijedak, kuhaj ga otklopljeno 10 do 15 minuta dok se ne zgusne i postane sjajan. Probaj i po potrebi posoli.',
            'Dok se umak zgušnjava, krumpir oguli, nareži na komade i skuhaj u posoljenoj vodi oko 20 minuta, dok ne omekša. Ocijedi ga, dodaj maslac i toplo mlijeko pa izgnječi u glatki pire.',
            'Na tanjur stavi pire, na njega obraz i sve obilno prelij umakom. Uz obraze dobro idu i palenta ili njoki, a od salate zelena ili cikla. Jelo je još bolje sutradan: ohlađene obraze čuvaj u umaku u hladnjaku do 3 dana i podgrij ih polako, poklopljene.',
        ];

        $kada = Carbon::parse('2026-12-20 19:00:00');
        DB::table('posts')->insert([
            'user_id' => $userId,
            'title' => 'Juneći obrazi u crnom vinu s pire krumpirom',
            'slug' => self::SLUG,
            'excerpt' => 'Juneći obrazi polako kuhani u crnom vinu s povrćem dok se ne počnu raspadati pod vilicom, uz gusti sjajni umak i domaći pire krumpir. Jeftin komad mesa od kojeg nastaje jelo za svečani ručak, a sutradan je još ukusnije.',
            'servings' => 4,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'image' => null,
            'kcal' => 1050,
            'bjelancevine' => 67,
            'ugljikohidrati' => 66,
            'masti' => 49,
            'obrok' => true,
            'zdravo' => false,
            'nutri_po' => 'porcija',
            'published' => true,
            'published_at' => $kada,
            'created_at' => $kada,
            'updated_at' => $kada,
        ]);

        $izvor = database_path('data/recepti/juneci-obrazi.jpg');
        if (is_file($izvor)) {
            Storage::disk('public')->put('posts/recept-juneci-obrazi.jpg', file_get_contents($izvor));
            DB::table('posts')->where('slug', self::SLUG)->update(['image' => 'posts/recept-juneci-obrazi.jpg']);
        }
    }

    public function down(): void
    {
        DB::table('posts')->where('slug', self::SLUG)->delete();
    }
};
