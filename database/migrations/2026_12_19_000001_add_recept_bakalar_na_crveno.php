<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 19.12.2026.: posni recept za Badnjak, bakalar na crveno (uz postojeći bakalar na bijelo). Uredništvo,
 * slika s Commonsa (izvor u config/slike.php). Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private const SLUG = 'bakalar-na-crveno';

    public function up(): void
    {
        $userId = DB::table('users')->where('email', self::EMAIL)->value('id');
        if (! $userId || DB::table('posts')->where('slug', self::SLUG)->exists()) {
            return;
        }

        $sastojci = [
            ['500', 'g', 'suhog bakalara (stockfish) ili 700 g namočenih fileta slanog bakalara'],
            ['1', 'kg', 'krumpira'],
            ['2', 'kom', 'glavice luka'],
            ['4', 'češnja', 'češnjaka'],
            ['150', 'ml', 'maslinovog ulja'],
            ['2', 'žlice', 'koncentrata rajčice'],
            ['500', 'ml', 'pasirane rajčice'],
            ['100', 'ml', 'suhog bijelog vina'],
            ['2', 'kom', 'lovorova lista'],
            ['1', 'veza', 'peršina'],
            ['1', 'žličica', 'slatke mljevene paprike (po želji)'],
            ['1', 'prstohvat', 'šećera'],
            ['', '', 'sol i svježe mljeveni papar'],
        ];

        $koraci = [
            'Suhi bakalar je tvrd kao drvo pa ga treba omekšati. Istuci ga drvenim batom, stavi u veliku posudu s hladnom vodom i drži na hladnom 2 do 3 dana. Vodu mijenjaj barem dvaput dnevno. Kupiš li već namočen bakalar, ovaj korak preskoči. Slane filete namakaj 24 do 36 sati i često mijenjaj vodu.',
            'Namočeni bakalar stavi u lonac s hladnom vodom i jednim lovorovim listom. Kad zakipi, smanji vatru i kuhaj ga lagano 30 do 40 minuta, dok meso ne počne otpadati s kostiju. Filete slanog bakalara kuhaj samo 10 minuta.',
            'Bakalar izvadi, a vodu od kuhanja sačuvaj, trebat će ti oko litre. Dok je topao, očisti ga od kože i kostiju i razdijeli na veće komade. Ne mrvi ga sitno, komadi trebaju ostati cijeli.',
            'Krumpir oguli i nareži na kolute debljine pola centimetra. Luk nareži na tanke polumjesece, a češnjak i peršin sitno nasjeckaj.',
            'U širokom loncu zagrij pola ulja i na njemu pirjaj luk 8 do 10 minuta, dok ne omekša i ne postane staklast. Dodaj češnjak i pirjaj još minutu, pa umiješaj koncentrat rajčice i mljevenu papriku i kratko proprži, da koncentrat izgubi kiselkast okus.',
            'Ulij vino i pusti da kratko prokuha. Dodaj pasiranu rajčicu, drugi lovorov list i prstohvat šećera, posoli i popapri. Kuhaj umak 10 minuta.',
            'Pola umaka izvadi u zdjelu. Na umak u loncu složi polovicu krumpira, po njemu bakalar, pa ostatak krumpira. Prelij izvađenim umakom i ostatkom maslinovog ulja i pospi s pola peršina. Podlij vodom od kuhanja bakalara toliko da krumpir bude gotovo prekriven.',
            'Poklopi i kuhaj na laganoj vatri 35 do 45 minuta, dok krumpir ne omekša. Kuhačom ne miješaj, nego povremeno uhvati lonac za ručke i protresi ga, da se ništa ne primi za dno, a bakalar i krumpir ostanu u komadima. Ako je pregusto, dolij još malo vode od kuhanja.',
            'Na kraju probaj, po potrebi dosoli, pospi ostatkom peršina i makni s vatre. Ostavi poklopljeno 10 minuta da se okusi prožmu. Bakalar na crveno je još bolji drugi dan, pa ga mirne duše skuhaj dan prije Badnjaka. Poslužuj s kruhom ili palentom, a uz njega pristaje i blitva s krumpirom.',
        ];

        $kada = Carbon::parse('2026-12-19 08:00:00');
        DB::table('posts')->insert([
            'user_id' => $userId,
            'title' => 'Bakalar na crveno za Badnjak',
            'slug' => self::SLUG,
            'excerpt' => 'Posni bakalar na crveno za Badnjak: komadi bakalara i krumpir polako kuhani u umaku od rajčice, luka, češnjaka, bijelog vina i maslinovog ulja. Lonac se ne miješa nego protresa, pa sve ostane u komadima. Najbolji je dan nakon kuhanja.',
            'servings' => 6,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'image' => null,
            'published' => true,
            'published_at' => $kada,
            'created_at' => $kada,
            'updated_at' => $kada,
        ]);

        $izvor = database_path('data/recepti/bakalar-na-crveno.jpg');
        if (is_file($izvor)) {
            Storage::disk('public')->put('posts/recept-bakalar-na-crveno.jpg', file_get_contents($izvor));
            DB::table('posts')->where('slug', self::SLUG)->update(['image' => 'posts/recept-bakalar-na-crveno.jpg']);
        }
    }

    public function down(): void
    {
        DB::table('posts')->where('slug', self::SLUG)->delete();
    }
};
