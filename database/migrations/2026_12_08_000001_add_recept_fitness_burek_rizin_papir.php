<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * 08.12.2026.: fitness burek od rižinog papira (svježi sir, špinat, junetina, mozzarella), originalni tekst.
 * Kategorija „Fitness" dolazi iz naslova (SiteController::receptKategorija). Slika je ilustracija s Commonsa
 * (izvor u config/slike.php) dok ne stigne vlastita fotografija. Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private const SLUG = 'fitness-burek-od-rizinog-papira';

    public function up(): void
    {
        if (DB::table('posts')->where('slug', self::SLUG)->exists()) {
            return;
        }

        $userId = DB::table('users')->where('email', self::EMAIL)->value('id')
            ?? DB::table('users')->insertGetId([
                'name' => 'Kulinar.app',
                'email' => self::EMAIL,
                'password' => Hash::make(Str::random(40)),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        $sastojci = [
            ['4', 'lista', 'rižinog papira (okrugli, oko 22 cm)'],
            ['500', 'g', 'junećeg mljevenog mesa'],
            ['500', 'g', 'svježeg kravljeg sira'],
            ['500', 'g', 'svježeg špinata (jedna veća vezica ili vrećica)'],
            ['1', 'kom', 'crveni luk'],
            ['125', 'g', 'mozzarelle, naribane'],
            ['1', 'žlica', 'maslinova ulja'],
            ['', '', 'sol, papar, po želji mljevena slatka paprika i češanj češnjaka'],
        ];

        $koraci = [
            'Crveni luk nasjeckaj sitno i dinstaj ga na žlici maslinova ulja 3 do 4 minute, dok ne omekša i postane staklast. Pećnicu uključi na 200 °C.',
            'Dodaj juneće mljeveno meso, razbij ga kuhačom i dinstaj dok ne promijeni boju i dok voda koju pusti gotovo sasvim ne ispari, oko 10 minuta. Posoli, popapri i po želji dodaj malo slatke paprike i sitno nasjeckan češnjak.',
            'Špinat operi, krupnije listove grubo nasjeckaj i dodaj mesu. Miješaj 3 do 4 minute, dok ne splasne. Ako je u tavi ostalo puno tekućine, pojačaj vatru i pusti da ispari: mokra smjesa razmekša rižin papir i burek se raspadne.',
            'Makni s vatre, ostavi par minuta da se malo ohladi pa umiješaj svježi sir. Probaj i po potrebi dosoli, jer svježi sir traži malo više soli. Smjesu podijeli otprilike na dva dijela.',
            'Rižin papir se prije slaganja kratko namoči: svaki list umoči u mlaku vodu 2 do 3 sekunde, dok ne postane savitljiv. Duže ne treba, jer omekša još dok stoji na smjesi.',
            'U vatrostalnu posudu (oko 25 × 20 cm ili okruglu od 24 cm) na dno složi dva lista rižinog papira, jedan preko drugoga, da pokriju dno. Rasporedi prvu polovicu smjese i poravnaj je.',
            'Pokrij trećim listom rižinog papira, rasporedi ostatak smjese pa sve pokrij četvrtim listom. Rubove koji strše samo prisloni uz stijenke posude.',
            'Po vrhu ravnomjerno nasipaj naribanu mozzarellu. Peci na 200 °C oko 25 minuta, dok se mozzarella ne rastopi i lijepo zarumeni.',
            'Ostavi burek 10 minuta da se slegne, pa ga reži oštrim nožem na četiri dijela. Toplo je najbolje, a hladan je dobar i sutradan za posao ili nakon treninga.',
            'Prema hranjivim vrijednostima sastojaka, jedna od četiri porcije ima otprilike 530 kcal i oko 50 g bjelančevina, uz malo ugljikohidrata, jer četiri lista rižinog papira zajedno imaju tek oko 30 g. Za još manje masnoće uzmi posni svježi sir i laganu mozzarellu.',
        ];

        $kada = Carbon::parse('2026-12-08 08:00:00');
        DB::table('posts')->insert([
            'user_id' => $userId,
            'title' => 'Fitness burek od rižinog papira sa sirom, špinatom i junetinom',
            'slug' => self::SLUG,
            'excerpt' => 'Burek bez tijesta: rižin papir slojevito složen sa smjesom od junećeg mesa, špinata i svježeg sira, zapečen s mozzarellom. Puno bjelančevina, malo ugljikohidrata, gotov za sat vremena.',
            'servings' => 4,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'image' => self::slika('fitness-burek-rizin-papir.jpg', 'posts/recept-fitness-burek-rizin-papir.jpg'),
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

    private static function slika(string $datoteka, string $cilj): ?string
    {
        $izvor = database_path('data/recepti/'.$datoteka);
        if (! is_file($izvor)) {
            return null;
        }
        Storage::disk('public')->put($cilj, file_get_contents($izvor));

        return $cilj;
    }
};
