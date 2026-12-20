<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 20.12.2026.: slika autora recepta (cijeli burek iz pećnice). Sutra stiže slika izrezanog, tada nova migracija s novim imenom datoteke.
 */
return new class extends Migration
{
    public function up(): void
    {
        $izvor = database_path('data/recepti/burek-od-tortilja.jpg');
        $post = DB::table('posts')->where('slug', 'burek-od-tortilja-s-kiselim-kupusom-i-kobasicom')->first();
        if (! $post || ! is_file($izvor)) {
            return;
        }
        Storage::disk('public')->put('posts/recept-burek-od-tortilja.jpg', file_get_contents($izvor));
        DB::table('posts')->where('id', $post->id)->update(['image' => 'posts/recept-burek-od-tortilja.jpg']);
    }

    public function down(): void
    {
    }
};
