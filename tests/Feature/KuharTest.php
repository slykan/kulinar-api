<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Autor uz recept: čip na kartici, link na recept i stranica autora s njegovim receptima. */
class KuharTest extends TestCase
{
    use RefreshDatabase;

    private function recept(User $u, string $slug, bool $objavljen = true): Post
    {
        return Post::create(['user_id' => $u->id, 'title' => 'Recept '.$slug, 'slug' => $slug, 'excerpt' => 'Kratki opis.', 'servings' => 4,
            'ingredients' => '- 1 kg mesa', 'content' => 'Postupak.', 'published' => $objavljen, 'published_at' => now()]);
    }

    public function test_stranica_autora_i_link_s_recepta(): void
    {
        $ana = User::factory()->create(['name' => 'Ana Horvat', 'avatar' => null]);
        $this->recept($ana, 'anin-gulas');
        $this->recept($ana, 'anin-skriveni', false);

        $this->get('/recepti/anin-gulas')->assertOk()->assertSee($ana->profilUrl(), false);
        $this->get('/recepti')->assertOk()->assertSee('autor-cip', false)->assertSee('Ana Horvat');

        $this->get('/kuhari/'.$ana->id.'-ana-horvat')->assertOk()->assertSee('Ana Horvat')->assertSee('Recept anin-gulas')->assertDontSee('anin-skriveni');
        $this->get('/kuhari/'.$ana->id.'-krivo-ime')->assertRedirect('/kuhari/'.$ana->id.'-ana-horvat');
    }

    public function test_bez_objavljenih_recepata_nema_stranice_a_urednistvo_ima_logo(): void
    {
        $bez = User::factory()->create();
        $this->recept($bez, 'skriveni', false);
        $this->get($bez->profilUrl())->assertNotFound();

        // račun uredništva stvaraju migracije s receptima
        $urednistvo = User::firstOrCreate(['email' => User::UREDNISTVO_EMAIL], ['name' => 'Kulinar.app', 'password' => 'x']);
        $this->assertSame('/icons/Icon-192.png', $urednistvo->slikaUrl());
        $this->assertNull(User::factory()->create(['avatar' => null])->slikaUrl());
    }
}
