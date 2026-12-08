<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Javni brojač otvaranja recepta ili kalkulatora: +1 za svako otvaranje, bez botova. */
class Pregledi
{
    /** @param 'recept'|'kalkulator' $tip */
    public static function zabiljezi(Request $request, string $tip, string $kljuc): int
    {
        try {
            $prefetch = in_array(strtolower((string) ($request->header('Sec-Purpose') ?? $request->header('Purpose'))), ['prefetch', 'prerender'], true);
            if (! Oglasi::jeBot($request->userAgent()) && ! $prefetch) {
                DB::table('pregledi')->upsert([['tip' => $tip, 'kljuc' => $kljuc, 'broj' => 1]], ['tip', 'kljuc'], ['broj' => DB::raw('broj + 1')]);
            }

            return (int) DB::table('pregledi')->where('tip', $tip)->where('kljuc', $kljuc)->value('broj');
        } catch (\Throwable $e) {
            report($e);

            return 0;
        }
    }

    /** „1 pregled", „2 pregleda", „1.795 pregleda". */
    public static function tekst(int $n): string
    {
        return number_format($n, 0, ',', '.').' '.($n % 10 === 1 && $n % 100 !== 11 ? 'pregled' : 'pregleda');
    }
}
