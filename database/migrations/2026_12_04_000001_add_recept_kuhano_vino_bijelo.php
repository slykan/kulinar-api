<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Advent 04.12.2026.: novi recept bijelo kuhano vino (originalni tekst) i slika za postojeće fritule (dosad bez slike).
 * Crno kuhano vino i fritule već postoje (migracije 2026_11_25_000002 i 2026_10_26_000001).
 * Slike u database/data/recepti, izvori u config/slike.php. Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private const SLUG = 'kuhano-vino-bijelo';

    public function up(): void
    {
        // fritule: dodaj sliku samo ako je nema
        if (DB::table('posts')->where('slug', 'fritule')->whereNull('image')->exists()) {
            $slika = self::slika('fritule.jpg', 'posts/recept-fritule.jpg');
            if ($slika) {
                DB::table('posts')->where('slug', 'fritule')->whereNull('image')->update(['image' => $slika]);
            }
        }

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
            ['1', 'L', 'suhog bijelog vina (graševina, malvazija, pinot sivi)'],
            ['200', 'ml', 'bistrog soka od jabuke'],
            ['1', 'kom', 'jabuka'],
            ['1', 'kom', 'naranča'],
            ['½', 'kom', 'limuna'],
            ['2', 'cm', 'svježeg đumbira'],
            ['2', 'štapića', 'cimeta'],
            ['4', 'kom', 'klinčića'],
            ['1', 'mahuna', 'vanilije ili 1 vrećica vanilin šećera'],
            ['3', 'žlice', 'meda (ili 60–80 g šećera)'],
            ['', '', 'rum ili rakija od jabuke, po želji (2 cl po šalici)'],
        ];

        $koraci = [
            'Naranču, limun i jabuku operi vrućom vodom, jer kora ide u vino. Jabuku izvadi koštice i nareži na tanke kriške, pola naranče na kolutove, a iz druge polovice i iz limuna iscijedi sok. Đumbir oguli i nareži na tanke ploške.',
            'U lonac stavi sok od jabuke, cimet, klinčiće, đumbir i vaniliju (mahunu prereži po dužini i ostruži sjemenke). Zagrijavaj 4 do 5 minuta, dok začini ne zamirišu. Bijelo vino je nježnije od crnog, pa je začina manje i nema anisa ni oraščića, da ne prekriju voćni okus.',
            'Dodaj kriške jabuke i kolutove naranče i kuhaj ih 2 minute u soku, da omekšaju i puste aromu.',
            'Ulij vino i sok od naranče i limuna. Zagrijavaj na laganoj vatri dok vino ne postane vruće, ali ne smije zakipjeti: kod kuhanja alkohol isparava, a bijelo vino brzo postane kiselo i oporo. Ako imaš termometar, drži ga na 70 do 75 °C.',
            'Makni s vatre i umiješaj med. Med dodaj tek sada, jer vrenjem gubi aromu. Poklopi i ostavi 10 minuta da se okusi prožmu, pa probaj i po potrebi dosladi.',
            'Izvadi klinčiće i đumbir, a jabuku i naranču ostavi. Poslužuj vruće u staklenim šalicama s kriškom jabuke i štapićem cimeta. Tko želi jače, u šalicu doda malo ruma ili rakije od jabuke.',
            'Za djecu i vozače napravi istu verziju bez vina: umjesto vina uzmi 1 L soka od jabuke i 200 ml čaja od šipka ili vode. Ostatak vina čuvaj u hladnjaku i podgrij sutradan, polako i bez kuhanja.',
        ];

        $kada = Carbon::parse('2026-12-04 08:00:00');
        DB::table('posts')->insert([
            'user_id' => $userId,
            'title' => 'Bijelo kuhano vino s jabukom i đumbirom',
            'slug' => self::SLUG,
            'excerpt' => 'Bijelo kuhano vino s jabukom, narančom, đumbirom, vanilijom i medom. Blaže i voćnije od crnog, gotovo za petnaest minuta. Uz verziju bez alkohola za djecu i vozače.',
            'servings' => 6,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'image' => self::slika('kuhano-vino-bijelo.jpg', 'posts/recept-kuhano-vino-bijelo.jpg'),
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
