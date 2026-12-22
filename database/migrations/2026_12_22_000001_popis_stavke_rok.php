<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * 22.12.2026.: stavka popisa može imati rok (datum i po želji sat, lokalno vrijeme Zagreb), npr. za popis „Obaveze”.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('popis_stavke', function (Blueprint $t) {
            $t->date('rok_datum')->nullable()->after('tekst');
            $t->time('rok_vrijeme')->nullable()->after('rok_datum');
        });
    }

    public function down(): void
    {
        Schema::table('popis_stavke', function (Blueprint $t) {
            $t->dropColumn(['rok_datum', 'rok_vrijeme']);
        });
    }
};
