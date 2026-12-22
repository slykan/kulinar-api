<?php

namespace Tests\Feature;

use App\Models\MobilePushDevice;
use App\Models\Popis;
use App\Models\PopisClan;
use App\Models\PopisStavka;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PopisPodsjetniciTest extends TestCase
{
    use RefreshDatabase;

    private string $kljuc;

    protected function setUp(): void
    {
        parent::setUp();
        // lažni Firebase: token iz cachea, FCM preko Http::fake (ništa ne ide van)
        $this->kljuc = tempnam(sys_get_temp_dir(), 'fcm');
        file_put_contents($this->kljuc, json_encode(['type' => 'service_account', 'client_email' => 't@x.iam.gserviceaccount.com', 'private_key' => 'k']));
        config(['services.firebase.project_id' => 'kulinar-test', 'services.firebase.credentials' => $this->kljuc]);
        Cache::put('firebase-access-'.hash('sha256', 't@x.iam.gserviceaccount.comk'), 'token', now()->addYears(5));
        Http::fake(['*' => Http::response(['name' => 'ok'])]);
    }

    protected function tearDown(): void
    {
        @unlink($this->kljuc);
        parent::tearDown();
    }

    private function korisnik(): User
    {
        $u = User::factory()->create(['push_obavijesti' => true]);
        MobilePushDevice::create(['user_id' => $u->id, 'token_hash' => hash('sha256', 'tok'.$u->id), 'token' => 'tok'.$u->id, 'session_hash' => hash('sha256', 's'.$u->id)]);

        return $u;
    }

    /** @return list<array{token: string, naslov: string, tekst: string}> */
    private function poslano(): array
    {
        return Http::recorded()->map(fn ($r) => $r[0])->filter(fn (Request $r) => str_contains($r->url(), 'fcm'))
            ->map(fn (Request $r) => ['token' => $r['message']['token'], 'naslov' => $r['message']['data']['naslov'], 'tekst' => $r['message']['data']['tekst']])->values()->all();
    }

    public function test_podsjetnik_prije_termina_jednom_i_clanovima_zajednickog_popisa(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-22 14:50', 'Europe/Zagreb'));
        $a = $this->korisnik();
        $b = $this->korisnik();
        $p = Popis::aktivni($a);
        PopisClan::create(['popis_id' => $p->id, 'user_id' => $b->id, 'email' => $b->email]);
        foreach ([['Kata', '15:15'], ['Feniranje', '15:15'], ['Kasnije', '18:00']] as [$t, $sat]) {
            PopisStavka::create(['user_id' => $a->id, 'popis_id' => $p->id, 'tekst' => $t, 'rok_datum' => '2026-12-22', 'rok_vrijeme' => $sat]);
        }

        $this->artisan('popis:podsjetnici')->assertSuccessful();
        $p1 = $this->poslano();
        $this->assertCount(2, $p1);   // A i B, po jedan podsjetnik za 15:15
        $this->assertSame('⏰ U 15:15: 2 stavke', $p1[0]['naslov']);
        $this->assertSame('Kata · Feniranje · za 25 min', $p1[0]['tekst']);

        $this->artisan('popis:podsjetnici')->assertSuccessful();
        $this->assertCount(2, $this->poslano());   // ne šalje dvaput
    }

    public function test_jutarnji_pregled_dana(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-22 07:30', 'Europe/Zagreb'));
        $a = $this->korisnik();
        $p = Popis::aktivni($a);
        PopisStavka::create(['user_id' => $a->id, 'popis_id' => $p->id, 'tekst' => 'Sistematski', 'rok_datum' => '2026-12-22', 'rok_vrijeme' => '08:30']);
        PopisStavka::create(['user_id' => $a->id, 'popis_id' => $p->id, 'tekst' => 'Ljekarna', 'rok_datum' => '2026-12-22']);
        PopisStavka::create(['user_id' => $a->id, 'popis_id' => $p->id, 'tekst' => 'Vađenje krvi', 'rok_datum' => '2026-12-21']);
        PopisStavka::create(['user_id' => $a->id, 'popis_id' => $p->id, 'tekst' => 'Kupljeno', 'rok_datum' => '2026-12-22', 'kupljeno' => true]);
        $samoZaostalo = $this->korisnik();
        PopisStavka::create(['user_id' => $samoZaostalo->id, 'popis_id' => Popis::aktivni($samoZaostalo)->id, 'tekst' => 'Staro', 'rok_datum' => '2026-12-20']);

        $this->artisan('popis:podsjetnici --jutro')->assertSuccessful();
        $p = $this->poslano();
        $this->assertCount(1, $p);
        $this->assertSame('☀️ Danas na rasporedu: 2 stavke', $p[0]['naslov']);
        $this->assertSame("08:30  Sistematski\n•  Ljekarna\n⚠️ Od prije neobavljeno: 1", $p[0]['tekst']);
        $this->assertSame('stavka', \App\Console\Commands\PopisPodsjetnici::stavki(21));
        $this->assertSame('stavki', \App\Console\Commands\PopisPodsjetnici::stavki(12));
    }
}
