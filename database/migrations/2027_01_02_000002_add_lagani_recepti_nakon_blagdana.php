<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 02.01.2027.: tri lagana „detox” recepta nakon blagdana (uredništvo): zeleni smoothie, juha od povrća s đumbirom, salata od cikle.
 * Bez tvrdnji o čišćenju organizma: tekst kaže da je riječ o laganim obrocima s puno vode, povrća i vlakana.
 * Slike s Wikimedia Commonsa (atribucija u config/slike.php). Nutritivne vrijednosti po porciji, okvirno. Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private function recepti(): array
    {
        return [
            [
                'slug' => 'zeleni-detox-smoothie-spinat-jabuka-dumbir',
                'title' => 'Zeleni detox smoothie sa špinatom, jabukom i đumbirom',
                'slika' => 'zeleni-smoothie.jpg',
                'porcija' => 2,
                'nutri' => [110, 2, 26, 1],
                'obrok' => false,
                'excerpt' => 'Osvježavajući zeleni smoothie od špinata, jabuke, banane, krastavca, limuna i đumbira, gotov za pet minuta. Dobar je za jutro nakon blagdana i novogodišnje noći: puno tekućine, voća i povrća, a samo oko 110 kcal po čaši. Riječ „detox” ovdje znači lagan napitak, jer organizam čiste jetra i bubrezi, a njima najviše pomažu voda, povrće i odmor od alkohola.',
                'sastojci' => [
                    ['2', 'šake', 'svježeg mladog špinata (oko 60 g)'],
                    ['1', 'kom', 'jabuke'],
                    ['1', 'kom', 'zrele banane'],
                    ['1/2', 'kom', 'krastavca'],
                    ['1/2', 'kom', 'limuna (sok)'],
                    ['1', 'cm', 'svježeg đumbira'],
                    ['300', 'ml', 'hladne vode'],
                    ['', '', 'nekoliko kockica leda (po želji)'],
                ],
                'koraci' => [
                    'Špinat dobro operi i ocijedi. Jabuci izvadi sjemenke i nareži je na komade, a ljusku ostavi jer u njoj ima najviše vlakana.',
                    'Bananu oguli i nareži. Krastavac operi i nareži na kolutove, a đumbir oguli žličicom i sitno nasjeckaj.',
                    'U blender prvo ulij vodu i limunov sok, zatim dodaj špinat, pa jabuku, bananu, krastavac i đumbir. Kad je tekućina na dnu, blender lakše samelje lišće.',
                    'Miksaj oko minutu, dok smoothie ne postane potpuno gladak. Ako je pregust, dolij još malo vode, a za hladniji napitak dodaj nekoliko kockica leda i kratko promiksaj.',
                    'Izlij u dvije čaše i popij odmah, dok je svjež. Ako voliš slađe, dodaj još pola banane umjesto šećera ili meda.',
                ],
            ],
            [
                'slug' => 'detox-juha-od-povrca-s-dumbirom-i-kurkumom',
                'title' => 'Detox juha od povrća s đumbirom i kurkumom',
                'slika' => 'juha-od-povrca-s-dumbirom.jpg',
                'porcija' => 4,
                'nutri' => [160, 5, 26, 4],
                'obrok' => true,
                'excerpt' => 'Lagana domaća juha od mrkve, celera, krumpira, graška i rajčice, začinjena đumbirom i kurkumom. Topla, sita i sa samo 160 kcal po tanjuru, prava je stvar za prve dane nakon blagdanskog jela i novogodišnjeg slavlja. „Detox” ovdje znači lagan obrok s puno tekućine i povrća, a ne čudotvorno čišćenje: to organizam radi sam.',
                'sastojci' => [
                    ['1', 'kom', 'luka'],
                    ['2', 'kom', 'mrkve'],
                    ['2', 'stabljike', 'celera'],
                    ['2', 'kom', 'krumpira srednje veličine'],
                    ['100', 'g', 'graška (svježeg ili smrznutog)'],
                    ['400', 'g', 'pelata (rajčice iz konzerve)'],
                    ['2', 'češnja', 'češnjaka'],
                    ['2', 'cm', 'svježeg đumbira'],
                    ['1', 'žličica', 'kurkume'],
                    ['1', 'l', 'temeljca od povrća ili vode'],
                    ['1', 'žlica', 'maslinova ulja'],
                    ['', '', 'sol, papar i svježi peršin'],
                ],
                'koraci' => [
                    'Luk sitno nasjeckaj, mrkvu nareži na kolutove, celer na tanke ploške, a krumpir na kockice. Češnjak i oguljeni đumbir sitno nasjeckaj ili naribaj.',
                    'U većem loncu zagrij maslinovo ulje i na srednjoj vatri pirjaj luk 3 do 4 minute, dok ne omekša. Dodaj češnjak, đumbir i kurkumu i miješaj još pola minute, samo da zamirišu.',
                    'Dodaj mrkvu, celer i krumpir, promiješaj pa ulij pelate i temeljac. Pelate u loncu malo zgnječi kuhačom.',
                    'Pusti da zavrije, smanji vatru, djelomično poklopi i kuhaj oko 20 minuta, dok krumpir i mrkva ne omekšaju.',
                    'Dodaj grašak i kuhaj još 5 minuta. Posoli i popapri po ukusu. S temeljcem iz kocke soli oprezno, jer je on već slan.',
                    'Poslužuj vruće, posuto sjeckanim peršinom. Juha se u hladnjaku drži 3 dana, a podgrijana je jednako dobra.',
                ],
            ],
            [
                'slug' => 'salata-od-cikle-s-mrkvom-i-persinom',
                'title' => 'Salata od cikle s mrkvom i peršinom',
                'slika' => 'salata-od-cikle.jpg',
                'porcija' => 4,
                'nutri' => [145, 3, 19, 7],
                'obrok' => false,
                'excerpt' => 'Sočna salata od kuhane cikle, mrkve i kukuruza šećerca s peršinom, maslinovim uljem i jabučnim octom. Lagan prilog uz ribu ili meso i osvježenje nakon teške blagdanske hrane, s puno vlakana i samo oko 145 kcal po porciji. Salata je lagana, ali ne „čisti” organizam: to rade jetra i bubrezi, kojima najviše pomažu voda, povrće i manje alkohola.',
                'sastojci' => [
                    ['4', 'kom', 'cikle srednje veličine (oko 500 g), kuhane'],
                    ['1', 'kom', 'mrkve'],
                    ['100', 'g', 'kukuruza šećerca (iz konzerve, ocijeđenog)'],
                    ['1', 'manja vezica', 'svježeg peršina'],
                    ['1', 'češanj', 'češnjaka (po želji)'],
                    ['2', 'žlice', 'maslinova ulja'],
                    ['2', 'žlice', 'jabučnog octa ili soka od limuna'],
                    ['', '', 'sol i papar'],
                ],
                'koraci' => [
                    'Ako ciklu kuhaš kod kuće, operi je, ne guli i ne reži joj korijen, da ne izgubi boju. Kuhaj je u posoljenoj vodi 40 do 60 minuta, dok nož lako ne uđe do sredine, pa je ohladi i oguli. Možeš uzeti i već kuhanu ciklu iz vakuumskog pakiranja.',
                    'Ciklu nareži na kockice ili tanke kriške. Mrkvu oguli i nareži na sitne kockice, pa je kuhaj 3 do 4 minute da malo omekša i ocijedi.',
                    'Peršin sitno nasjeckaj, a češnjak, ako ga stavljaš, protisni ili sitno nasjeckaj.',
                    'U zdjeli izmiješaj maslinovo ulje, ocat ili limunov sok, češnjak, sol i papar. Dodaj ciklu, mrkvu, kukuruz i peršin i lagano promiješaj.',
                    'Ostavi salatu u hladnjaku barem pola sata da se okusi povežu. Cikla boji sve oko sebe, pa je miješaj žlicom, a ne rukama.',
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

        $kada = Carbon::parse('2027-01-02 21:00:00');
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
                'servings' => $r['porcija'],
                'kcal' => $kcal,
                'bjelancevine' => $b,
                'ugljikohidrati' => $uh,
                'masti' => $m,
                'obrok' => $r['obrok'],
                'zdravo' => true,
                'nutri_po' => 'porcija',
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
