<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * 09.12.2026.: domaći liker od čokolade s rumom (omjeri od korisnika, tekst uredništva). Bez slike. Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private const SLUG = 'domaci-liker-od-cokolade';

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
            ['1', 'L', 'mlijeka (punomasno, 3,2 % m.m.)'],
            ['300', 'g', 'čokolade za kuhanje'],
            ['200', 'g', 'šećera'],
            ['1', 'vrećica', 'vanilin šećera'],
            ['300', 'ml', 'ruma (domaći ili tamni)'],
        ];

        $koraci = [
            'Čokoladu nalomi na kockice da se brže i ravnomjernije otopi. Boce ili staklenke u koje ćeš liti liker operi vrućom vodom i dobro osuši.',
            'Mlijeko ulij u lonac debljeg dna i zagrijavaj na srednjoj vatri dok ne postane vruće, ali ne smije zakipjeti. Dodaj čokoladu i miješaj pjenjačom dok se potpuno ne otopi i mlijeko ne postane glatko, bez grudica.',
            'Umiješaj šećer i vanilin šećer i miješaj još 2 do 3 minute na laganoj vatri, dok se šećer ne otopi. Ne kuhaj dugo jer se mlijeko lako uhvati za dno i liker dobije okus po zagorenom.',
            'Makni lonac s vatre i ostavi da se potpuno ohladi, povremeno promiješaj da se na površini ne stvori kožica. Hladi na sobnoj temperaturi, a zatim po želji još sat vremena u hladnjaku.',
            'Tek kad je smjesa hladna, ulij rum i dobro promiješaj. Rum se ne dodaje u vruće mlijeko jer bi alkohol ishlapio, a s njim i dio arome. Ako je na površini ostalo malo kožice ili sitnih komadića čokolade, procijedi liker kroz gusto sito.',
            'Ulij u boce pomoću lijevka i zatvori. Liker čuvaj u hladnjaku i potroši u roku od dva do tri tjedna, jer je na bazi mlijeka i ima manje alkohola od kupovnih likera. Prije svakog točenja boca se protrese, jer se čokolada s vremenom slegne na dno.',
            'Poslužuj dobro ohlađen u malim čašicama, uz kolače ili kavu, ili ga ulij preko kuglice sladoleda od vanilije. Za jači okus dodaj još 1 dcl ruma, a za blaži i slađi umjesto dijela mlijeka uzmi 200 ml slatkog vrhnja. Ako koristiš čokoladu s više kakaa, dodaj žlicu šećera više. Liker u lijepoj boci je i dobar domaći poklon za Božić.',
        ];

        $kada = Carbon::parse('2026-12-09 20:00:00');
        DB::table('posts')->insert([
            'user_id' => $userId,
            'title' => 'Domaći liker od čokolade s rumom',
            'slug' => self::SLUG,
            'excerpt' => 'Domaći liker od čokolade od samo pet sastojaka: mlijeko, čokolada za kuhanje, šećer, vanilin šećer i rum. Gotov za pola sata uz hlađenje, a od ove mjere dobiješ oko 1,5 litre.',
            'servings' => 15,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'image' => null,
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
