<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * 20.12.2026.: burek od tortilja je s KISELIM kupusom (ispravak autora recepta): naslov, slug, sastojci, koraci, sažetak.
 * Recept objavljen isti dan, slug se još nigdje nije indeksirao. Idempotentno.
 */
return new class extends Migration
{
    private const STARI = 'burek-od-tortilja-s-kupusom-i-kobasicom';

    private const NOVI = 'burek-od-tortilja-s-kiselim-kupusom-i-kobasicom';

    public function up(): void
    {
        $post = DB::table('posts')->where('slug', self::STARI)->first();
        if (! $post || DB::table('posts')->where('slug', self::NOVI)->exists()) {
            return;
        }

        $sastojci = json_decode($post->ingredients, true);
        foreach ($sastojci as &$s) {
            if ($s['name'] === 'ostataka dinstanog kupusa s kobasicom') {
                $s['name'] = 'ostataka dinstanog kiselog kupusa s kobasicom';
            }
        }
        unset($s);

        $content = str_replace(
            [
                'Ostatke dinstanog kupusa s kobasicom ocijedi od viška soka',
                'Nemaš ostataka? Na malo ulja popirjaj luk, dodaj 500 g narezanog bijelog kupusa i 200 g kobasice narezane na kolutiće, posoli, popapri i dinstaj poklopljeno 20 do 25 minuta dok kupus ne omekša. Ohladi pa nastavi po receptu.',
            ],
            [
                'Ostatke dinstanog kiselog kupusa s kobasicom ocijedi od viška soka',
                'Nemaš ostataka? Na malo ulja popirjaj luk, dodaj 500 g ocijeđenog kiselog kupusa (ako je jako kiseo, prije toga ga kratko isperi), 200 g kobasice narezane na kolutiće, list lovora i malo papra, podlij s 100 ml vode i dinstaj poklopljeno 30 minuta dok kupus ne omekša. Ohladi pa nastavi po receptu.',
            ],
            $post->content
        );

        DB::table('posts')->where('id', $post->id)->update([
            'title' => 'Burek od tortilja s kiselim kupusom i kobasicom',
            'slug' => self::NOVI,
            'excerpt' => 'Brzi burek od tortilja s ostacima dinstanog kiselog kupusa s kobasicom, jajima i grčkim jogurtom ili svježim sirom, zapečen pod sirom za pizzu. Najbolji način da od jučerašnjeg ručka napraviš sasvim novo jelo, bez razvlačenja tijesta.',
            'ingredients' => json_encode($sastojci, JSON_UNESCAPED_UNICODE),
            'content' => $content,
        ]);
    }

    public function down(): void
    {
    }
};
