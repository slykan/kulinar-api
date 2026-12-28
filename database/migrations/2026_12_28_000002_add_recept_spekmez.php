<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 28.12.2026.: špekmez, džem od slanine i rajčice (uredništvo; sastojci od vlasnika, postupak vlastitim riječima).
 * Sliku je dao vlasnik.
 * Nutritivne vrijednosti na 100 g gotovog džema, okvirno (iz 250 g slanine bude oko 400 g džema). Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private const SLUG = 'spekmez';

    private const SLIKA = 'posts/recept-spekmez.jpg';

    public function up(): void
    {
        $userId = DB::table('users')->where('email', self::EMAIL)->value('id');
        if (! $userId || DB::table('posts')->where('slug', self::SLUG)->exists()) {
            return;
        }

        $sastojci = [
            ['250', 'g', 'slanine'],
            ['480', 'g', 'pelata (oguljene rajčice iz konzerve)'],
            ['0,5', 'kom', 'žutog luka'],
            ['1', 'žlica', 'šećera'],
            ['1', 'kom', 'peperoncina (sušene ljute papričice)'],
            ['1', 'žličica', 'slatke mljevene paprike'],
            ['', '', 'sol po ukusu, ovisno o slanoći slanine'],
        ];

        $koraci = [
            'Slaninu nareži na tanke trakice. Prži ih u tavi dok sasvim ne postanu hrskave. Ovolika količina ne stane odjednom, pa je prži u dva ili tri dijela, inače se slanina kuha u vlastitoj masti umjesto da se zapeče.',
            'Hrskavu slaninu izvadi i ostavi sa strane. Od masti koja je ostala u tavi sačuvaj dvije do tri žlice, a ostatak odlij i tavu obriši.',
            'Luk sitno nasjeckaj i na sačuvanoj masti od slanine prži ga dok ne postane staklast.',
            'Slaninu izmrvi na sitnije komadiće i vrati je u tavu. Dodaj pelate, šećer, peperoncino, slatku papriku i sol, pa poklopi.',
            'Na jačoj vatri pusti da zavrije, a onda smanji vatru i kuhaj dalje. Često miješaj, jer se gusti džem lako uhvati za dno i zagori.',
            'Kuhaj dok tekućina ne ispari i dok džem ne postane gust i ljepljiv. Kušaj pred kraj i po potrebi dosoli: slanina je već slana, pa sol dodaj oprezno.',
            'Džem ostavi da se malo ohladi. Poslužuje se topao ili hladan, na prepečenom kruhu, uz jaja, sir ili meso s roštilja.',
            'Čuvanje: špekmez spremi u čistu teglicu s poklopcem koji dobro zatvara i drži ga u hladnjaku.',
        ];

        $kada = Carbon::parse('2026-12-28 09:00:00');
        DB::table('posts')->insert([
            'user_id' => $userId,
            'title' => 'Špekmez',
            'slug' => self::SLUG,
            'excerpt' => 'Špekmez je slani džem od hrskave slanine, luka i rajčice, kuhan dok ne postane gust i ljepljiv. Maže se na kruh, a dobar je i uz jaja, sir ili roštilj. Topao ili hladan, čuva se u teglici u hladnjaku.',
            'servings' => 8,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'image' => null,
            'kcal' => 255,
            'bjelancevine' => 10,
            'ugljikohidrati' => 10,
            'masti' => 19,
            'obrok' => false,
            'zdravo' => false,
            'nutri_po' => '100g',
            'published' => true,
            'published_at' => $kada,
            'created_at' => $kada,
            'updated_at' => $kada,
        ]);

        $izvor = database_path('data/recepti/spekmez.jpg');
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
