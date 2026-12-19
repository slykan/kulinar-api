<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * 19.12.2026.: procjena kcal, bjelančevina, UH i masti po porciji za postojeće recepte
 * (iz sastojaka, USDA SR Legacy; meso s kosti računato u jestivoj težini, kcal zaokružene na 10).
 * Recepti bez porcija ili sastojaka ostaju bez vrijednosti. Uz to ručna oznaka „Zdravi obrok".
 */
return new class extends Migration
{
    /** slug => [kcal, bjelančevine g, UH g, masti g, obrok] */
    private function vrijednosti(): array
    {
        return [
            'sarma' => [430, 25, 28, 23, true],
            'palenta-sa-spinatom-i-feta-sirom' => [540, 20, 66, 22, true],
            'rizoto-s-lososom' => [550, 22, 78, 16, true],
            'low-carb-burek' => [350, 20, 22, 21, true],
            'sarma-od-kiselog-kupusa' => [680, 40, 29, 45, true],
            'punjene-paprike-u-umaku-od-rajcice' => [670, 36, 51, 37, true],
            'grah-varivo-s-kobasicom' => [610, 32, 61, 28, true],
            'cobanac-slavonski' => [640, 45, 17, 41, true],
            'riblji-brudet' => [760, 49, 66, 30, true],
            'pasticada-s-njokima' => [900, 66, 79, 26, true],
            'krpice-sa-zeljem' => [680, 20, 93, 26, true],
            'juneci-gulas' => [490, 42, 15, 27, true],
            'fritule' => [600, 13, 88, 19, false],
            'palacinke-osnovni-recept' => [460, 16, 57, 19, false],
            'buhtle-s-pekmezom' => [480, 8, 80, 14, false],
            'pileci-paprikas' => [610, 33, 12, 47, true],
            'fit-vecera' => [720, 31, 39, 49, true],
            'pogacice-sa-cvarcima' => [130, 5, 13, 6, false],
            'pecene-kobasice-s-kiselim-kupusom' => [860, 36, 48, 57, true],
            'pecene-domace-kobasice-pecnica-rostilj' => [930, 43, 33, 67, true],
            'kuhano-vino-crno' => [230, 0, 27, 0, false],
            'bakalar-na-bijelo' => [430, 40, 5, 27, false],
            'purica-s-mlincima' => [1100, 88, 65, 52, true],
            'orahnjaca-bozicna' => [420, 9, 45, 23, false],
            'francuska-salata' => [440, 8, 25, 35, false],
            'medenjaci-bozicni' => [110, 2, 21, 2, false],
            'vanilin-kiflice' => [70, 1, 7, 4, false],
            'dimljene-kobasice-s-kiselim-kupusom-i-krumpirom' => [1090, 40, 69, 73, true],
            'kuhano-vino-bijelo' => [190, 0, 19, 0, false],
            'kobasice-u-umaku-od-rajcice' => [740, 34, 22, 57, true],
            'kobasice-s-grahom-iz-pecnice' => [840, 44, 66, 46, true],
            'krumpir-paprikas-s-kobasicom' => [640, 21, 62, 34, true],
            'kobasice-u-tijestu' => [650, 23, 53, 38, false],
            'fitness-burek-od-rizinog-papira' => [580, 48, 19, 35, true],
            'domaci-cevapi' => [1070, 60, 74, 58, true],
            'domaci-liker-od-cokolade' => [250, 3, 30, 8, false],
            'kobasica-u-spirali-s-kvinojom-i-povrcem-iz-pecnice' => [1130, 45, 91, 67, true],
            'bakalar-na-crveno' => [660, 58, 40, 27, true],
            'fis-paprikas-u-kotlicu' => [420, 60, 7, 15, true],
            'prasetina-u-pecnici-s-krumpirom' => [1310, 67, 50, 93, true],
            'uskrsna-pinca' => [540, 11, 87, 14, false],
            'kuhana-sunka-s-hrenom' => [320, 40, 2, 16, true],
            'janjetina-u-pecnici-s-krumpirom' => [820, 44, 40, 51, true],
            'hren-s-jabukom' => [40, 0, 7, 1, false],
        ];
    }

    /** Ne-obroci bez izračuna (kolinje, zimnica, ukrasi). */
    private const NISU_OBROK = ['krvavice-domace', 'svargla-tlacenka', 'cvarci-domaci', 'domace-kobasice-slavonske', 'cesnjovke-domace',
        'kiseli-kupus-domaci-ukiseljavanje', 'jaja-bojana-ljuskom-luka', 'zobeni-kruh', 'kruh-i-pecivo-bez-brasna', 'kolaci-bez-uh',
        'zdravi-namaz', 'proteinski-kruh-od-graska', 'low-carb-kolac'];

    private const ZDRAVO = ['fit-vecera', 'fitness-burek-od-rizinog-papira', 'musaka-bez-krumpira', 'rizoto-s-lososom',
        'palenta-sa-spinatom-i-feta-sirom', 'low-carb-burek', 'zdravi-namaz', 'proteinski-kruh-od-graska', 'kruh-i-pecivo-bez-brasna',
        'kolaci-bez-uh', 'low-carb-kolac', 'riblji-brudet', 'fis-paprikas-u-kotlicu', 'bakalar-na-crveno'];

    public function up(): void
    {
        foreach ($this->vrijednosti() as $slug => [$kcal, $b, $uh, $m, $obrok]) {
            DB::table('posts')->where('slug', $slug)->update(['kcal' => $kcal, 'bjelancevine' => $b, 'ugljikohidrati' => $uh, 'masti' => $m, 'obrok' => $obrok]);
        }
        DB::table('posts')->whereIn('slug', self::NISU_OBROK)->update(['obrok' => false]);
        DB::table('posts')->whereIn('slug', self::ZDRAVO)->update(['zdravo' => true]);
    }

    public function down(): void
    {
        DB::table('posts')->update(['kcal' => null, 'bjelancevine' => null, 'ugljikohidrati' => null, 'masti' => null, 'obrok' => true, 'zdravo' => false]);
    }
};
