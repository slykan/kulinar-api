<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * 20.12.2026.: burek od tortilja s ostacima dinstanog kupusa s kobasicom (recept urednika, isproban 20.12.2026.).
 * Slika stiže od korisnika (dodaje se posebnom migracijom). Nutritivne vrijednosti po porciji (4 porcije). Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private const SLUG = 'burek-od-tortilja-s-kupusom-i-kobasicom';

    public function up(): void
    {
        $userId = DB::table('users')->where('email', self::EMAIL)->value('id');
        if (! $userId || DB::table('posts')->where('slug', self::SLUG)->exists()) {
            return;
        }

        $sastojci = [
            ['2', 'kom', 'velike tortilje (oko 25 cm)'],
            ['600', 'g', 'ostataka dinstanog kupusa s kobasicom'],
            ['5', 'kom', 'jaja'],
            ['300', 'g', 'grčkog jogurta ili svježeg kravljeg sira'],
            ['100', 'g', 'sira za pizzu (ribanog)'],
            ['1', 'žlica', 'maslinova ulja'],
            ['1/2', 'žličice', 'soli (po potrebi)'],
            ['1/2', 'žličice', 'mljevenog papra'],
            ['1/2', 'žličice', 'slatke ili ljute mljevene paprike (po želji)'],
        ];

        $koraci = [
            'Pećnicu zagrij na 190 °C, gornji i donji grijač. Okruglu posudu za pečenje ili kalup promjera oko 24 cm lagano namaži s malo maslinova ulja.',
            'Ostatke dinstanog kupusa s kobasicom ocijedi od viška soka, jer previše tekućine raskvasi donju tortilju. Kobasicu koja je ostala u većim komadima nasjeckaj na sitne kockice.',
            'U većoj zdjeli razmuti jaja pa umiješaj grčki jogurt ili svježi sir. Dodaj kupus s kobasicom, papar i papriku i sve dobro promiješaj. Probaj i posoli samo ako treba, jer su kupus i kobasica obično već dovoljno slani.',
            'Na dno posude stavi jednu tortilju tako da rubovi malo prijeđu preko stranica. Na nju izlij smjesu i poravnaj je žlicom.',
            'Smjesu pokrij drugom tortiljom i rubove donje tortilje preklopi preko nje. Gornju tortilju vilicom izbodi na nekoliko mjesta da para može izaći, pospi je sirom za pizzu i pokapaj maslinovim uljem.',
            'Peci 30 do 35 minuta, dok se smjesa u sredini ne stegne, a sir na vrhu ne porumeni. Ako vrh tamni prebrzo, zadnjih 10 minuta prekrij ga komadom papira za pečenje.',
            'Izvadi burek i ostavi ga 10 minuta da se stegne, pa ga lakše narežeš na četiri komada. Poslužuj topao ili mlak, uz jogurt ili kiselo mlijeko.',
            'Nemaš ostataka? Na malo ulja popirjaj luk, dodaj 500 g narezanog bijelog kupusa i 200 g kobasice narezane na kolutiće, posoli, popapri i dinstaj poklopljeno 20 do 25 minuta dok kupus ne omekša. Ohladi pa nastavi po receptu.',
        ];

        $kada = Carbon::parse('2026-12-20 21:00:00');
        DB::table('posts')->insert([
            'user_id' => $userId,
            'title' => 'Burek od tortilja s kupusom i kobasicom',
            'slug' => self::SLUG,
            'excerpt' => 'Brzi burek od tortilja s ostacima dinstanog kupusa s kobasicom, jajima i grčkim jogurtom ili svježim sirom, zapečen pod sirom za pizzu. Najbolji način da od jučerašnjeg ručka napraviš sasvim novo jelo, bez razvlačenja tijesta.',
            'servings' => 4,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'image' => null,
            'kcal' => 580,
            'bjelancevine' => 32,
            'ugljikohidrati' => 27,
            'masti' => 38,
            'obrok' => true,
            'zdravo' => false,
            'nutri_po' => 'porcija',
            'published' => true,
            'published_at' => $kada,
            'created_at' => $kada,
            'updated_at' => $kada,
        ]);
    }

    public function down(): void
    {
        DB::table('posts')->where('slug', self::SLUG)->delete();
    }
};
