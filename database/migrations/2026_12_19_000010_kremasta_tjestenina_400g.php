<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * 19.12.2026.: kremasta tjestenina s lososom — dodano 400 g tjestenine (na zahtjev), 4 osobe i nutritivne po osobi
 * (losos 300 g, poriluk ~650 g, maslac 100 g, ulje 1 dl, krem sir 250 g, tjestenina 400 g → ~4990 kcal ukupno).
 */
return new class extends Migration
{
    private const SLUG = 'kremasta-tjetenina-s-lososom';

    public function up(): void
    {
        $p = DB::table('posts')->where('slug', self::SLUG)->first();
        if (! $p) {
            return;
        }
        $sastojci = json_decode($p->ingredients ?: '[]', true) ?: [];
        if (! collect($sastojci)->contains(fn ($s) => str_contains(mb_strtolower($s['name'] ?? ''), 'tjestenin'))) {
            array_unshift($sastojci, ['quantity' => '400', 'unit' => 'g', 'name' => 'tjestenine']);
        }
        DB::table('posts')->where('id', $p->id)->update([
            'ingredients' => json_encode($sastojci, JSON_UNESCAPED_UNICODE),
            'servings' => $p->servings ?: 4,
            'kcal' => 1250, 'bjelancevine' => 37, 'ugljikohidrati' => 106, 'masti' => 76,
            'nutri_po' => 'porcija', 'obrok' => true,
        ]);
    }

    public function down(): void
    {
    }
};
