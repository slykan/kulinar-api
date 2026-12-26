<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 26.12.2026.: prase s ražnja, odojak pečen na ražnju na žaru (uredništvo, vlastiti tekst).
 * Naslov "Prase s ražnja", u tekstu odojak. Slika s Commonsa, CC0 (izvor u config/slike.php).
 * Nutritivne vrijednosti po porciji (oko 300 g pečenog mesa s kožicom, 20 porcija). Idempotentno.
 */
return new class extends Migration
{
    private const EMAIL = 'urednistvo@kulinar.app';

    private const SLUG = 'prase-s-raznja';

    private const SLIKA = 'posts/recept-prase-s-raznja.jpg';

    public function up(): void
    {
        $userId = DB::table('users')->where('email', self::EMAIL)->value('id');
        if (! $userId || DB::table('posts')->where('slug', self::SLUG)->exists()) {
            return;
        }

        $sastojci = [
            ['1', 'kom', 'odojak od 12–15 kg, očišćen (za oko 20 osoba)'],
            ['300', 'g', 'krupne morske soli (oko 20–25 g po kilogramu)'],
            ['2', 'žlice', 'svježe mljevenog papra'],
            ['2', 'glavice', 'češnjaka'],
            ['2', 'kom', 'limuna'],
            ['4', 'grančice', 'ruzmarina'],
            ['0,5', 'l', 'svijetlog piva za premazivanje'],
            ['150', 'g', 'svinjske masti ili ulja za kraj pečenja'],
            ['30', 'kg', 'tvrdog drva (bukva, grab ili hrast)'],
            ['5', 'm', 'nehrđajuće žice za vezanje'],
        ];

        $koraci = [
            'Koliko odojka: računaj 0,5 do 0,7 kg sirovog odojka po osobi. Odojak od 12 do 15 kg dovoljan je za dvadesetak ljudi, a lakše se peče od većeg jer se ravnomjernije ispeče.',
            'Dan ranije odojak operi hladnom vodom, iznutra i izvana, i dobro ga osuši krpom. Preostale dlake opali plamenikom ili ih obrij nožem. Iznutra izreži preostale masne naslage i krvave dijelove.',
            'Soljenje: odojak iznutra i izvana dobro natrljaj solju, oko 20 do 25 grama po kilogramu, a iznutra još i paprom. U trbušnu šupljinu stavi zgnječene režnjeve češnjaka, ruzmarin i limun narezan na kriške. Pokrij ga i ostavi preko noći na hladnom, najbolje na 2 do 4 °C.',
            'Natakanje: ražanj provuci kroz usta i duž kralježnice prema repu, tako da odojak bude u sredini ražnja. Nožem probuši meso uz kralježnicu na tri do četiri mjesta i žicom čvrsto priveži kralježnicu za ražanj. Prednje noge ispruži naprijed, stražnje natrag, i priveži ih žicom. Trbuh zašij ili stegni žicom da se ne otvara. Okreni ražanj rukom: odojak se mora vrtjeti s ražnjem bez klizanja i ljuljanja.',
            'Vatra: sat vremena prije pečenja naloži drva, samo tvrdo drvo, nikako crnogoricu jer daje smolu i gorak dim. Kad drva izgore u žar, rasporedi ga u dvije hrpe, ispod plećki i ispod butova, jer su to najdeblji dijelovi. Ispod sredine stavi malo žara, jer se trbuh najbrže ispeče. Pod sredinu postavi lim ili posudu za mast koja kapa. Sa strane neka stalno gori manja vatra s koje uzimaš novi žar.',
            'Prvi sat: odojak drži dalje od žara, oko 50 do 60 cm, i neka se okreće polako i stalno. Dobra vatra je ona iznad koje ruku na visini odojka možeš držati 5 do 6 sekundi. Koža ne smije prerano porumeniti, jer tada otvrdne, a meso ispod ostane sirovo. Uši i rep zamotaj u aluminijsku foliju da ne izgore.',
            'Glavni dio pečenja: odojak spusti bliže, na 30 do 40 cm od žara, i svakih 20 do 30 minuta dodaj svježi žar ispod plećki i butova. Ako trbuh tamni brže od ostatka, makni žar ispod sredine. Od drugog sata kožu svakih 20 do 30 minuta premaži pivom: koža dobije lijepu crvenkastu boju i ostane elastična.',
            'Završnica: zadnjih 30 minuta kožu premaži mašću ili uljem i pojačaj žar, posebno ispod trbuha i sredine. Koža se tada napuhne u sitne mjehuriće i postane hrskava. Tada pazi, jer koža vrlo brzo izgori.',
            'Kada je gotov: odojak od 12 do 15 kg peče se oko 3 do 4 sata. Gotov je kad termometar u butu uz kost pokaže 72 do 75 °C, meso se lako odvaja od kosti, a sok koji izlazi bistar je, bez ružičaste boje. Kožica je tvrda i hrskava i zvuči šuplje kad je kucneš nožem.',
            'Odmaranje i rezanje: odojak skini s vatre i ostavi ga 15 do 20 minuta da odmori, tako meso zadrži sok. Skini žice i ražanj, pa ga na velikoj dasci reži redom: najprije glavu, zatim plećke i butove, a sredinu s rebrima na komade, tako da svaki komad ima kožicu. Kožica se lakše reže škarama za perad.',
            'Posluživanje: uz odojak poslužuj kruh, mladi luk, salatu od kiselog kupusa ili zelenu salatu, ajvar ili hren. Količinu mesa za cijelo slavlje možeš izračunati u kalkulatoru pečenja i kalkulatoru proslave na Kulinaru.',
            'Savjet: odojak na ražnju na motor peče se lakše jer se okreće ravnomjerno, a ručni ražanj okreći polako i bez stajanja. Ako vani puše vjetar, zaštiti žar limom sa strane, jer vjetar odnosi toplinu i pečenje se oduži.',
        ];

        $kada = Carbon::parse('2026-12-26 09:00:00');
        DB::table('posts')->insert([
            'user_id' => $userId,
            'title' => 'Prase s ražnja',
            'slug' => self::SLUG,
            'excerpt' => 'Odojak pečen na ražnju na žaru od tvrdog drva: soljenje dan ranije, natakanje i vezanje na ražanj, raspored žara, premazivanje pivom i hrskava kožica na kraju. Za odojak od 12 do 15 kg i dvadesetak gostiju.',
            'servings' => 20,
            'ingredients' => json_encode(array_map(fn ($s) => ['quantity' => $s[0], 'unit' => $s[1], 'name' => $s[2]], $sastojci), JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", array_map(fn ($k, $n) => ($n + 1).'. '.$k, $koraci, array_keys($koraci))),
            'image' => null,
            'kcal' => 690,
            'bjelancevine' => 58,
            'ugljikohidrati' => 1,
            'masti' => 50,
            'obrok' => true,
            'zdravo' => false,
            'nutri_po' => 'porcija',
            'published' => true,
            'published_at' => $kada,
            'created_at' => $kada,
            'updated_at' => $kada,
        ]);

        $izvor = database_path('data/recepti/odojak-na-raznju.jpg');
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
