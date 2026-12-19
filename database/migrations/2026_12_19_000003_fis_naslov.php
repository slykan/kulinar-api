<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** 19.12.2026.: naslov recepta fiš paprikaš → "Slavonski fiš" (želja vlasnika), slug ostaje. */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('posts')->where('slug', 'fis-paprikas-u-kotlicu')->update(['title' => 'Slavonski fiš', 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('posts')->where('slug', 'fis-paprikas-u-kotlicu')->update(['title' => 'Fiš paprikaš u kotliću (šaran, som i štuka)']);
    }
};
