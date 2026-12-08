<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** 08.12.2026.: dimljene kobasice s kupusom, dimljena crvena paprika umjesto slatke mljevene. */
return new class extends Migration
{
    private const SLUG = 'dimljene-kobasice-s-kiselim-kupusom-i-krumpirom';

    public function up(): void
    {
        $this->postavi('slatke mljevene paprike', 'dimljene crvene paprike');
    }

    public function down(): void
    {
        $this->postavi('dimljene crvene paprike', 'slatke mljevene paprike');
    }

    private function postavi(string $staro, string $novo): void
    {
        $post = DB::table('posts')->where('slug', self::SLUG)->first(['id', 'ingredients']);
        if (! $post) {
            return;
        }
        $sastojci = json_decode((string) $post->ingredients, true) ?: [];
        foreach ($sastojci as &$s) {
            if (($s['name'] ?? '') === $staro) {
                $s['name'] = $novo;
            }
        }
        DB::table('posts')->where('id', $post->id)->update(['ingredients' => json_encode($sastojci, JSON_UNESCAPED_UNICODE)]);
    }
};
