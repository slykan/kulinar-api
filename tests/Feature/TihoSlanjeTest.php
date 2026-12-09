<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Ocjena i „Spremi” iz pozadine (fetch) dobiju JSON, bez preusmjeravanja i ponovnog učitavanja stranice. */
class TihoSlanjeTest extends TestCase
{
    use RefreshDatabase;

    public function test_ocjena_i_spremi_vracaju_json(): void
    {
        $autor = User::factory()->create();
        $post = Post::create(['user_id' => $autor->id, 'title' => 'Rižoto', 'slug' => 'rizoto', 'excerpt' => 'x', 'servings' => 2,
            'ingredients' => '- riža', 'content' => 'Kuhaj.', 'published' => true, 'published_at' => now()]);
        $u = User::factory()->create();

        $this->actingAs($u)->postJson(route('recept.ocijeni', $post->id), ['ocjena' => 4])->assertOk()->assertJson(['ocjena' => 4]);
        $this->postJson(route('recept.spremljen', $post->id))->assertOk()->assertJson(['spremljen' => true]);
        $this->postJson(route('recept.spremljen', $post->id))->assertOk()->assertJson(['spremljen' => false]);
        $this->postJson(route('kalkulator.ocijeni', 'peka'), ['ocjena' => 5])->assertOk()->assertJson(['ocjena' => 5]);
        $this->assertSame(4, (int) DB::table('ratings')->where('post_id', $post->id)->value('rating'));

        // obično slanje obrasca i dalje preusmjerava natrag na recept
        $this->post(route('recept.ocijeni', $post->id), ['ocjena' => 3])->assertRedirect(route('recept', 'rizoto').'#ocjena');
    }
}
