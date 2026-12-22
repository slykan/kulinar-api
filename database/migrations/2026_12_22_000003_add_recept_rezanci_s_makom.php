<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 22.12.2026.: rezanci s makom, slatko jelo naših baka (uredništvo, vlastiti tekst). Slika s Commonsa ako postoji
 * (izvor u config/slike.php). Nutritivne vrijednosti po porciji (4 porcije). Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private const SLUG = 'rezanci-s-makom';

    private const SLIKA = 'posts/recept-rezanci-s-makom.jpg';

    public function up(): void
    {
        $userId = DB::table('users')->where('email', self::EMAIL)->value('id');
        if (! $userId || DB::table('posts')->where('slug', self::SLUG)->exists()) {
            return;
        }

        $sastojci = [
            ['400', 'g', 'širokih rezanaca (domaćih ili kupovnih)'],
            ['150', 'g', 'mljevenog maka'],
            ['100', 'g', 'šećera (i po ukusu)'],
            ['80', 'g', 'maslaca'],
            ['1', 'vrećica', 'vanilin šećera'],
            ['1', 'kom', 'limuna (naribana korica)'],
            ['50', 'ml', 'mlijeka (po želji, da bude sočnije)'],
            ['1', 'prstohvat', 'soli'],
            ['2', 'žlice', 'šećera u prahu za posipanje'],
        ];

        $koraci = [
            'U većem loncu zakuhaj vodu, lagano je posoli i skuhaj rezance prema uputi na pakiranju, dok ne budu kuhani, ali još čvrsti. Domaći rezanci gotovi su za 3 do 4 minute nakon što isplivaju.',
            'Dok se rezanci kuhaju, u zdjeli pomiješaj mljeveni mak, šećer, vanilin šećer i naribanu koricu limuna.',
            'Rezance ocijedi, ali ih ne ispiri, jer škrob s površine pomaže da se mak lijepo uhvati.',
            'U istom loncu ili u širokoj tavi na laganoj vatri otopi maslac. Ubaci ocijeđene rezance i promiješaj da se svi premažu maslacem.',
            'Pospi smjesu maka i šećera i miješaj minutu do dvije, samo da se šećer počne topiti i mak zamiriši. Ako ti se čini suho, dolij mlijeko i promiješaj još pola minute.',
            'Probaj i po želji dodaj još šećera. Poslužuj toplo, posuto šećerom u prahu, a uz rezance dobro ide kompot ili čaša hladnog mlijeka.',
            'Savjet: mak je najbolji svježe samljeven, jer brzo užegne. Ako imaš cijeli mak, samelji ga u mlincu za kavu tik prije kuhanja. Ostatak rezanaca s makom sutradan samo kratko podgrij na maslacu.',
        ];

        $kada = Carbon::parse('2026-12-22 07:00:00');
        DB::table('posts')->insert([
            'user_id' => $userId,
            'title' => 'Rezanci s makom',
            'slug' => self::SLUG,
            'excerpt' => 'Široki rezanci na maslacu, posuti mljevenim makom, šećerom, vanilijom i limunovom koricom. Brzo slatko jelo iz bakine kuhinje koje je gotovo za dvadesetak minuta, kao glavni obrok petkom ili kao desert.',
            'servings' => 4,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'image' => null,
            'kcal' => 800,
            'bjelancevine' => 20,
            'ugljikohidrati' => 105,
            'masti' => 33,
            'obrok' => true,
            'zdravo' => false,
            'nutri_po' => 'porcija',
            'published' => true,
            'published_at' => $kada,
            'created_at' => $kada,
            'updated_at' => $kada,
        ]);

        $izvor = database_path('data/recepti/rezanci-s-makom.jpg');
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
