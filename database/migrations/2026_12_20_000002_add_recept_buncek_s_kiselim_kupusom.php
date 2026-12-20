<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 20.12.2026.: dimljeni buncek s kiselim kupusom i krumpirom. Uredništvo, slika s Commonsa (izvor u config/slike.php).
 * Nutritivne vrijednosti po porciji (4 porcije, jestivi dio bunceka bez kosti). Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private const SLUG = 'buncek-s-kiselim-kupusom';

    public function up(): void
    {
        $userId = DB::table('users')->where('email', self::EMAIL)->value('id');
        if (! $userId || DB::table('posts')->where('slug', self::SLUG)->exists()) {
            return;
        }

        $sastojci = [
            ['2', 'kom', 'dimljena bunceka (oko 1,6 kg ukupno)'],
            ['1,5', 'kg', 'kiselog kupusa (ribanog)'],
            ['1', 'kom', 'veća glavica luka'],
            ['2', 'žlice', 'svinjske masti'],
            ['3', 'češnja', 'češnjaka'],
            ['3', 'lista', 'lovora'],
            ['1', 'žličica', 'papra u zrnu'],
            ['1', 'žličica', 'slatke mljevene paprike'],
            ['1', 'žlica', 'glatkog brašna'],
            ['800', 'g', 'krumpira'],
        ];

        $koraci = [
            'Bunceke operi pod mlakom vodom. Ako su jako slani ili tvrdo dimljeni, namoči ih večer prije u hladnu vodu. Stavi ih u veliki lonac, prelij hladnom vodom da budu pokriveni, dodaj lovor i papar u zrnu i zakuhaj. Pjenu koja se skupi na vrhu skidaj šupljom žlicom.',
            'Kuhaj na laganoj vatri, poklopljeno, oko 1,5 sat, dok meso ne počne popuštati od kosti. Bunceke izvadi, a 500 ml vode od kuhanja sačuvaj.',
            'Kiseli kupus probaj. Ako je jako kiseo ili slan, kratko ga isperi u cjedilu i dobro ocijedi. Ako je blag, samo ga ocijedi.',
            'U širem loncu otopi mast i na njoj pirjaj sitno nasjeckani luk 5 minuta, da omekša. Dodaj češnjak narezan na listiće, promiješaj pa dodaj kupus. Pirjaj ga 10 minuta uz miješanje.',
            'U kupus uloži bunceke, podlij s oko 400 ml vode od kuhanja mesa, poklopi i kuhaj na laganoj vatri još 45 minuta do sat vremena. Meso treba biti toliko mekano da se samo odvaja od kosti. Povremeno promiješaj kupus i po potrebi dolij malo vode od kuhanja.',
            'Dok se kupus kuha, krumpir oguli, nareži na veće komade i skuhaj u posoljenoj vodi oko 20 minuta.',
            'Za zapršku na žlici masti ili ulja kratko prži brašno dok ne porumeni, makni s vatre, umiješaj slatku papriku i 100 ml hladne vode od kuhanja mesa pa sve umiješaj u kupus. Kuhaj još 5 minuta da se zgusne. Sol dodaj tek na kraju i samo ako treba, jer su i kupus i buncek slani.',
            'Bunceke izvadi, meso odvoji od kosti i nareži na veće komade, a kožu možeš ostaviti ili ukloniti. Na tanjur stavi kupus, na njega meso i uz to kuhani krumpir. Poslužuj s ljutom paprikom, senfom ili hrenom i kruhom. Kupus s buncekom je još ukusniji podgrijan sutradan.',
        ];

        $kada = Carbon::parse('2026-12-20 20:00:00');
        DB::table('posts')->insert([
            'user_id' => $userId,
            'title' => 'Buncek s kiselim kupusom',
            'slug' => self::SLUG,
            'excerpt' => 'Dimljeni buncek kuhan dok se meso ne odvaja od kosti pa dovršen u kiselom kupusu s lukom, češnjakom i laganom zaprškom, uz kuhani krumpir. Domaće zimsko jelo za cijelu obitelj, koje je sutradan još bolje.',
            'servings' => 4,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'image' => null,
            'kcal' => 870,
            'bjelancevine' => 50,
            'ugljikohidrati' => 55,
            'masti' => 50,
            'obrok' => true,
            'zdravo' => false,
            'nutri_po' => 'porcija',
            'published' => true,
            'published_at' => $kada,
            'created_at' => $kada,
            'updated_at' => $kada,
        ]);

        $izvor = database_path('data/recepti/buncek-s-kiselim-kupusom.jpg');
        if (is_file($izvor)) {
            Storage::disk('public')->put('posts/recept-buncek-s-kiselim-kupusom.jpg', file_get_contents($izvor));
            DB::table('posts')->where('slug', self::SLUG)->update(['image' => 'posts/recept-buncek-s-kiselim-kupusom.jpg']);
        }
    }

    public function down(): void
    {
        DB::table('posts')->where('slug', self::SLUG)->delete();
    }
};
