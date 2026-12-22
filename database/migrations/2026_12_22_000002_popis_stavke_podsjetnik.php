<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** 22.12.2026.: kada je poslan podsjetnik prije termina stavke (da se ne šalje dvaput; promjena termina ga briše). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('popis_stavke', function (Blueprint $t) {
            $t->timestamp('podsjetnik_at')->nullable()->after('rok_vrijeme');
        });
    }

    public function down(): void
    {
        Schema::table('popis_stavke', function (Blueprint $t) {
            $t->dropColumn('podsjetnik_at');
        });
    }
};
