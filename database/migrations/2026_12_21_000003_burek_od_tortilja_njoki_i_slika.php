<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 21.12.2026.: burek od tortilja – slika izrezanog bureka (autor recepta) i njoki dinstani zajedno s kupusom
 * (sastojak, koraci, sažetak, nutritivne vrijednosti po porciji). Idempotentno.
 */
return new class extends Migration
{
    private const SLUG = 'burek-od-tortilja-s-kiselim-kupusom-i-kobasicom';

    private const NJOKI = 'njoka (dinstanih zajedno s kupusom)';

    public function up(): void
    {
        $post = DB::table('posts')->where('slug', self::SLUG)->first();
        if (! $post) {
            return;
        }

        $izvor = database_path('data/recepti/burek-od-tortilja-izrezan.jpg');
        if (is_file($izvor)) {
            Storage::disk('public')->put('posts/recept-burek-od-tortilja-izrezan.jpg', file_get_contents($izvor));
            DB::table('posts')->where('id', $post->id)->update(['image' => 'posts/recept-burek-od-tortilja-izrezan.jpg']);
        }

        $sastojci = json_decode($post->ingredients, true) ?: [];
        if (in_array(self::NJOKI, array_column($sastojci, 'name'), true)) {
            return;
        }
        $novi = [];
        foreach ($sastojci as $s) {
            $novi[] = $s;
            if ($s['name'] === 'ostataka dinstanog kiselog kupusa s kobasicom') {
                $novi[] = ['quantity' => '250', 'unit' => 'g', 'name' => self::NJOKI];
            }
        }

        $content = str_replace(
            [
                'Kobasicu koja je ostala u većim komadima nasjeckaj na sitne kockice.',
                'Dodaj kupus s kobasicom, papar i papriku',
                'list lovora i malo papra, podlij s 100 ml vode i dinstaj poklopljeno 30 minuta dok kupus ne omekša.',
            ],
            [
                'Kobasicu koja je ostala u većim komadima nasjeckaj na sitne kockice. Njoke ostavi cijele, u bureku ostanu mekani i lijepo se vide kad ga prerežeš.',
                'Dodaj kupus s kobasicom i njokima, papar i papriku',
                'list lovora i malo papra, podlij s 100 ml vode i dinstaj poklopljeno 30 minuta dok kupus ne omekša. Zadnjih 10 minuta dodaj 250 g njoka da se skuhaju u soku od kupusa.',
            ],
            $post->content
        );

        DB::table('posts')->where('id', $post->id)->update([
            'ingredients' => json_encode($novi, JSON_UNESCAPED_UNICODE),
            'content' => $content,
            'excerpt' => 'Brzi burek od tortilja s ostacima dinstanog kiselog kupusa s kobasicom i njokima, jajima i grčkim jogurtom ili svježim sirom, zapečen pod sirom za pizzu. Najbolji način da od jučerašnjeg ručka napraviš sasvim novo jelo, bez razvlačenja tijesta.',
            'kcal' => 680,
            'bjelancevine' => 34,
            'ugljikohidrati' => 47,
            'masti' => 38,
        ]);
    }

    public function down(): void
    {
    }
};
