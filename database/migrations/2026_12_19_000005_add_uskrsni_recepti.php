<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 19.12.2026.: 5 uskrsnih recepata objavljenih unaprijed (da ih Google indeksira prije sezone):
 * pinca, kuhana šunka s hrenom, jaja bojana ljuskom luka, janjetina u pećnici, hren s jabukom.
 * Uredništvo, slike s Commonsa (izvori u config/slike.php). Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private function recepti(): array
    {
        return [
            [
                'slug' => 'uskrsna-pinca',
                'title' => 'Uskrsna pinca',
                'slika' => 'uskrsna-pinca.jpg',
                'servings' => 12,
                'excerpt' => 'Mekana i mirisna uskrsna pinca s limunovom i narančinom koricom, rumom i puno žumanjaka. Tijesto se diže dva puta, a prije pečenja se škarama zareže tradicionalni križ. Od ove količine dobiju se dvije pince za uskrsni doručak i blagoslov jela.',
                'sastojci' => [
                    ['1', 'kg', 'glatkog brašna (T-550)'],
                    ['42', 'g', 'svježeg kvasca (1 kocka)'],
                    ['250', 'ml', 'mlakog mlijeka'],
                    ['200', 'g', 'šećera'],
                    ['150', 'g', 'omekšalog maslaca'],
                    ['5', 'kom', 'žumanjaka'],
                    ['1', 'kom', 'jaje'],
                    ['1', 'vrećica', 'vanilin šećera'],
                    ['1', 'kom', 'naribana korica limuna'],
                    ['1', 'kom', 'naribana korica naranče'],
                    ['30', 'ml', 'ruma'],
                    ['1', 'žličica', 'soli'],
                    ['1', 'kom', 'žumanjak za premaz (razmućen s 1 žlicom mlijeka)'],
                    ['2', 'žlice', 'krupnog šećera za posipanje (po želji)'],
                ],
                'koraci' => [
                    'Kvasac razmrvi u pola mlakog mlijeka, dodaj žličicu šećera i dvije žlice brašna i promiješaj. Ostavi na toplom 10 minuta, dok se kvasac ne zapjeni.',
                    'Žumanjke i jaje izmiješaj s ostatkom šećera, vanilin šećerom, koricama limuna i naranče i rumom. Svi sastojci neka budu sobne temperature, inače se tijesto teško diže.',
                    'U veliku zdjelu prosij brašno, dodaj sol, nadignuti kvasac, smjesu od jaja i ostatak mlijeka. Mijesi rukom ili mikserom s kukama 10 minuta, a zatim postupno umijesi omekšali maslac. Mijesi još 5 do 10 minuta, dok tijesto ne bude glatko, sjajno i ne odvaja se od zdjele. Tijesto je mekano i malo ljepljivo, ne dodaji previše brašna.',
                    'Zdjelu pokrij krpom i ostavi tijesto na toplom mjestu bez propuha oko 2 sata, dok se ne udvostruči.',
                    'Nadignuto tijesto premijesi, podijeli na dva dijela i oblikuj dvije okrugle kugle tako da rubove podvlačiš prema dolje. Složi ih na lim obložen papirom za pečenje s dovoljno razmaka i ostavi da se dižu još sat vremena.',
                    'Pećnicu zagrij na 170 °C, gornji i donji grijač. Žumanjak razmuti s mlijekom i premaži pince. Oštrim škarama u sredini svake pince napravi tri reza u obliku zvijezde, oko 3 cm duboka, i po želji pospi krupnim šećerom.',
                    'Peci 35 do 40 minuta. Ako pince prebrzo tamne, nakon 20 minuta ih prekrij papirom za pečenje. Pečene su kad su zlatnosmeđe, a kad ih kucneš odozdo zvuče šuplje.',
                    'Ohladi ih na rešetki prije rezanja. Uz pincu na uskrsnom stolu idu kuhana šunka, hren, mladi luk i pisanice. Dobro zamotana u krpu ostaje mekana dva do tri dana.',
                ],
            ],
            [
                'slug' => 'kuhana-sunka-s-hrenom',
                'title' => 'Kuhana šunka s hrenom za Uskrs',
                'slika' => 'kuhana-sunka-s-hrenom.jpg',
                'servings' => 10,
                'excerpt' => 'Kako skuhati dimljenu šunku da ostane sočna i ne bude preslana: namakanje preko noći, lagano kuhanje bez ključanja i hlađenje u vodi u kojoj se kuhala. Uz hren, jaja, mladi luk i pincu čini klasični uskrsni doručak, a voda od šunke ostaje za juhu i kuhanje jaja.',
                'sastojci' => [
                    ['2,5', 'kg', 'dimljene šunke s kosti (ili 2 kg bez kosti)'],
                    ['2', 'kom', 'lovorova lista'],
                    ['10', 'zrna', 'crnog papra'],
                    ['1', 'kom', 'glavica luka'],
                    ['2', 'kom', 'mrkve'],
                    ['3', 'češnja', 'češnjaka'],
                    ['', '', 'hren s jabukom ili svježe naribani hren, za posluživanje'],
                ],
                'koraci' => [
                    'Večer prije šunku operi pod mlakom vodom i stavi u veliki lonac s hladnom vodom da se namače preko noći. Tako izvuče višak soli. Ako je šunka blago dimljena i nije jako slana, dovoljno je 2 do 3 sata namakanja.',
                    'Ujutro vodu baci, šunku stavi u čisti lonac i prelij svježom hladnom vodom tako da bude potpuno pokrivena. Dodaj lovor, papar, neoguljen luk prerezan na pola, mrkve i češnjak.',
                    'Zagrij na jakoj vatri do vrenja, skini pjenu, a zatim smanji vatru toliko da se voda jedva miče. Šunka se ne smije kuhati na jakom ključanju, jer tada meso postane žilavo i suho.',
                    'Kuhaj oko 30 minuta po kilogramu, odnosno oko 75 minuta za šunku od 2,5 kg. Gotova je kad se kost lako pomiče ili kad u najdebljem dijelu ima oko 70 °C. Šunka bez kosti, vezana mrežicom, kuha se oko 25 minuta po kilogramu.',
                    'Isključi vatru i ostavi šunku da se hladi u vodi u kojoj se kuhala, barem sat vremena. Tako upije dio tekućine i ostane sočna. Zatim je izvadi, ohladi do kraja i spremi u hladnjak.',
                    'Ohlađenu šunku nareži na tanke ploške oštrim nožem, poprečno na vlakna. Poslužuj s hrenom, jajima, mladim lukom, rotkvicama i pincom.',
                    'Vodu od šunke nemoj bacati: procijedi je i u njoj skuhaj jaja za Uskrs ili je iskoristi kao temeljac za juhu od graška, grah ili ričet. Ako je preslana, razrijedi je vodom.',
                ],
            ],
            [
                'slug' => 'jaja-bojana-ljuskom-luka',
                'title' => 'Pisanice bojane ljuskom luka',
                'slika' => 'jaja-bojana-ljuskom-luka.jpg',
                'servings' => 10,
                'excerpt' => 'Uskrsna jaja obojena prirodno, ljuskama luka, u tamnocrvenu i smeđu boju, bez umjetnih boja. Uz listiće peršina i staru najlonku dobiju se lijepi bijeli uzorci listova. Jaja ostaju jestiva, a voda od luka može se koristiti više puta.',
                'sastojci' => [
                    ['10', 'kom', 'jaja (bijela daju svjetliju, smeđa tamniju boju)'],
                    ['50', 'g', 'suhih ljuski luka (od 10 do 12 glavica, dvije pune šake)'],
                    ['1,5', 'l', 'vode'],
                    ['2', 'žlice', 'octa'],
                    ['1', 'žličica', 'soli'],
                    ['1', 'vezica', 'peršina, djeteline ili drugih sitnih listića za uzorke'],
                    ['1', 'kom', 'stara najlonska čarapa i konac'],
                    ['1', 'žličica', 'ulja za sjaj'],
                ],
                'koraci' => [
                    'Ljuske luka skupljaj nekoliko tjedana prije Uskrsa. Crveni luk daje tamniju, bordo boju, a žuti smeđe-narančastu. Što više ljuski, boja je jača.',
                    'Ljuske stavi u lonac, prelij vodom, dodaj ocat i sol i kuhaj poklopljeno 30 minuta. Ostavi da se voda ohladi, a ljuske možeš procijediti ili ostaviti u loncu ako ti se sviđa šarena, mramorna boja.',
                    'Jaja izvadi iz hladnjaka barem sat vremena ranije da ne popucaju. Operi ih i obriši octom da boja bolje prihvati.',
                    'Za uzorke navlaži listić peršina i položi ga na jaje. Jaje stavi u komad najlonske čarape, čvrsto ga zategni da listić ostane priljubljen i zaveži koncem.',
                    'Jaja pažljivo stavi u ohlađenu vodu od luka, tako da budu pokrivena. Lagano zagrij do vrenja i kuhaj na slaboj vatri 10 minuta.',
                    'Isključi vatru i ostavi jaja u boji još 30 do 60 minuta, ili preko noći u hladnjaku za vrlo tamnu boju.',
                    'Jaja izvadi, skini čarapu i listiće i ostavi ih da se osuše. Na kraju ih premaži s malo ulja na kuhinjskom papiru da dobiju lijepi sjaj.',
                    'Kuhana jaja čuvaj u hladnjaku i pojedi ih u roku od tjedan dana. Ako su stajala izvan hladnjaka, kao ukras na stolu, ne jedi ih nakon dva dana.',
                ],
            ],
            [
                'slug' => 'janjetina-u-pecnici-s-krumpirom',
                'title' => 'Janjetina u pećnici s mladim krumpirom',
                'slika' => 'janjetina-u-pecnici.jpg',
                'servings' => 6,
                'excerpt' => 'Mekana janjetina iz pećnice (rerne) s češnjakom, ružmarinom i bijelim vinom, prvo pečena pokrivena, a zatim zapečena s mladim krumpirom u vlastitom soku. Jednostavan uskrsni ručak bez peke, za šest osoba.',
                'sastojci' => [
                    ['2', 'kg', 'janjetine (but i plećka u većim komadima s kosti)'],
                    ['20', 'g', 'soli (10 g po kg mesa)'],
                    ['1', 'žličica', 'svježe mljevenog papra'],
                    ['5', 'češnjeva', 'češnjaka'],
                    ['3', 'grančice', 'ružmarina'],
                    ['4', 'žlice', 'maslinova ulja'],
                    ['200', 'ml', 'suhog bijelog vina'],
                    ['100', 'ml', 'vode'],
                    ['1,2', 'kg', 'mladog krumpira'],
                    ['2', 'kom', 'glavice luka ili vezica mladog luka'],
                    ['1', 'žličica', 'soli za krumpir'],
                ],
                'koraci' => [
                    'Janjetinu izvadi iz hladnjaka sat vremena prije pečenja. Operi je, dobro posuši i ukloni višak loja, jer daje jak miris koji mnogi ne vole.',
                    'Posoli je i popapri sa svih strana. Češnjak nareži na listiće, vrhom noža izbodi meso i u rupice utisni češnjak i iglice ružmarina. Premaži maslinovim uljem.',
                    'Pećnicu zagrij na 180 °C, gornji i donji grijač. Meso složi u veliki lim ili tepsiju, podlij vinom i vodom i čvrsto pokrij aluminijskom folijom.',
                    'Peci pokriveno 1 sat i 15 minuta. Za to vrijeme mladi krumpir dobro operi četkom (ne treba ga guliti) i veće krumpire prepolovi. Luk nareži na četvrtine.',
                    'Skini foliju, krumpir i luk složi oko mesa, posoli ih i promiješaj u soku iz lima. Ako je sok skoro ispario, dolij malo vode.',
                    'Pojačaj pećnicu na 200 °C i peci otkriveno još 45 do 60 minuta. Na pola vremena okreni meso i krumpir i prelij ih sokom. Janjetina je gotova kad je izvana zapečena, a meso se lako odvaja od kosti.',
                    'Izvadi lim i ostavi meso da odstoji 10 minuta prije rezanja. Poslužuj s krumpirom iz lima i proljetnom salatom od zelene salate i mladog luka.',
                ],
            ],
            [
                'slug' => 'hren-s-jabukom',
                'title' => 'Hren s jabukom',
                'slika' => 'hren-s-jabukom.jpg',
                'servings' => 8,
                'excerpt' => 'Svježe naribani hren s kiselom jabukom i limunovim sokom: pikantni dodatak kuhanoj šunki, jajima i mesu s Uskrsa. Kako ga naribati bez suza, zašto mora odmah dobiti kiselinu da ne potamni i koliko dugo se čuva.',
                'sastojci' => [
                    ['150', 'g', 'svježeg korijena hrena'],
                    ['2', 'kom', 'kisele jabuke (oko 250 g)'],
                    ['2', 'žlice', 'limunova soka ili jabučnog octa'],
                    ['1', 'žličica', 'šećera'],
                    ['1', 'prstohvat', 'soli'],
                    ['3', 'žlice', 'kiselog vrhnja (po želji, za blaži hren)'],
                ],
                'koraci' => [
                    'Hren dobro operi četkom i oguli gulilicom kao mrkvu. Ako ga ne ribaš odmah, drži ga u hladnoj vodi da se ne osuši.',
                    'Ribaj ga na najsitnijem ribežu ili usitni u sjeckalici, kraj otvorenog prozora ili vani. Hren je jako oštar i tjera suze, a što je sitnije naribano, to je ljući.',
                    'Naribani hren odmah prelij limunovim sokom ili octom i promiješaj. Kiselina zaustavlja tamnjenje i zadržava oštrinu, a hren koji odstoji bez nje postaje gorak i blijed.',
                    'Jabuke oguli i naribaj na sitno, pa ih odmah umiješaj u hren da ne potamne. Dodaj šećer i sol i dobro izmiješaj.',
                    'Za blaži, kremasti hren umiješaj kiselo vrhnje. Za oštriji ostavi ga bez vrhnja ili smanji količinu jabuke.',
                    'Prebaci ga u staklenku, zatvori poklopcem i ostavi u hladnjaku barem pola sata da se okusi povežu. Bez vrhnja se čuva 5 do 7 dana, a s vrhnjem 2 do 3 dana. Poslužuj uz kuhanu šunku, jaja, kobasice, kuhanu govedinu ili pečenje.',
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

        $kada = Carbon::parse('2026-12-19 18:00:00');
        foreach ($this->recepti() as $i => $r) {
            if (DB::table('posts')->where('slug', $r['slug'])->exists()) {
                continue;
            }
            $t = $kada->copy()->addMinutes($i * 10);
            DB::table('posts')->insert([
                'user_id' => $userId,
                'title' => $r['title'],
                'slug' => $r['slug'],
                'excerpt' => $r['excerpt'],
                'servings' => $r['servings'],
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
