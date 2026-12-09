<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 09.12.2026.: slika za domaći liker od čokolade (vlastita slika korisnika, bez navođenja izvora).
 */
return new class extends Migration
{
    public function up(): void
    {
        $izvor = database_path('data/recepti/liker-od-cokolade.jpg');
        if (! is_file($izvor)) {
            return;
        }
        Storage::disk('public')->put('posts/recept-liker-od-cokolade.jpg', file_get_contents($izvor));
        DB::table('posts')->where('slug', 'domaci-liker-od-cokolade')->update(['image' => 'posts/recept-liker-od-cokolade.jpg']);
    }

    public function down(): void
    {
        DB::table('posts')->where('slug', 'domaci-liker-od-cokolade')->update(['image' => null]);
    }
};
