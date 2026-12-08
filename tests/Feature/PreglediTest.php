<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Brojač otvaranja kalkulatora i recepata, s početnim brojkama iz Pulsa. */
class PreglediTest extends TestCase
{
    use RefreshDatabase;

    private const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131.0 Safari/537.36';

    public function test_otvaranje_broji_a_bot_ne(): void
    {
        $csv = tempnam(sys_get_temp_dir(), 'pr');
        file_put_contents($csv, "/kalkulatori/peka,1794\n/kontakt,50\n/recepti/x-y,3\n");
        $this->artisan('pregledi:uvezi', ['datoteka' => $csv])->assertSuccessful();

        $this->withHeader('User-Agent', self::UA)->get('/kalkulatori/peka')->assertOk()->assertSee('1.795 pregleda');
        $this->withHeader('User-Agent', 'Googlebot/2.1')->get('/kalkulatori/peka')->assertOk();
        $this->withHeader('User-Agent', self::UA)->get('/kalkulatori/sarma')->assertOk()->assertSee('1 pregled<', false);

        $this->assertSame(1795, (int) DB::table('pregledi')->where(['tip' => 'kalkulator', 'kljuc' => 'peka'])->value('broj'));
        $this->assertSame(3, (int) DB::table('pregledi')->where(['tip' => 'recept', 'kljuc' => 'x-y'])->value('broj'));
        $this->assertSame(3, DB::table('pregledi')->count());

        // popis kalkulatora pokaže broj na kartici, bez brojanja
        $this->withHeader('User-Agent', self::UA)->get('/kalkulatori')->assertOk()->assertSee('1.795 pregleda', false);
        $this->assertSame(1795, (int) DB::table('pregledi')->where(['tip' => 'kalkulator', 'kljuc' => 'peka'])->value('broj'));
    }

    public function test_vodici_i_tablica_kalorija_broje(): void
    {
        $csv = tempnam(sys_get_temp_dir(), 'pr');
        file_put_contents($csv, "/vodici/temperatura-pecenja-mesa,40\n/tablica-kalorija,99\n");
        $this->artisan('pregledi:uvezi', ['datoteka' => $csv])->assertSuccessful();

        $this->withHeader('User-Agent', self::UA)->get('/vodici/temperatura-pecenja-mesa')->assertOk()->assertSee('41 pregled<', false);
        $this->withHeader('User-Agent', self::UA)->get('/tablica-kalorija')->assertOk()->assertSee('100 pregleda');
        $this->withHeader('User-Agent', self::UA)->get('/vodici')->assertOk()->assertSee('41 pregled"', false);
    }
}
