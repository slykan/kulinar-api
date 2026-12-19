<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 19.12.2026.: 5 brzih večera ispod 500 kcal (jedna porcija), s izračunatim kcal, bjelančevinama, UH i mastima.
 * Uredništvo, slike s Commonsa (izvori u config/slike.php). Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private function recepti(): array
    {
        return [
            [
                'slug' => 'tortilja-s-piletinom-i-umakom-od-jogurta',
                'title' => 'Tortilja s piletinom i umakom od jogurta',
                'slika' => 'tortilja-s-piletinom.jpg',
                'nutri' => [470, 47, 39, 14],
                'excerpt' => 'Brza večera za 10 minuta: integralna tortilja s piletinom iz tave, svježim povrćem i umakom od grčkog jogurta s češnjakom. Oko 470 kcal i čak 47 g bjelančevina po porciji, pa je dobar izbor za mršavljenje i nakon treninga.',
                'sastojci' => [
                    ['130', 'g', 'pilećih prsa'],
                    ['1', 'kom', 'integralna tortilja (oko 60 g)'],
                    ['100', 'g', 'grčkog jogurta s 0 % masti'],
                    ['60', 'g', 'rajčice'],
                    ['60', 'g', 'krastavca'],
                    ['1', 'šaka', 'zelene salate'],
                    ['1', 'žličica', 'maslinova ulja'],
                    ['1', 'češanj', 'češnjaka (ili prstohvat češnjaka u prahu)'],
                    ['', '', 'sol, papar i malo slatke paprike'],
                ],
                'koraci' => [
                    'Pileća prsa nareži na tanke trake, posoli, popapri i pospi s malo slatke paprike.',
                    'Zagrij tavu sa žličicom maslinova ulja i peci piletinu na srednje jakoj vatri 6 do 8 minuta, uz povremeno okretanje, dok trake ne porumene i ne budu pečene iznutra.',
                    'Za umak grčki jogurt izmiješaj s prstohvatom soli i sitno nasjeckanim ili protisnutim češnjakom.',
                    'Rajčicu i krastavac nareži na tanke ploške ili štapiće, a salatu natrgaj.',
                    'Tortilju zagrij u suhoj tavi oko 30 sekundi sa svake strane da postane mekana i savitljiva.',
                    'Premaži je umakom od jogurta, složi salatu, povrće i piletinu, presavij donji rub i čvrsto zamotaj. Poslužuj odmah, a ako je nosiš na posao, zamotaj je u papir za pečenje.',
                ],
            ],
            [
                'slug' => 'salata-od-krumpira-s-tunom-i-jajetom',
                'title' => 'Salata od krumpira s tunom i jajetom',
                'slika' => 'salata-krumpir-tuna-jaje.jpg',
                'nutri' => [490, 44, 50, 12],
                'excerpt' => 'Sita i lagana salata za večeru ili posao: kuhani krumpir, tuna u vlastitom soku, jaje, rajčica i crveni luk s malo maslinova ulja i octa. Gotova za 20 minuta, oko 490 kcal i 44 g bjelančevina po porciji.',
                'sastojci' => [
                    ['250', 'g', 'krumpira'],
                    ['1', 'konzerva', 'tune u vlastitom soku (oko 120 g ocijeđene)'],
                    ['1', 'kom', 'jaje'],
                    ['100', 'g', 'rajčice ili cherry rajčica'],
                    ['30', 'g', 'crvenog luka'],
                    ['1', 'žličica', 'maslinova ulja'],
                    ['1', 'žlica', 'jabučnog octa ili limunova soka'],
                    ['', '', 'sol, papar i malo svježeg peršina'],
                ],
                'koraci' => [
                    'Krumpir oguli, nareži na kocke od oko 2 cm i kuhaj u posoljenoj vodi 12 do 15 minuta, dok ne omekša, ali da se ne raspada.',
                    'Za to vrijeme jaje kuhaj 9 do 10 minuta, prelij hladnom vodom, oguli i nareži na četvrtine.',
                    'Tunu dobro ocijedi i razdvoji vilicom na veće komade. Rajčicu nareži na kockice ili prepolovi cherry rajčice, a crveni luk nareži na tanke polumjesece.',
                    'Krumpir ocijedi i ostavi nekoliko minuta da se malo ohladi, tako se neće raspasti pri miješanju.',
                    'U zdjeli pomiješaj krumpir, tunu, rajčicu i luk, prelij maslinovim uljem i octom, posoli, popapri i lagano promiješaj.',
                    'Na vrh složi jaje i pospi nasjeckanim peršinom. Salata je dobra topla i hladna, a u hladnjaku se drži do sutradan.',
                ],
            ],
            [
                'slug' => 'piletina-s-rizom-i-povrcem-iz-tave',
                'title' => 'Piletina s rižom i povrćem iz tave',
                'slika' => 'piletina-riza-povrce.jpg',
                'nutri' => [470, 38, 55, 9],
                'excerpt' => 'Piletina s povrćem iz tave na azijski način, sa sojinim umakom i češnjakom, uz rižu. Smrznuto povrće za wok skraćuje pripremu na 20 minuta, a porcija ima oko 470 kcal i 38 g bjelančevina.',
                'sastojci' => [
                    ['130', 'g', 'pilećih prsa'],
                    ['50', 'g', 'riže (nekuhane)'],
                    ['200', 'g', 'smrznutog povrća za wok'],
                    ['1', 'žlica', 'sojinog umaka'],
                    ['1', 'žličica', 'maslinova ili repičina ulja'],
                    ['1', 'češanj', 'češnjaka'],
                    ['', '', 'sol, papar, po želji malo svježeg đumbira i sezama'],
                ],
                'koraci' => [
                    'Rižu kuhaj prema uputama na pakiranju, obično oko 15 minuta, u posoljenoj vodi.',
                    'Za to vrijeme piletinu nareži na kockice, lagano posoli i popapri. Češnjak nasjeckaj.',
                    'Zagrij tavu ili wok sa žličicom ulja na jakoj vatri i peci piletinu oko 5 minuta, dok sa svih strana ne porumeni.',
                    'Dodaj češnjak i smrznuto povrće (ne treba ga odmrzavati) i prži još 6 do 7 minuta uz stalno miješanje, dok povrće ne omekša, a ostane hrskavo.',
                    'Ulij sojin umak, dodaj kuhanu rižu i sve miješaj još minutu da se riža zagrije i upije umak. Sojin umak je slan, pa sol dodaj tek na kraju, po potrebi.',
                    'Poslužuj toplo, po želji posuto sezamom. Ista količina lako se udvostruči za dvije porcije ili za ručak sutradan.',
                ],
            ],
            [
                'slug' => 'integralna-tjestenina-bolonjez',
                'title' => 'Integralna tjestenina bolonjez',
                'slika' => 'integralna-tjestenina-bolonjez.jpg',
                'nutri' => [490, 35, 57, 15],
                'excerpt' => 'Lakša verzija omiljene tjestenine s umakom od mesa: integralna tjestenina, posna juneća mljevena i pasirana rajčica, bez ulja, s malo parmezana. Gotova za 15 minuta, oko 490 kcal i 35 g bjelančevina po porciji.',
                'sastojci' => [
                    ['60', 'g', 'integralne tjestenine (penne ili špageti)'],
                    ['100', 'g', 'junećeg mljevenog mesa s 10 % masti'],
                    ['150', 'g', 'pasirane rajčice'],
                    ['30', 'g', 'crvenog luka'],
                    ['1', 'češanj', 'češnjaka'],
                    ['10', 'g', 'naribanog parmezana'],
                    ['', '', 'sol, papar, origano i svježi bosiljak'],
                ],
                'koraci' => [
                    'Tjesteninu kuhaj u posoljenoj vodi prema uputama na pakiranju, obično 10 do 12 minuta.',
                    'Za to vrijeme luk i češnjak sitno nasjeckaj i pirjaj u suhoj tavi s neprianjajućim dnom oko 2 minute. Ako se počnu lijepiti, dodaj žlicu vode.',
                    'Dodaj mljeveno meso, razbij ga kuhačom i prži 5 do 6 minuta, dok ne promijeni boju. Juneće meso s 10 % masti pusti dovoljno masnoće pa ulje nije potrebno.',
                    'Ulij pasiranu rajčicu, dodaj sol, papar i origano i kuhaj na laganoj vatri 5 minuta, dok se umak malo ne zgusne.',
                    'Tjesteninu ocijedi i umiješaj u umak.',
                    'Poslužuj posuto parmezanom i listićima bosiljka. Umak se može skuhati i u većoj količini, pa se čuva u hladnjaku 3 dana ili zamrznut do 3 mjeseca.',
                ],
            ],
            [
                'slug' => 'oslic-s-krumpirom-i-salatom-od-kupusa',
                'title' => 'Oslić s krumpirom i salatom od kupusa',
                'slika' => 'oslic-krumpir-kupus.jpg',
                'nutri' => [470, 42, 44, 13],
                'excerpt' => 'Lagana riblja večera: file oslića pečen u tavi s limunom i češnjakom, kuhani krumpir s peršinom i svježa salata od kupusa. Za 20 minuta, oko 470 kcal i 42 g bjelančevina po porciji.',
                'sastojci' => [
                    ['200', 'g', 'fileta oslića'],
                    ['200', 'g', 'krumpira'],
                    ['150', 'g', 'bijelog kupusa'],
                    ['2', 'žličice', 'maslinova ulja'],
                    ['½', 'kom', 'limuna'],
                    ['1', 'češanj', 'češnjaka'],
                    ['', '', 'sol, papar i svježi peršin'],
                ],
                'koraci' => [
                    'Krumpir oguli, nareži na kocke i kuhaj u posoljenoj vodi 12 do 15 minuta, dok ne omekša.',
                    'Kupus nareži na tanke rezance ili naribaj, posoli i dobro izgnječi rukama, pa ostavi da odstoji dok pripremaš ribu.',
                    'File oslića posuši kuhinjskim papirom, posoli, popapri i pokapaj s malo limunova soka.',
                    'Zagrij tavu sa žličicom maslinova ulja i peci oslić 3 do 4 minute sa svake strane, dok ne bude bijel i lako se ne razdvaja na listiće. Zadnju minutu dodaj protisnuti češnjak.',
                    'Kupus začini drugom žličicom maslinova ulja, limunovim sokom i paprom.',
                    'Krumpir ocijedi i pospi nasjeckanim peršinom. Poslužuj oslić uz krumpir i salatu od kupusa, s kriškom limuna.',
                ],
            ],
        ];
    }

    public function up(): void
    {
        $userId = DB::table('users')->where('email', self::EMAIL)->value('id');
        if (! $userId) {
            return;
        }

        $kada = Carbon::parse('2026-12-19 21:00:00');
        foreach ($this->recepti() as $i => $r) {
            if (DB::table('posts')->where('slug', $r['slug'])->exists()) {
                continue;
            }
            $t = $kada->copy()->addMinutes($i * 5);
            [$kcal, $b, $uh, $m] = $r['nutri'];
            DB::table('posts')->insert([
                'user_id' => $userId,
                'title' => $r['title'],
                'slug' => $r['slug'],
                'excerpt' => $r['excerpt'],
                'servings' => 1,
                'kcal' => $kcal,
                'bjelancevine' => $b,
                'ugljikohidrati' => $uh,
                'masti' => $m,
                'obrok' => true,
                'zdravo' => true,
                'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $r['sastojci']), JSON_UNESCAPED_UNICODE),
                'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $r['koraci'], array_keys($r['koraci']))),
                'image' => null,
                'published' => true,
                'published_at' => $t,
                'created_at' => $t,
                'updated_at' => $t,
            ]);

            $izvor = database_path('data/recepti/'.$r['slika']);
            if (is_file($izvor)) {
                $cilj = 'posts/recept-'.$r['slika'];
                Storage::disk('public')->put($cilj, file_get_contents($izvor));
                DB::table('posts')->where('slug', $r['slug'])->update(['image' => $cilj]);
            }
        }
    }

    public function down(): void
    {
        DB::table('posts')->whereIn('slug', array_column($this->recepti(), 'slug'))->delete();
    }
};
