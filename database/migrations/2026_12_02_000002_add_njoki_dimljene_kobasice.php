<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Recept dimljene kobasice s kiselim kupusom: dodatak po želji, njoki koji upiju sok kupusa i kobasica.
 * Dodaje sastojak (prije zadnjeg „sol, senf i hren”) i zadnji korak. Idempotentno: preskače ako njoki već postoje.
 */
return new class extends Migration
{
    private const SLUG = 'dimljene-kobasice-s-kiselim-kupusom-i-krumpirom';

    private const SASTOJAK = ['quantity' => '400', 'unit' => 'g', 'name' => 'njoka (po želji, dodatak u zadnjem koraku)'];

    private const KORAK = 'Dodatak po želji, njoki: 10 minuta prije kraja njoke skuhaj u posoljenoj vodi samo dok ne isplivaju i ocijedi ih. Umiješaj ih u kupus s kobasicama i pirjaj još 5 do 8 minuta bez poklopca, uz povremeno lagano miješanje. Njoki upiju sok kupusa, slanine i kobasica i dobiju njihov dimljeni okus. Ako je kupus presuh, dolij malo vode u kojoj su se kuhali njoki. Uz njoke krumpir možeš smanjiti na pola ili ga izostaviti.';

    public function up(): void
    {
        $post = DB::table('posts')->where('slug', self::SLUG)->first();
        if (! $post || str_contains((string) $post->ingredients, 'njoka')) {
            return;
        }

        $sastojci = json_decode($post->ingredients, true) ?: [];
        $zadnji = end($sastojci);
        if ($zadnji && trim($zadnji['quantity'] ?? '') === '') {
            array_splice($sastojci, count($sastojci) - 1, 0, [self::SASTOJAK]);
        } else {
            $sastojci[] = self::SASTOJAK;
        }

        $brojKoraka = count(array_filter(explode("\n", (string) $post->content), fn ($r) => trim($r) !== ''));

        DB::table('posts')->where('id', $post->id)->update([
            'ingredients' => json_encode($sastojci, JSON_UNESCAPED_UNICODE),
            'content' => rtrim((string) $post->content)."\n".($brojKoraka + 1).'. '.self::KORAK,
            'excerpt' => 'Dimljene kobasice pirjane u kiselom kupusu sa slaninom i kimom, uz restani krumpir ili njoke koji upiju sav okus. Zimski ručak za koji treba sat vremena, a broj osoba možeš promijeniti pa se sve količine preračunaju same.',
        ]);
    }

    public function down(): void
    {
        $post = DB::table('posts')->where('slug', self::SLUG)->first();
        if (! $post) {
            return;
        }
        $sastojci = array_values(array_filter(json_decode($post->ingredients, true) ?: [], fn ($s) => ($s['name'] ?? '') !== self::SASTOJAK['name']));
        $redovi = array_filter(explode("\n", (string) $post->content), fn ($r) => ! str_contains($r, 'Dodatak po želji, njoki'));
        DB::table('posts')->where('id', $post->id)->update([
            'ingredients' => json_encode($sastojci, JSON_UNESCAPED_UNICODE),
            'content' => implode("\n", $redovi),
        ]);
    }
};
