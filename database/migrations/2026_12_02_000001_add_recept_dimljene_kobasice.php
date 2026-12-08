<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Urednički recept 02.12.2026.: dimljene kobasice s kiselim kupusom i krumpirom (originalni tekst).
 * Slika u database/data/recepti, izvor u config/slike.php. Idempotentno po slugu, kao ranije migracije s receptima.
 * Količine su brojevi jer ih stranica recepta preračunava po broju osoba.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private const SLUG = 'dimljene-kobasice-s-kiselim-kupusom-i-krumpirom';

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
            ['600', 'g', 'dimljenih kobasica (jedna od oko 150 g po osobi)'],
            ['800', 'g', 'kiselog kupusa (ribanca)'],
            ['1,2', 'kg', 'krumpira'],
            ['2', 'kom', 'glavice crvenog luka'],
            ['3', 'žlice', 'svinjske masti ili ulja'],
            ['100', 'g', 'dimljene slanine (po želji)'],
            ['1', 'žličica', 'slatke mljevene paprike'],
            ['½', 'žličice', 'kima'],
            ['2', 'lista', 'lovora'],
            ['5', 'zrna', 'papra'],
            ['300', 'ml', 'vode ili juhe'],
            ['1', 'žlica', 'brašna (za zapršku, po želji)'],
            ['', '', 'sol, senf i hren za posluživanje'],
        ];

        $koraci = [
            'Kiseli kupus probaj. Ako je jako kiseo ili slan, isperi ga u cjedilu pod hladnom vodom i dobro ocijedi rukama.',
            'U širem loncu na 1 žlici masti kratko popirjaj pola luka narezanog na tanko i slaninu narezanu na kockice. Kad luk omekša, makni lonac s vatre, umiješaj papriku i odmah dodaj kupus, kim, lovor i papar u zrnu.',
            'Nalij vodu ili juhu, poklopi i pirjaj na laganoj vatri 30 minuta. Povremeno promiješaj i dolij malo vode ako se kupus počne hvatati za dno.',
            'Kobasice izbockaj iglom na nekoliko mjesta ili zareži kožu, da ne popucaju. Utisni ih u kupus, poklopi i pirjaj još 20 do 25 minuta, dok se ne zagriju do sredine i kupus ne upije njihov dimljeni okus.',
            'Dok se kupus pirja, krumpir oguli, nareži na kocke od 3 cm i kuhaj u posoljenoj vodi 12 do 15 minuta, dok ne omekša. Ocijedi ga i pusti da se 5 minuta posuši na pari.',
            'U velikoj tavi zagrij preostalu mast, dodaj ostatak luka i krumpir. Prži na srednje jakoj vatri 10 minuta, povremeno okreći, dok krumpir ne dobije zlatnu koricu. Posoli i popapri.',
            'Ako voliš gušći kupus, na kraju na malo masti zažuti žlicu brašna, razrijedi s malo tekućine iz lonca i umiješaj u kupus, pa kratko prokuhaj. Kupus prije posluživanja probaj i tek onda po potrebi posoli.',
            'Na tanjur stavi kupus, uz njega kobasicu, prerezanu po dužini ili cijelu, i restani krumpir. Poslužuj uz senf, hren i domaći kruh. Kupus je drugi dan još bolji, pa slobodno skuhaj više.',
        ];

        $izvor = database_path('data/recepti/dimljene-kobasice-kupus.jpg');
        $slika = null;
        if (is_file($izvor)) {
            $slika = 'posts/recept-dimljene-kobasice-kupus.jpg';
            Storage::disk('public')->put($slika, file_get_contents($izvor));
        }

        $kada = Carbon::parse('2026-12-02 11:00:00');
        DB::table('posts')->insert([
            'user_id' => $userId,
            'title' => 'Dimljene kobasice s kiselim kupusom i krumpirom',
            'slug' => self::SLUG,
            'excerpt' => 'Dimljene kobasice pirjane u kiselom kupusu sa slaninom i kimom, uz restani krumpir. Zimski ručak za koji treba sat vremena, a broj osoba možeš promijeniti pa se sve količine preračunaju same.',
            'servings' => 4,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'image' => $slika,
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
