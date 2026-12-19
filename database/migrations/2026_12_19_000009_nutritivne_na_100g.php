<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * 19.12.2026.: nutritivne vrijednosti „na 100 g" za recepte kod kojih porcija nema smisla (kolinje, zimnica, jaja)
 * i za korisničke recepte bez broja porcija (procjena iz sastojaka, kod pečenog s gubitkom vode).
 */
return new class extends Migration
{
    /** slug => [kcal, proteini g, UH g, masti g] na 100 g */
    private const NA_100G = [
        'domace-kobasice-slavonske' => [300, 15, 1, 26],
        'cesnjovke-domace' => [330, 20, 1, 28],
        'krvavice-domace' => [320, 12, 10, 27],
        'svargla-tlacenka' => [160, 14, 0, 11],
        'cvarci-domaci' => [600, 35, 0, 50],
        'kiseli-kupus-domaci-ukiseljavanje' => [19, 1, 4, 0],
        'jaja-bojana-ljuskom-luka' => [143, 13, 1, 10],
        'kruh-i-pecivo-bez-brasna' => [306, 15, 36, 12],
        'musaka-bez-krumpira' => [129, 10, 6, 7],
        'kolaci-bez-uh' => [128, 15, 5, 5],
        'zdravi-namaz' => [167, 8, 6, 13],
        'proteinski-kruh-od-graska' => [228, 11, 25, 10],
        'low-carb-kolac' => [88, 4, 11, 3],
    ];

    public function up(): void
    {
        if (! Schema::hasColumn('posts', 'nutri_po')) {
            Schema::table('posts', function (Blueprint $table) {
                $table->string('nutri_po', 10)->default('porcija')->after('masti');
            });
        }
        foreach (self::NA_100G as $slug => [$kcal, $p, $uh, $m]) {
            DB::table('posts')->where('slug', $slug)->update(['kcal' => $kcal, 'bjelancevine' => $p, 'ugljikohidrati' => $uh, 'masti' => $m, 'nutri_po' => '100g', 'obrok' => false]);
        }
    }

    public function down(): void
    {
        DB::table('posts')->whereIn('slug', array_keys(self::NA_100G))->update(['kcal' => null, 'bjelancevine' => null, 'ugljikohidrati' => null, 'masti' => null]);
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('nutri_po');
        });
    }
};
