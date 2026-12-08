<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** 08.12.2026.: dimljene kobasice s kupusom, krumpira za 4 osobe 1,2 kg umjesto 1 kg. */
return new class extends Migration
{
    private const SLUG = 'dimljene-kobasice-s-kiselim-kupusom-i-krumpirom';

    public function up(): void
    {
        $this->postavi('1', '1,2');
    }

    public function down(): void
    {
        $this->postavi('1,2', '1');
    }

    private function postavi(string $staro, string $novo): void
    {
        $post = DB::table('posts')->where('slug', self::SLUG)->first(['id', 'ingredients']);
        if (! $post) {
            return;
        }
        $sastojci = json_decode((string) $post->ingredients, true) ?: [];
        foreach ($sastojci as &$s) {
            if (($s['name'] ?? '') === 'krumpira' && ($s['unit'] ?? '') === 'kg' && ($s['quantity'] ?? '') === $staro) {
                $s['quantity'] = $novo;
            }
        }
        DB::table('posts')->where('id', $post->id)->update(['ingredients' => json_encode($sastojci, JSON_UNESCAPED_UNICODE)]);
    }
};
