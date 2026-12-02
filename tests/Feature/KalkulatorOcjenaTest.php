<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Ocjene kalkulatora (uz prijavu) i oznake za dijeljenje. */
class KalkulatorOcjenaTest extends TestCase
{
    use RefreshDatabase;

    public function test_ocjena_se_sprema_i_prikazuje(): void
    {
        $u = User::factory()->create();
        $this->actingAs($u)->post('/kalkulatori/peka/ocjena', ['ocjena' => 4])->assertRedirect();
        $this->actingAs($u)->post('/kalkulatori/peka/ocjena', ['ocjena' => 5])->assertRedirect();   // ista osoba mijenja ocjenu

        $this->assertSame(1, DB::table('kalkulator_ocjene')->count());
        $this->get('/kalkulatori/peka')->assertOk()->assertSee('5,0')->assertSee('og/kalkulatori/peka.png', false)->assertSee('data-podijeli', false);
    }

    public function test_gost_ne_moze_ocijeniti_ni_nepostojeci_kalkulator(): void
    {
        $this->post('/kalkulatori/peka/ocjena', ['ocjena' => 5])->assertRedirect();
        $this->assertSame(0, DB::table('kalkulator_ocjene')->count());
        $this->actingAs(User::factory()->create())->post('/kalkulatori/nema/ocjena', ['ocjena' => 5])->assertNotFound();
    }
}
