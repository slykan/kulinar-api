<?php

namespace Tests\Feature;

use App\Models\Popis;
use App\Models\PopisStavka;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PopisRokTest extends TestCase
{
    use RefreshDatabase;

    public function test_stavka_s_rokom_ide_na_vrh_i_u_widget(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-22 10:00', 'Europe/Zagreb'));
        $u = User::factory()->create();
        $p = Popis::aktivni($u);

        $this->actingAs($u)->post('/popis', ['popis' => $p->id, 'tekst' => 'Kruh'])->assertRedirect();
        $this->post('/popis', ['popis' => $p->id, 'tekst' => 'Sistematski', 'rok_datum' => '2026-12-22', 'rok_vrijeme' => '08:30'])->assertRedirect();
        $this->post('/popis', ['popis' => $p->id, 'tekst' => 'Kata', 'rok_datum' => '2026-12-23', 'rok_vrijeme' => '15:15'])->assertRedirect();
        $this->post('/popis', ['popis' => $p->id, 'tekst' => 'Feniranje', 'rok_datum' => '2026-12-31'])->assertRedirect();
        $this->post('/popis', ['popis' => $p->id, 'tekst' => 'Loše', 'rok_datum' => '22.12.2026'])->assertSessionHasErrors('rok_datum');

        $w = $this->getJson('/popis/widget/podaci?popis='.$p->id, ['X-Kulinar-Widget' => '1'])->assertOk()->json('stavke');
        $this->assertSame(['Sistematski', 'Kata', 'Feniranje', 'Kruh'], array_column($w, 'tekst'));
        $this->assertSame(['Danas 08:30', 'kasni'], [$w[0]['rok'], $w[0]['rok_stanje']]);
        $this->assertSame(['Sutra 15:15', 'kasnije'], [$w[1]['rok'], $w[1]['rok_stanje']]);
        $this->assertSame('čet, 31.12.', $w[2]['rok']);
        $this->assertArrayNotHasKey('rok', $w[3]);

        $this->get('/moj-kulinar?tab=popis&popis='.$p->id)->assertOk()->assertSee('Sutra 15:15')->assertSee('Zakaži');
    }

    public function test_rok_postojece_stavke_mijenja_samo_clan_popisa(): void
    {
        $u = User::factory()->create();
        $s = PopisStavka::create(['user_id' => $u->id, 'popis_id' => Popis::aktivni($u)->id, 'tekst' => 'Mlijeko']);

        $this->actingAs(User::factory()->create())->postJson("/popis/{$s->id}/rok", ['rok_datum' => '2027-01-05'])->assertNotFound();

        $this->actingAs($u)->postJson("/popis/{$s->id}/rok", ['rok_datum' => '2027-01-05', 'rok_vrijeme' => '09:00'])->assertOk();
        $this->assertSame(['2027-01-05', '09:00'], [$s->fresh()->rok_datum->format('Y-m-d'), $s->fresh()->sat()]);

        $this->postJson("/popis/{$s->id}/rok", ['rok_datum' => ''])->assertOk();
        $this->assertNull($s->fresh()->rok_datum);
        $this->assertNull($s->fresh()->rok_vrijeme);
    }

    public function test_widget_dodaje_stavku_bez_csrf_samo_sa_zaglavljem(): void
    {
        $u = User::factory()->create();
        $p = Popis::aktivni($u);
        $h = ['X-Kulinar-Widget' => '1'];

        $this->postJson('/popis/widget/dodaj', ['tekst' => 'Gost'], $h)->assertUnauthorized();
        $this->actingAs($u)->postJson('/popis/widget/dodaj', ['tekst' => 'Bez zaglavlja'])->assertForbidden();
        $this->postJson('/popis/widget/dodaj', ['popis' => $p->id, 'tekst' => 'Frizer', 'rok_datum' => '2027-01-05', 'rok_vrijeme' => '09:30'], $h)->assertOk()->assertJsonStructure(['id']);
        $this->postJson('/popis/widget/dodaj', ['tekst' => 'Mlijeko'], $h)->assertOk();
        $this->postJson('/popis/widget/dodaj', ['popis' => Popis::aktivni(User::factory()->create())->id, 'tekst' => 'Tuđi'], $h)->assertNotFound();

        $s = PopisStavka::where('popis_id', $p->id)->orderBy('id')->get();
        $this->assertSame(['Frizer', 'Mlijeko'], $s->pluck('tekst')->all());
        $this->assertSame('09:30', $s[0]->sat());
    }
}
