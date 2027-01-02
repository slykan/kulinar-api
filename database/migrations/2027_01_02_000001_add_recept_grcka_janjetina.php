<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 02.01.2027.: grčka janjetina, sporo pečeni janjeći but s krumpirom (uredništvo; sastojci i priprema/mariniranje od vlasnika,
 * pečenje dopisano). Slika od vlasnika u database/data/recepti/grcka-janjetina.jpg.
 * Nutritivne vrijednosti po porciji (8 porcija), okvirno: ~150 g pečene janjetine + krumpir i povrće. Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private const SLUG = 'grcka-janjetina-sporo-peceni-janjeci-but-s-krumpirom';

    private const SLIKA = 'posts/recept-grcka-janjetina.jpg';

    public function up(): void
    {
        $userId = DB::table('users')->where('email', self::EMAIL)->value('id');
        if (! $userId || DB::table('posts')->where('slug', self::SLUG)->exists()) {
            return;
        }

        $sastojci = [
            ['2,3–2,7', 'kg', 'janjećeg buta s kosti'],
            ['2', 'grančice', 'svježeg ružmarina'],
            ['8', 'češnjeva', 'češnjaka'],
            ['2', 'žlice', 'ekstra djevičanskog maslinova ulja'],
            ['', '', 'sol po ukusu'],
            ['', '', 'svježe mljeveni crni papar po ukusu'],
            ['500', 'ml', 'pilećeg temeljca'],
            ['250', 'ml', 'bijelog vina'],
            ['1', 'kom', 'limuna (sok)'],
            ['1', 'žlica', 'senfa'],
            ['1', 'žlica', 'sušenog origana'],
            ['4', 'kom', 'krumpira'],
            ['1', 'kom', 'mrkve'],
            ['2', 'kom', 'luka'],
        ];

        $koraci = [
            'Priprema janjetine: janjeći but isperi pod hladnom vodom i dobro ga osuši papirnatim ručnicima.',
            'Malim oštrim nožem po gornjoj strani buta napravi oko 16 ureza dubokih približno 2,5 cm. U svaki urez utisni polovicu češnja češnjaka i malo svježeg ružmarina. Janjetinu s obje strane premaži maslinovim uljem, pa je obilno začini solju i svježe mljevenim crnim paprom.',
            'Mariniranje: janjetinu stavi na rešetku iznad lima i ostavi je nepokrivenu u hladnjaku najmanje 6 sati, a najbolje preko noći. Sol tako prodre dublje u meso, a površina se dodatno osuši, pa se kasnije ljepše stvori korica.',
            'Sat vremena prije pečenja izvadi janjetinu iz hladnjaka da se ugrije na sobnu temperaturu. Pećnicu zagrij na 160 °C, gornji i donji grijač.',
            'Krumpir oguli i nareži na četvrtine, mrkvu na deblje kolutove, a luk na četvrtine. Povrće rasporedi po dnu duboke posude za pečenje i lagano ga posoli.',
            'U zdjeli izmiješaj pileći temeljac, bijelo vino, limunov sok, senf i origano. Janjetinu položi na povrće, a tekućinu prelij po povrću oko mesa.',
            'Posudu dobro pokrij aluminijskom folijom ili poklopcem i peci oko 4 sata, dok meso ne postane toliko mekano da se lako odvaja od kosti. Na pola pečenja prelij meso sokom iz posude.',
            'Skini foliju, pojačaj pećnicu na 220 °C i peci još 20–30 minuta, dok se janjetina ne zapeče i krumpir ne dobije koricu. Ako krumpir upije sav sok, dolij malo temeljca.',
            'Pečenu janjetinu labavo prekrij folijom i pusti je da odmori 15 minuta. Zatim je nareži ili potrgaj vilicom s kosti i poslužuj s krumpirom, povrćem i sokom iz posude.',
        ];

        $kada = Carbon::parse('2027-01-02 17:00:00');
        DB::table('posts')->insert([
            'user_id' => $userId,
            'title' => 'Grčka janjetina – sporo pečeni janjeći but s krumpirom',
            'slug' => self::SLUG,
            'excerpt' => 'Janjeći but nadjeven češnjakom i ružmarinom, mariniran preko noći i sporo pečen četiri sata na krumpiru, mrkvi i luku, u soku od vina, limuna, senfa i origana. Meso se samo odvaja od kosti, a krumpir na kraju dobije koricu.',
            'servings' => 8,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'image' => null,
            'kcal' => 530,
            'bjelancevine' => 40,
            'ugljikohidrati' => 23,
            'masti' => 27,
            'obrok' => true,
            'zdravo' => false,
            'nutri_po' => 'porcija',
            'published' => true,
            'published_at' => $kada,
            'created_at' => $kada,
            'updated_at' => $kada,
        ]);

        $izvor = database_path('data/recepti/grcka-janjetina.jpg');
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
