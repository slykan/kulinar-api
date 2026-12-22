<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 22.12.2026.: pole krumpira sa slaninom, slavonski prilog i jelo iz pećnice (uredništvo, vlastiti tekst).
 * Slika s Commonsa (izvor u config/slike.php). Nutritivne vrijednosti po porciji (4 porcije). Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private const SLUG = 'pole-krumpira-sa-slaninom';

    private const SLIKA = 'posts/recept-pole-krumpira-sa-slaninom.jpg';

    public function up(): void
    {
        $userId = DB::table('users')->where('email', self::EMAIL)->value('id');
        if (! $userId || DB::table('posts')->where('slug', self::SLUG)->exists()) {
            return;
        }

        $sastojci = [
            ['1,5', 'kg', 'krumpira srednje veličine, podjednakih'],
            ['200', 'g', 'dimljene slanine (tanko narezane)'],
            ['2', 'žlice', 'svinjske masti ili ulja'],
            ['1', 'žličica', 'soli'],
            ['1', 'žličica', 'slatke mljevene paprike'],
            ['0,5', 'žličice', 'kima (po želji)'],
            ['1', 'prstohvat', 'mljevenog papra'],
            ['1', 'kom', 'glavica crvenog luka (po želji)'],
            ['200', 'g', 'kiselog vrhnja za posluživanje'],
        ];

        $koraci = [
            'Pećnicu ugrij na 200 °C (s ventilatorom 190 °C). Lim namaži mašću ili uljem.',
            'Krumpir dobro operi četkom, jer se peče s korom, i osuši ga krpom. Svaki krumpir prepolovi po dužini.',
            'Na prerezanoj strani nožem zareži mrežicu, oko pola centimetra duboko, pazeći da ne prorežeš do kore. Tako se krumpir brže ispeče, a mast i začini uđu unutra.',
            'Prerezane strane posoli, pospi paprikom, paprom i kimom. Polovice složi na lim prerezanom stranom prema gore, jednu do druge.',
            'Na svaku polovicu stavi plošku slanine tako da prekrije prerezanu stranu. Ako se slanina ne drži, učvrsti je čačkalicom. Luk po želji nareži na kolutove i rasporedi između krumpira.',
            'Peci 45 do 55 minuta, dok slanina ne postane hrskava, a krumpir mekan kad ga probodeš vilicom. Ako slanina prerano porumeni, pokrij lim folijom zadnjih 15 minuta.',
            'Poslužuj vruće uz kiselo vrhnje, a uz pole dobro idu i salata od kiselog kupusa, kiseli krastavci ili salata od rajčice.',
            'Savjet: od mladog krumpira pole budu gotove ranije, za 35 do 40 minuta. Umjesto slanine možeš staviti tanke ploške kulena ili domaće kobasice.',
        ];

        $kada = Carbon::parse('2026-12-22 18:00:00');
        DB::table('posts')->insert([
            'user_id' => $userId,
            'title' => 'Pole krumpira sa slaninom',
            'slug' => self::SLUG,
            'excerpt' => 'Polovice krumpira s korom, zarezane, začinjene paprikom i kimom i pokrivene ploškom dimljene slanine, pečene dok slanina ne postane hrskava. Jednostavno slavonsko jelo iz pećnice, uz kiselo vrhnje i salatu.',
            'servings' => 4,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'image' => null,
            'kcal' => 570,
            'bjelancevine' => 14,
            'ugljikohidrati' => 65,
            'masti' => 30,
            'obrok' => true,
            'zdravo' => false,
            'nutri_po' => 'porcija',
            'published' => true,
            'published_at' => $kada,
            'created_at' => $kada,
            'updated_at' => $kada,
        ]);

        $izvor = database_path('data/recepti/pole-krumpira.jpg');
        if (is_file($izvor)) {
            Storage::disk('public')->put(self::SLIKA, file_get_contents($izvor));
            DB::table('posts')->where('slug', self::SLUG)->update(['image' => self::SLIKA]);
        }
    }

    public function down(): void
    {
        DB::table('posts')->where('slug', self::SLUG)->delete();
    }
};
