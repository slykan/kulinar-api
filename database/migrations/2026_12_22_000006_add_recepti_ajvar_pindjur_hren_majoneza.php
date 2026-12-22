<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 22.12.2026.: domaći ajvar, pinđur, domaći hren i domaća majoneza (uredništvo, vlastiti tekst). Slike s Commonsa (izvor u config/slike.php).
 * Zimnica/namaz: nutritivne vrijednosti na 100 g, nije obrok. Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private function recepti(): array
    {
        return [
            [
                'slug' => 'domaci-ajvar',
                'title' => 'Domaći ajvar',
                'slika' => 'ajvar',
                'excerpt' => 'Pečene crvene paprike i patlidžan, polako kuhani na ulju dok ne postanu gust, slatkast namaz. Jesenska zimnica koja traje cijelu zimu, uz meso s roštilja, sir i kruh.',
                'servings' => 10,
                'kcal' => 130, 'b' => 2, 'uh' => 9, 'm' => 10,
                'sastojci' => [
                    ['5', 'kg', 'crvenih mesnatih paprika (babure ili roge)'],
                    ['1', 'kg', 'patlidžana'],
                    ['250', 'ml', 'suncokretovog ulja'],
                    ['4', 'režnja', 'češnjaka (po želji)'],
                    ['1', 'kom', 'ljute papričice (po želji)'],
                    ['3', 'žlice', 'vinskog octa'],
                    ['1', 'žlica', 'šećera'],
                    ['2', 'žlice', 'soli (i po ukusu)'],
                ],
                'koraci' => [
                    'Paprike i patlidžane operi i dobro osuši. Peci ih cijele na roštilju, na ploči štednjaka ili u pećnici na 230 °C, okrećući ih, dok kožica posvuda ne pocrni i ne odvoji se od mesa. Patlidžanu treba malo dulje, dok potpuno ne omekša.',
                    'Pečene paprike odmah stavi u lonac ili najlonsku vrećicu i pokrij. Neka odstoje 15 do 20 minuta: para će odvojiti kožicu pa se lakše gule.',
                    'Paprikama oguli kožicu, makni peteljke i sjemenke. Ne ispiri ih pod vodom, jer se tako gubi aroma pečenja. Patlidžan prepolovi i žlicom izvadi meso, a koru baci.',
                    'Ostavi paprike da se ocijede u cjedilu barem sat vremena, ili preko noći u hladnjaku. Što manje vode ostane, ajvar se brže ukuha i bolje drži.',
                    'Paprike i patlidžan samelji na stroju za meso (srednja rešetka) ili ih sitno nasjeckaj nožem. Štapni mikser ne koristi, jer od ajvara napravi kašu.',
                    'U širokom loncu debelog dna zagrij trećinu ulja, dodaj samljevenu smjesu i kuhaj na srednje jakoj vatri uz stalno miješanje drvenom kuhačom. Ostatak ulja dolijevaj postupno, kad smjesa upije prethodni dio.',
                    'Kuhaj 1,5 do 2 sata, dok ajvar ne postane gust, sjajan i dok kuhača povučena po dnu ne ostavlja trag koji se sporo zatvara. Pred kraj dodaj sol, šećer, ocat, protisnuti češnjak i sitno sjeckanu ljutu papričicu, pa kuhaj još 10 minuta.',
                    'Vruć ajvar rasporedi u čiste, ugrijane staklenke, do 1 cm ispod ruba. Po vrhu nalij tanak sloj ulja, čvrsto zatvori i okreni staklenke naopako. Pokrij ih dekom i ostavi da se polako ohlade do sutra.',
                    'Savjet: čuvaj ga na tamnom i hladnom mjestu. Otvorenu staklenku drži u hladnjaku i potroši u dva tjedna. Ako voliš ljući ajvar, ostavi sjemenke ljute papričice.',
                ],
            ],
            [
                'slug' => 'pindjur',
                'title' => 'Pinđur',
                'slika' => 'pindjur',
                'excerpt' => 'Pečene paprike, rajčica i češnjak kratko pirjani na ulju u sočan, krupniji namaz. Brži rođak ajvara: gotov je za sat vremena, za odmah ili za zimnicu.',
                'servings' => 8,
                'kcal' => 100, 'b' => 1, 'uh' => 7, 'm' => 7,
                'sastojci' => [
                    ['2', 'kg', 'crvenih paprika (babure)'],
                    ['1', 'kg', 'zrelih rajčica'],
                    ['1', 'kom', 'patlidžana (oko 400 g, po želji)'],
                    ['5', 'režnjeva', 'češnjaka'],
                    ['1', 'kom', 'ljute papričice (po želji)'],
                    ['100', 'ml', 'suncokretovog ili maslinovog ulja'],
                    ['1', 'žlica', 'vinskog octa'],
                    ['1', 'žličica', 'šećera'],
                    ['2', 'žličice', 'soli (i po ukusu)'],
                    ['1', 'vezica', 'peršina'],
                ],
                'koraci' => [
                    'Paprike i patlidžan ispeci kao za ajvar, na roštilju ili u pećnici na 230 °C, dok kožica ne pocrni. Stavi ih u poklopljenu posudu na 15 minuta, oguli i očisti od peteljki i sjemenki.',
                    'Rajčicama zareži kožicu u obliku križa, uroni ih na pola minute u kipuću vodu, pa ih ohladi u hladnoj vodi i oguli. Izreži ih na kockice.',
                    'Paprike i patlidžan sitno nasjeckaj nožem. Pinđur treba ostati malo krupniji od ajvara, s vidljivim komadićima povrća.',
                    'U širokoj tavi ili loncu zagrij ulje, dodaj rajčicu i kuhaj 10 minuta, dok ne pusti sok i malo se ne zgusne.',
                    'Dodaj paprike, patlidžan i sitno sjeckanu ljutu papričicu. Kuhaj na laganoj vatri 30 do 40 minuta, povremeno miješajući, dok tekućina ne ispari i pinđur ne postane gust i sjajan.',
                    'Pred kraj dodaj protisnuti češnjak, sol, šećer i ocat, promiješaj i kuhaj još 5 minuta. Makni s vatre i umiješaj sitno sjeckani peršin.',
                    'Poslužuj ohlađen uz kruh, sir, jaja ili meso s roštilja. U hladnjaku, u zatvorenoj posudi, drži se do tjedan dana.',
                    'Savjet: za zimnicu ga vrućeg rasporedi u ugrijane staklenke, po vrhu nalij malo ulja, zatvori i steriliziraj 20 minuta u loncu s vrućom vodom. Peršin tada izostavi.',
                ],
            ],
            [
                'slug' => 'domaci-hren',
                'title' => 'Domaći hren',
                'slika' => 'hren',
                'excerpt' => 'Svježe naribani korijen hrena u blagom octu, u staklenkama za cijelu godinu. Oštar i mirisan, uz kuhanu šunku, kobasice, govedinu iz juhe i hladne narezke.',
                'servings' => 10,
                'kcal' => 55, 'b' => 1, 'uh' => 11, 'm' => 0,
                'sastojci' => [
                    ['500', 'g', 'svježeg korijena hrena'],
                    ['150', 'ml', 'jabučnog ili vinskog octa'],
                    ['100', 'ml', 'vode'],
                    ['1', 'žlica', 'šećera'],
                    ['1', 'žličica', 'soli'],
                    ['1', 'žlica', 'limunovog soka'],
                ],
                'koraci' => [
                    'U loncu zakuhaj ocat, vodu, šećer i sol, promiješaj da se otope pa ostavi da se ohladi.',
                    'Korijen hrena dobro izribaj četkom pod vodom, oguli ga gulilicom i odreži tamne i drvenaste dijelove. Oguljene komade odmah stavi u hladnu vodu s limunovim sokom da ne potamne.',
                    'Hren naribaj na sitno ribež ili ga samelji u multipraktiku. Radi uz otvoren prozor ili vani: para hrena jako peče oči i nos. Najlakše je kad se multipraktik ne otvara dok se hren ne nasjecka do kraja.',
                    'Naribani hren odmah prelij ohlađenim octom i dobro promiješaj. Ocat zaustavlja oštrinu na najjačoj točki: što ga ranije dodaš, hren je blaži, a što kasnije, to je ljući.',
                    'Rasporedi ga u čiste staklenke, utisni žlicom da nema zraka i da tekućina prekrije hren. Zatvori i spremi u hladnjak.',
                    'U hladnjaku se drži nekoliko mjeseci. Otvorenu staklenku uvijek dobro zatvori, jer hren na zraku brzo gubi oštrinu.',
                    'Savjet: za blagi umak pomiješaj žlicu hrena s dvije žlice kiselog vrhnja ili šlaga i prstohvatom soli, pa poslužuj uz kuhanu govedinu i šunku.',
                ],
            ],
            [
                'slug' => 'domaca-majoneza',
                'title' => 'Domaća majoneza',
                'slika' => 'majoneza',
                'excerpt' => 'Gusta, kremasta majoneza od žumanjaka, ulja, senfa i limuna, gotova za pet minuta štapnim mikserom ili za deset pjenjačom. Za francusku salatu, sendviče i pečeni krumpir.',
                'servings' => 8,
                'kcal' => 680, 'b' => 2, 'uh' => 1, 'm' => 75,
                'sastojci' => [
                    ['2', 'kom', 'žumanjka (svježa jaja, sobne temperature)'],
                    ['250', 'ml', 'suncokretovog ulja'],
                    ['1', 'žličica', 'senfa'],
                    ['1', 'žlica', 'limunovog soka (ili vinskog octa)'],
                    ['0,5', 'žličice', 'soli'],
                    ['1', 'prstohvat', 'šećera'],
                ],
                'koraci' => [
                    'Jaja i ulje izvadi iz hladnjaka barem pola sata ranije. Sastojci iste, sobne temperature lakše se povežu i majoneza se ne razdvaja.',
                    'Štapnim mikserom (najbrže): u visoku, usku posudu stavi žumanjke, senf, limunov sok, sol i šećer, a na vrh nalij svo ulje. Spusti mikser na dno, uključi ga i drži mirno 10 do 15 sekundi, dok se pri dnu ne stvori bijela krema. Zatim ga polako podiži prema vrhu da povuče ostatak ulja.',
                    'Pjenjačom: u zdjeli umuti žumanjke sa senfom i soli. Ulje dodaj kap po kap uz stalno miješanje. Kad se smjesa zgusne i posvijetli, ulje možeš dolijevati tankim mlazom.',
                    'Na kraju umiješaj limunov sok, probaj i po potrebi dodaj soli ili limuna. Ako je pregusta, umiješaj žličicu tople vode.',
                    'Ako se majoneza razdvoji i postane rijetka, ne bacaj je: u čistu zdjelu stavi novi žumanjak i u njega pjenjačom, žlicu po žlicu, umiješaj razdvojenu smjesu.',
                    'Spremi je u zatvorenu posudu u hladnjak i potroši u dva do tri dana.',
                    'Savjet: budući da su jaja sirova, koristi samo svježa jaja provjerenog porijekla ili pasterizirane žumanjke. Domaću majonezu s presnim jajima ne daj maloj djeci, trudnicama ni starijima.',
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

        $kada = Carbon::parse('2026-12-22 15:00:00');
        foreach ($this->recepti() as $i => $r) {
            if (DB::table('posts')->where('slug', $r['slug'])->exists()) {
                continue;
            }
            $vrijeme = $kada->copy()->addMinutes($i);
            DB::table('posts')->insert([
                'user_id' => $userId,
                'title' => $r['title'],
                'slug' => $r['slug'],
                'excerpt' => $r['excerpt'],
                'servings' => $r['servings'],
                'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $r['sastojci']), JSON_UNESCAPED_UNICODE),
                'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $r['koraci'], array_keys($r['koraci']))),
                'image' => null,
                'kcal' => $r['kcal'],
                'bjelancevine' => $r['b'],
                'ugljikohidrati' => $r['uh'],
                'masti' => $r['m'],
                'obrok' => false,
                'zdravo' => false,
                'nutri_po' => '100g',
                'published' => true,
                'published_at' => $vrijeme,
                'created_at' => $vrijeme,
                'updated_at' => $vrijeme,
            ]);

            $izvor = database_path('data/recepti/'.$r['slika'].'.jpg');
            if (is_file($izvor)) {
                $slika = 'posts/recept-'.$r['slug'].'.jpg';
                Storage::disk('public')->put($slika, file_get_contents($izvor));
                DB::table('posts')->where('slug', $r['slug'])->update(['image' => $slika]);
            }
        }
    }

    public function down(): void
    {
        DB::table('posts')->whereIn('slug', ['domaci-ajvar', 'pindjur', 'domaci-hren', 'domaca-majoneza'])->delete();
    }
};
