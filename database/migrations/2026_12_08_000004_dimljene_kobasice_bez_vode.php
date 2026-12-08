<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** 08.12.2026.: dimljene kobasice s kupusom, kupus se pirja bez vode (izbačen sastojak „300 ml vode ili juhe"). */
return new class extends Migration
{
    private const SLUG = 'dimljene-kobasice-s-kiselim-kupusom-i-krumpirom';

    private const STARI_KORAK = 'Nalij vodu ili juhu, poklopi i pirjaj na laganoj vatri 30 minuta. Povremeno promiješaj i dolij malo vode ako se kupus počne hvatati za dno.';

    private const NOVI_KORAK = 'Poklopi i pirjaj na laganoj vatri 30 minuta. Kupus se pirja u vlastitom soku, bez vode. Povremeno promiješaj, a ako se počne hvatati za dno, smanji vatru i dodaj žlicu-dvije rasola od kupusa.';

    public function up(): void
    {
        $post = DB::table('posts')->where('slug', self::SLUG)->first(['id', 'ingredients', 'content']);
        if (! $post) {
            return;
        }
        $sastojci = array_values(array_filter(
            json_decode((string) $post->ingredients, true) ?: [],
            fn ($s) => ($s['name'] ?? '') !== 'vode ili juhe',
        ));
        DB::table('posts')->where('id', $post->id)->update([
            'ingredients' => json_encode($sastojci, JSON_UNESCAPED_UNICODE),
            'content' => str_replace(self::STARI_KORAK, self::NOVI_KORAK, (string) $post->content),
        ]);
    }

    public function down(): void
    {
        $post = DB::table('posts')->where('slug', self::SLUG)->first(['id', 'content']);
        if ($post) {
            DB::table('posts')->where('id', $post->id)->update(['content' => str_replace(self::NOVI_KORAK, self::STARI_KORAK, (string) $post->content)]);
        }
    }
};
