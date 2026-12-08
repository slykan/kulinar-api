<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** 08.12.2026.: dimljene kobasice s kupusom, kobasica za 4 osobe 800 g (oko 200 g po osobi) umjesto 600 g. */
return new class extends Migration
{
    private const SLUG = 'dimljene-kobasice-s-kiselim-kupusom-i-krumpirom';

    public function up(): void
    {
        $this->postavi(['600', 'dimljenih kobasica (jedna od oko 150 g po osobi)'], ['800', 'dimljenih kobasica (oko 200 g po osobi)']);
    }

    public function down(): void
    {
        $this->postavi(['800', 'dimljenih kobasica (oko 200 g po osobi)'], ['600', 'dimljenih kobasica (jedna od oko 150 g po osobi)']);
    }

    /** @param  array{0: string, 1: string}  $staro */
    private function postavi(array $staro, array $novo): void
    {
        $post = DB::table('posts')->where('slug', self::SLUG)->first(['id', 'ingredients']);
        if (! $post) {
            return;
        }
        $sastojci = json_decode((string) $post->ingredients, true) ?: [];
        foreach ($sastojci as &$s) {
            if (($s['quantity'] ?? '') === $staro[0] && ($s['name'] ?? '') === $staro[1]) {
                [$s['quantity'], $s['name']] = $novo;
            }
        }
        DB::table('posts')->where('id', $post->id)->update(['ingredients' => json_encode($sastojci, JSON_UNESCAPED_UNICODE)]);
    }
};
