<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * 19.12.2026.: nutritivne vrijednosti po porciji (procjena iz sastojaka) i oznake recepta.
 * obrok = jelo (ne piće, desert, dodatak, kolinje), samo obroci dobivaju oznake „Ispod 500 kcal" i „Fitness".
 * zdravo = ručna oznaka „Zdravi obrok".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->unsignedSmallInteger('kcal')->nullable()->after('servings');
            $table->unsignedSmallInteger('bjelancevine')->nullable()->after('kcal');
            $table->unsignedSmallInteger('ugljikohidrati')->nullable()->after('bjelancevine');
            $table->unsignedSmallInteger('masti')->nullable()->after('ugljikohidrati');
            $table->boolean('obrok')->default(true)->after('masti');
            $table->boolean('zdravo')->default(false)->after('obrok');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['kcal', 'bjelancevine', 'ugljikohidrati', 'masti', 'obrok', 'zdravo']);
        });
    }
};
