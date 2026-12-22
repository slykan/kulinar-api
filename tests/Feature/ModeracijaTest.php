<?php

namespace Tests\Feature;

use App\Http\Controllers\ModeracijaController;
use App\Mail\PrijavaSadrzajaMail;
use App\Models\Post;
use App\Models\PrijavaSadrzaja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** Sadržaj korisnika (App Store 1.2): prijava recepta, odluka admina iz maila, automatsko skrivanje, blokiranje kuhara. */
class ModeracijaTest extends TestCase
{
    use RefreshDatabase;

    private function recept(User $u, string $slug): Post
    {
        return Post::create(['user_id' => $u->id, 'title' => 'Recept '.$slug, 'slug' => $slug, 'excerpt' => 'Kratki opis.', 'servings' => 4,
            'ingredients' => [['name' => 'meso', 'quantity' => '1', 'unit' => 'kg']], 'content' => 'Postupak.', 'published' => true, 'published_at' => now()]);
    }

    public function test_prijava_salje_mail_adminu_i_admin_sakrije_recept(): void
    {
        Mail::fake();
        config(['mail.admin' => 'admin@example.com']);
        $post = $this->recept(User::factory()->create(), 'losa-juha');

        $this->get('/recepti/losa-juha')->assertOk()->assertSee('Prijavi neprimjeren recept');
        $this->post('/recept/'.$post->id.'/prijavi', ['razlog' => 'uvredljivo', 'poruka' => 'Ružne riječi'])->assertRedirect();
        // ista osoba ne prijavljuje dvaput
        $this->post('/recept/'.$post->id.'/prijavi', ['razlog' => 'spam'])->assertRedirect();

        $this->assertSame(1, PrijavaSadrzaja::count());
        Mail::assertSent(PrijavaSadrzajaMail::class, 1);
        $p = PrijavaSadrzaja::first();
        $url = ModeracijaController::poveznice($p)['sakrij'];

        $this->get($url)->assertOk()->assertSee('Sakrij recept');
        $this->post($url)->assertOk()->assertSee('Recept je sakriven');
        $this->assertFalse($post->fresh()->published);
        $this->assertSame('sakriveno', $p->fresh()->status);
        $this->get('/recepti/losa-juha')->assertNotFound();

        // bez potpisa nema odluke
        $this->post('/moderacija/'.$p->id.'/odbaci')->assertForbidden();
    }

    public function test_tri_prijave_sakriju_recept_a_odbacivanje_ga_vrati(): void
    {
        Mail::fake();
        config(['mail.admin' => 'admin@example.com']);
        $post = $this->recept(User::factory()->create(), 'sporna-pita');

        foreach (User::factory()->count(3)->create() as $u) {
            $this->actingAs($u)->post('/recept/'.$post->id.'/prijavi', ['razlog' => 'neprimjereno']);
        }
        $this->assertFalse($post->fresh()->published);
        $this->assertTrue($post->fresh()->skriven_prijavom);

        $this->post(ModeracijaController::poveznice(PrijavaSadrzaja::first())['odbaci'])->assertOk();
        $this->assertTrue($post->fresh()->published);
        $this->assertSame(3, PrijavaSadrzaja::where('status', 'odbacena')->count());
    }

    public function test_robot_ne_moze_prijaviti(): void
    {
        $post = $this->recept(User::factory()->create(), 'kolac');
        $this->post('/recept/'.$post->id.'/prijavi', ['razlog' => 'spam', 'web' => 'http://x'])->assertSessionHasErrors('web');
        $this->assertSame(0, PrijavaSadrzaja::count());
    }

    public function test_blokirani_kuhar_ne_vidi_se_u_popisima(): void
    {
        $ja = User::factory()->create();
        $zlocko = User::factory()->create(['name' => 'Zločko']);
        $this->recept($zlocko, 'zlocko-gulas');
        $this->recept(User::factory()->create(), 'dobar-grah');

        $this->actingAs($ja)->get('/recepti')->assertSee('Recept zlocko-gulas');
        $this->actingAs($ja)->get('/recepti/zlocko-gulas')->assertSee('Blokiraj kuhara Zločko');

        $this->actingAs($ja)->post('/kuhari/'.$zlocko->id.'/blokiraj')->assertRedirect();
        $this->actingAs($ja)->get('/recepti')->assertDontSee('Recept zlocko-gulas')->assertSee('Recept dobar-grah');
        $this->actingAs($ja)->get('/recepti/zlocko-gulas')->assertSee('Blokirao si kuhara Zločko')->assertSee('Odblokiraj kuhara Zločko');
        $this->actingAs($ja)->get('/moj-kulinar?tab=profil')->assertSee('Blokirani kuhari')->assertSee('Zločko');

        // drugi korisnici i dalje vide recept
        $this->actingAs(User::factory()->create())->get('/recepti')->assertSee('Recept zlocko-gulas');

        $this->actingAs($ja)->post('/kuhari/'.$zlocko->id.'/blokiraj', ['na_profil' => 1])->assertRedirect('/moj-kulinar?tab=profil');
        $this->actingAs($ja)->get('/recepti')->assertSee('Recept zlocko-gulas');

        $this->actingAs($ja)->post('/kuhari/'.$ja->id.'/blokiraj')->assertStatus(422);
    }

    public function test_uvjeti_koristenja(): void
    {
        $this->get('/uvjeti')->assertOk()->assertSee('Nema tolerancije za neprimjeren sadržaj');
        $this->get('/registracija')->assertSee('/uvjeti', false);
        $this->get('/prijava')->assertSee('uvjete korištenja');
    }
}
