<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * 09.12.2026.: liker od čokolade s 2 vrećice vanilin šećera umjesto 1 (želja korisnika).
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->postavi('2', 'vrećice');
    }

    public function down(): void
    {
        $this->postavi('1', 'vrećica');
    }

    private function postavi(string $kolicina, string $jedinica): void
    {
        $post = DB::table('posts')->where('slug', 'domaci-liker-od-cokolade')->first();
        if (! $post) {
            return;
        }
        $sastojci = json_decode($post->ingredients, true) ?: [];
        foreach ($sastojci as &$s) {
            if (str_contains($s['name'] ?? '', 'vanilin')) {
                $s['quantity'] = $kolicina;
                $s['unit'] = $jedinica;
            }
        }
        unset($s);
        DB::table('posts')->where('id', $post->id)->update(['ingredients' => json_encode($sastojci, JSON_UNESCAPED_UNICODE)]);
    }
};
