<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 18.12.2026.: kobasica u spirali s kvinojom i povrćem iz pećnice, na korisničkom računu vlasnika (slika korisnika). Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'slynetwork@gmail.com';

    private const SLUG = 'kobasica-u-spirali-s-kvinojom-i-povrcem-iz-pecnice';

    public function up(): void
    {
        $userId = DB::table('users')->where('email', self::EMAIL)->value('id');
        if (! $userId || DB::table('posts')->where('slug', self::SLUG)->exists()) {
            return;
        }

        $sastojci = [
            ['1', 'kom', 'svježa kobasica za pečenje u jednom komadu (oko 800 g)'],
            ['200', 'g', 'kvinoje (može i mješavina kvinoje, pira i ječma)'],
            ['500', 'ml', 'povrtnog temeljca ili vode'],
            ['600', 'g', 'manjih krumpira'],
            ['250', 'g', 'mini mrkvica (ili 3 mrkve)'],
            ['250', 'g', 'zelenih i žutih mahuna (mogu i smrznute)'],
            ['200', 'g', 'brokule'],
            ['200', 'g', 'bundeve (hokaido ili muškatne)'],
            ['1', 'kom', 'crvena paprika'],
            ['3', 'kom', 'glavice luka'],
            ['2', 'češnja', 'češnjaka'],
            ['4', 'žlice', 'maslinovog ulja'],
            ['1', 'žličica', 'slatke mljevene paprike'],
            ['1', 'žličica', 'sušenog timijana ili mješavine začinskog bilja'],
            ['1', 'žličica', 'soli'],
            ['', '', 'papar po ukusu'],
            ['1', 'žličica', 'meda (za sjajnu koricu kobasice)'],
        ];

        $koraci = [
            'Pećnicu zagrij na 200 °C, gornji i donji grijač. Veći duboki lim obloži papirom za pečenje.',
            'Kvinoju dobro isperi u sitnom cjedilu pod hladnom vodom, da ne ostane gorka. Stavi je u lonac s 400 ml temeljca, zakuhaj i kuhaj poklopljeno 8 minuta. Kvinoja ne mora biti mekana jer se dopeče u pećnici. Makni s vatre i umiješaj papriku i trećinu brokule, obje narezane na sitno.',
            'Krumpir dobro operi i s korom nareži na kriške. Mrkvice ostavi cijele, a veće mrkve nareži na štapiće. Mahunama odreži krajeve, bundevu nareži na kocke od 2 cm, a ostatak brokule rastavi na male ružice. Luk oguli i prepolovi po širini, tako da se slojevi drže zajedno.',
            'Sve povrće osim luka stavi u veliku zdjelu, prelij s 3 žlice ulja, dodaj sitno sjeckani češnjak, mljevenu papriku, timijan, sol i papar pa dobro promiješaj rukama da sve bude premazano.',
            'Kvinoju rasporedi po limu, a po njoj i oko nje složi povrće. Polovice luka stavi prerezanom stranom prema gore i premaži ih s malo ulja. U sredini ostavi mjesta za kobasicu.',
            'Kobasicu smotaj u spiralu i učvrsti je s dva drvena štapića za ražnjiće zabodena ukriž, da se ne odmota dok se peče. Iglom je izbockaj na nekoliko mjesta da ne pukne i stavi je u sredinu lima. Po rubu lima podlij preostalih 100 ml temeljca.',
            'Peci 25 minuta, a zatim lopaticom okreni krumpir i promiješaj povrće sa strane. Kobasicu ne diraj. Peci još 20 do 25 minuta, dok krumpir ne bude mekan i zapečen po rubovima, a kvinoja ne upije sok od kobasice.',
            'Med razmuti sa žlicom ulja ili masnoće iz lima i premaži kobasicu. Vrati u pećnicu na još 5 minuta, da dobije tamnu, sjajnu koricu kao na slici. Kobasica je gotova kad sok iz uboda više nije ružičast.',
            'Ostavi lim 5 minuta da se odmori, izvadi štapiće i kobasicu nareži na komade izravno u limu. Poslužuj iz lima, svakome komad kobasice uz kvinoju i povrće. Ako koristiš dimljenu kobasicu, povrće i kvinoju peci prvo 20 minuta sami, a kobasicu dodaj tek nakon toga, jer joj treba kraće. Umjesto kvinoje možeš uzeti ječam, kojeg prethodno kuhaš 20 minuta. Ako ti se rubovi kvinoje prebrzo zapeku, prekrij ih komadom aluminijske folije.',
        ];

        $kada = Carbon::parse('2026-12-18 08:00:00');
        DB::table('posts')->insert([
            'user_id' => $userId,
            'title' => 'Kobasica u spirali s kvinojom i povrćem iz pećnice',
            'slug' => self::SLUG,
            'excerpt' => 'Cijeli ručak u jednom limu: svježa kobasica smotana u spiralu peče se na kvinoji koja upije sav sok, okružena krumpirom, mrkvicama, mahunama, bundevom, brokulom i lukom. Gotovo za sat vremena, uz malo pranja posuđa.',
            'servings' => 4,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'image' => null,
            'published' => true,
            'published_at' => $kada,
            'created_at' => $kada,
            'updated_at' => $kada,
        ]);

        $izvor = database_path('data/recepti/kobasica-u-spirali.jpg');
        if (is_file($izvor)) {
            Storage::disk('public')->put('posts/recept-kobasica-u-spirali.jpg', file_get_contents($izvor));
            DB::table('posts')->where('slug', self::SLUG)->update(['image' => 'posts/recept-kobasica-u-spirali.jpg']);
        }
    }

    public function down(): void
    {
        DB::table('posts')->where('slug', self::SLUG)->delete();
    }
};
