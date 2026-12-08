<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * 08.12.2026.: domaći ćevapi (originalni tekst), omjeri isti kao u /kalkulatori/cevapi.
 * Slika s Commonsa (javno dobro), izvor u config/slike.php. Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private const SLUG = 'domaci-cevapi';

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
            ['500', 'g', 'junećeg mesa (vrat, plećka ili prsa)'],
            ['500', 'g', 'svinjskog vrata (ili 400 g svinjetine i 100 g slanine)'],
            ['15', 'g', 'soli'],
            ['2', 'češnja', 'češnjaka'],
            ['3', 'g', 'mljevenog crnog papra'],
            ['½', 'žličice', 'sode bikarbone'],
            ['100', 'ml', 'hladne gazirane mineralne vode'],
            ['4', 'kom', 'lepinje ili somuna'],
            ['2', 'kom', 'glavice crvenog luka'],
            ['160', 'g', 'kajmaka'],
            ['160', 'g', 'ajvara'],
        ];

        $koraci = [
            'Meso nareži na komade i dobro ohladi, najbolje 30 minuta u zamrzivaču, da bude gotovo smrznuto na rubovima. Sameljaj ga dva puta na sitnu rešetku (4–5 mm), ili zamoli mesara da ga dvaput samelje. Hladno meso se lijepo melje i masnoća se ne razmaže.',
            'U gaziranu vodu umiješaj sodu bikarbonu, sol, papar i sitno protisnut češnjak. Sode ne stavljaj više od pola žličice na kilogram, jer se tada osjeti gorak, sapunast okus.',
            'Tekućinu izlij na mljeveno meso i mijesi rukama 8 do 10 minuta, kao tijesto. Smjesa prvo bude mokra, a onda postane glatka i ljepljiva i vuče se za rukama. To mijesenje je najvažniji korak: bez njega se ćevapi raspadaju i budu mrvičasti.',
            'Smjesu poravnaj u posudi, pokrij folijom tako da folija dodiruje meso i ostavi u hladnjaku barem 6 sati, a najbolje preko noći. Okusi se prožmu, a smjesa se stegne pa se lakše oblikuje.',
            'Ruke namoči hladnom vodom i od smjese oblikuj valjke debljine prsta i duge 6 do 8 cm, po oko 25 g. Od ove količine dobiješ oko 40 ćevapa, po deset za svakoga. Složi ih na pladanj tako da se ne dodiruju i vrati u hladnjak dok se roštilj ne zagrije.',
            'Roštilj ili plotnu dobro zagrij i rešetku lagano naulji. Ćevape peci na jakoj vatri 8 do 10 minuta i okreni ih tek kad se sami odvajaju od rešetke, pa još nekoliko puta. Gotovi su kad su izvana tamnosmeđi, a u sredini više nisu ružičasti (71 °C).',
            'Lepinje prereži, kratko ih zagrij na roštilju i namoči u sok od pečenja koji ostane na pladnju. Crveni luk nasjeckaj sitno.',
            'U svaku lepinju stavi deset ćevapa, žlicu kajmaka i luk, a ajvar poslužuj sa strane. Za druge količine i mješavine mesa (junetina i janjetina, samo junetina) sve izračunaj u kalkulatoru za ćevape na kulinar.app/kalkulatori/cevapi.',
        ];

        $kada = Carbon::parse('2026-12-08 09:00:00');
        DB::table('posts')->insert([
            'user_id' => $userId,
            'title' => 'Domaći ćevapi od junetine i svinjetine',
            'slug' => self::SLUG,
            'excerpt' => 'Sočni domaći ćevapi od junetine i svinjetine, sa sodom bikarbonom i gaziranom vodom, odmoreni preko noći i pečeni na jakom žaru. Poslužuju se u lepinji s lukom, kajmakom i ajvarom.',
            'servings' => 4,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'image' => self::slika('cevapi-domaci.jpg', 'posts/recept-cevapi-domaci.jpg'),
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
