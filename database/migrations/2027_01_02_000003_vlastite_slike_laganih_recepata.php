<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 02.01.2027.: vlastite fotografije vlasnika umjesto Commons slika za smoothie, juhu od povrća i salatu od cikle.
 * Na fotografiji je salata od naribane sirove cikle i mrkve, pa je recept salate prepisan tako. Idempotentno.
 */
return new class extends Migration
{
    private const SLIKE = [
        'zeleni-detox-smoothie-spinat-jabuka-dumbir' => 'zeleni-smoothie-vlastita.jpg',
        'detox-juha-od-povrca-s-dumbirom-i-kurkumom' => 'juha-od-povrca-vlastita.jpg',
        'salata-od-cikle-s-mrkvom-i-persinom' => 'salata-od-cikle-vlastita.jpg',
    ];

    public function up(): void
    {
        foreach (self::SLIKE as $slug => $slika) {
            $izvor = database_path('data/recepti/'.$slika);
            $stara = DB::table('posts')->where('slug', $slug)->value('image');
            if (! is_file($izvor) || ! DB::table('posts')->where('slug', $slug)->exists()) {
                continue;
            }
            $cilj = 'posts/recept-'.$slika;
            Storage::disk('public')->put($cilj, file_get_contents($izvor));
            DB::table('posts')->where('slug', $slug)->update(['image' => $cilj]);
            if ($stara && $stara !== $cilj) {
                Storage::disk('public')->delete($stara);
            }
        }

        $sastojci = [
            ['3', 'kom', 'cikle srednje veličine (oko 400 g), sirove'],
            ['2', 'kom', 'mrkve'],
            ['100', 'g', 'kukuruza šećerca (iz konzerve, ocijeđenog)'],
            ['1', 'manja vezica', 'svježeg peršina'],
            ['1', 'češanj', 'češnjaka (po želji)'],
            ['2', 'žlice', 'maslinova ulja'],
            ['2', 'žlice', 'jabučnog octa ili soka od limuna'],
            ['', '', 'sol i papar'],
        ];
        $koraci = [
            'Ciklu i mrkvu oguli. Ciklu guli u rukavicama ili odmah operi ruke, jer jako boji.',
            'Ciklu i mrkvu naribaj na krupni ribež ili izreži na tanke štapiće. Sirova cikla ostaje hrskava i slatkasta. Ako voliš mekšu salatu, uzmi već kuhanu ciklu.',
            'Peršin sitno nasjeckaj, a češnjak, ako ga stavljaš, protisni ili sitno nasjeckaj.',
            'U zdjeli izmiješaj maslinovo ulje, ocat ili limunov sok, češnjak, sol i papar. Dodaj ciklu, mrkvu, ocijeđeni kukuruz i peršin pa sve dobro promiješaj.',
            'Ostavi salatu u hladnjaku barem pola sata da cikla omekša u preljevu i da se okusi povežu. Miješaj je žlicom, a ne rukama. U zatvorenoj posudi u hladnjaku drži se 2 do 3 dana.',
        ];
        DB::table('posts')->where('slug', 'salata-od-cikle-s-mrkvom-i-persinom')->update([
            'excerpt' => 'Hrskava salata od naribane sirove cikle i mrkve s kukuruzom šećercem, peršinom, maslinovim uljem i jabučnim octom. Lagan prilog uz ribu ili meso i osvježenje nakon teške blagdanske hrane, s puno vlakana i samo oko 140 kcal po porciji. Salata je lagana, ali ne „čisti” organizam: to rade jetra i bubrezi, kojima najviše pomažu voda, povrće i manje alkohola.',
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'kcal' => 140,
            'bjelancevine' => 3,
            'ugljikohidrati' => 18,
            'masti' => 7,
        ]);
    }

    public function down(): void
    {
    }
};
