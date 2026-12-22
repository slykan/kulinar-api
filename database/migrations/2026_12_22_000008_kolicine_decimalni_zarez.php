<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * 22.12.2026.: količine sastojaka s decimalnom točkom („1.5 kg”) u hrvatski zapis („1,5 kg”), kao u ostalim receptima.
 * Skaliranje na stranici recepta čita oba zapisa. Idempotentno.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('posts')->whereNotNull('ingredients')->get(['id', 'ingredients']) as $p) {
            $sastojci = json_decode($p->ingredients, true);
            if (! is_array($sastojci)) {
                continue;
            }
            $promjena = false;
            foreach ($sastojci as &$s) {
                $q = (string) ($s['quantity'] ?? '');
                if (preg_match('/^\d+\.\d+$/', $q)) {
                    $s['quantity'] = str_replace('.', ',', $q);
                    $promjena = true;
                }
            }
            unset($s);
            if ($promjena) {
                DB::table('posts')->where('id', $p->id)->update(['ingredients' => json_encode($sastojci, JSON_UNESCAPED_UNICODE)]);
            }
        }
    }

    public function down(): void {}
};
