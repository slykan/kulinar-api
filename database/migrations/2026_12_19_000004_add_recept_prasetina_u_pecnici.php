<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 19.12.2026.: prasetina u pećnici s krumpirom (blagdani). Uredništvo, slika s Commonsa (izvor u config/slike.php). Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private const SLUG = 'prasetina-u-pecnici-s-krumpirom';

    public function up(): void
    {
        $userId = DB::table('users')->where('email', self::EMAIL)->value('id');
        if (! $userId || DB::table('posts')->where('slug', self::SLUG)->exists()) {
            return;
        }

        $sastojci = [
            ['3', 'kg', 'prasetine (but, plećka i rebra s kožom)'],
            ['45', 'g', 'krupne soli (oko 15 g po kg mesa)'],
            ['6', 'češnja', 'češnjaka'],
            ['2', 'grančice', 'ružmarina'],
            ['1', 'žličica', 'svježe mljevenog papra'],
            ['300', 'ml', 'svijetlog piva ili vode'],
            ['2', 'žlice', 'svinjske masti ili ulja'],
            ['1,5', 'kg', 'krumpira'],
            ['2', 'kom', 'glavice luka'],
            ['1', 'žličica', 'soli za krumpir'],
        ];

        $koraci = [
            'Večer prije meso operi i dobro posuši kuhinjskim papirom. Oštrim nožem zareži kožu u mrežu na razmaku od 1 do 2 cm, ali ne do mesa. Sol pomiješaj s paprom i dobro utrljaj u meso i u zareze na koži. Prasetinu poklopi i ostavi u hladnjaku preko noći, a koža neka bude okrenuta prema gore, nepokrivena folijom, da se dobro osuši.',
            'Sat vremena prije pečenja izvadi meso iz hladnjaka. Češnjak oguli i nareži na listiće. Vrhom noža izbodi meso s donje strane i u rupice utisni listiće češnjaka i iglice ružmarina.',
            'Pećnicu zagrij na 160 °C, gornji i donji grijač. Prasetinu stavi u veliki lim ili tepsiju s kožom prema gore i podlij pivom ili vodom, tako da tekućina pokrije dno, ali ne dira kožu. Kožu premaži mašću.',
            'Peci 2 sata. Svakih pola sata provjeri ima li tekućine na dnu lima i po potrebi dolij malo vode. Meso ne poklapaj i kožu ne polijevaj, jer vlažna koža neće postati hrskava.',
            'Dok se meso peče, krumpir oguli i nareži na veće komade, a luk na četvrtine. Nakon 2 sata pečenja krumpir i luk složi oko mesa, posoli ih i promiješaj u soku iz lima.',
            'Pojačaj pećnicu na 220 °C i peci još 45 do 60 minuta, dok krumpir ne bude zapečen, a koža hrskava i napuhana. Pazi na kožu zadnjih 15 minuta: ako negdje tamni prebrzo, prekrij to mjesto komadićem aluminijske folije.',
            'Meso je gotovo kad se lako odvaja od kosti, a u najdebljem dijelu buta ima oko 85 °C. Izvadi ga iz lima i ostavi 15 minuta da odstoji nepoklopljeno, inače koža omekša.',
            'Prasetinu nareži oštrim nožem ili sjekirom za meso tako da svaki komad ima kožu. Poslužuj s krumpirom iz lima i salatom od kiselog kupusa ili zelenom salatom. Ako ti koža nije dovoljno hrskava, vrati komade na nekoliko minuta pod grill pećnice, kožom prema gore.',
        ];

        $kada = Carbon::parse('2026-12-19 16:00:00');
        DB::table('posts')->insert([
            'user_id' => $userId,
            'title' => 'Prasetina u pećnici s krumpirom',
            'slug' => self::SLUG,
            'excerpt' => 'Sočna prasetina iz pećnice (rerne) s hrskavom kožom i krumpirom pečenim u soku od mesa. Meso se posoli večer prije, peče polako na 160 °C, a na kraju na 220 °C da koža postane hrskava. Za blagdanski ručak ili obiteljsku nedjelju.',
            'servings' => 6,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'image' => null,
            'published' => true,
            'published_at' => $kada,
            'created_at' => $kada,
            'updated_at' => $kada,
        ]);

        $izvor = database_path('data/recepti/prasetina-u-pecnici.jpg');
        if (is_file($izvor)) {
            Storage::disk('public')->put('posts/recept-prasetina-u-pecnici.jpg', file_get_contents($izvor));
            DB::table('posts')->where('slug', self::SLUG)->update(['image' => 'posts/recept-prasetina-u-pecnici.jpg']);
        }
    }

    public function down(): void
    {
        DB::table('posts')->where('slug', self::SLUG)->delete();
    }
};
