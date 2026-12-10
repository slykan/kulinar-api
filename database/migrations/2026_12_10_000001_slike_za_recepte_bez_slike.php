<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 10.12.2026.: slike s Commonsa za 10 recepata bez slike (Google bez slike ne prikazuje recept).
 * Izvori u config/slike.php. Ne dira recept koji već ima sliku.
 */
return new class extends Migration
{
    private const RECEPTI = ['punjene-paprike-u-umaku-od-rajcice', 'grah-varivo-s-kobasicom', 'cobanac-slavonski', 'riblji-brudet', 'pasticada-s-njokima',
        'krpice-sa-zeljem', 'juneci-gulas', 'palacinke-osnovni-recept', 'buhtle-s-pekmezom', 'pileci-paprikas'];

    public function up(): void
    {
        foreach (self::RECEPTI as $slug) {
            $izvor = database_path("data/recepti/{$slug}.jpg");
            $bezSlike = DB::table('posts')->where('slug', $slug)->where(fn ($q) => $q->whereNull('image')->orWhere('image', ''));
            if (is_file($izvor) && $bezSlike->exists()) {
                Storage::disk('public')->put("posts/recept-{$slug}.jpg", file_get_contents($izvor));
                $bezSlike->update(['image' => "posts/recept-{$slug}.jpg"]);
            }
        }
    }

    public function down(): void
    {
        foreach (self::RECEPTI as $slug) {
            DB::table('posts')->where('image', "posts/recept-{$slug}.jpg")->update(['image' => null]);
        }
    }
};
