<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/** Jednokratno: dodaj brojke iz Pulsa (CSV „putanja,broj") na brojače recepata i kalkulatora. */
class PreglediUvezi extends Command
{
    protected $signature = 'pregledi:uvezi {datoteka : CSV s retcima putanja,broj}';

    protected $description = 'Dodaj početne brojke pregleda iz Pulsa';

    public function handle(): int
    {
        $n = 0;
        foreach (file($this->argument('datoteka'), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $red) {
            [$putanja, $broj] = array_pad(str_getcsv($red), 2, 0);
            if (! preg_match('#^/(recepti|kalkulatori|vodici)/([a-z0-9-]+)/?$#', (string) $putanja, $m) && ! preg_match('#^/()(tablica-kalorija)/?$#', (string) $putanja, $m) || (int) $broj < 1) {
                continue;
            }
            $tip = ['recepti' => 'recept', 'kalkulatori' => 'kalkulator', 'vodici' => 'vodic', '' => 'stranica'][$m[1]];
            DB::table('pregledi')->upsert([['tip' => $tip, 'kljuc' => $m[2], 'broj' => (int) $broj]], ['tip', 'kljuc'], ['broj' => DB::raw('broj + '.(int) $broj)]);
            $n++;
        }
        $this->info("Uvezeno: $n");

        return self::SUCCESS;
    }
}
