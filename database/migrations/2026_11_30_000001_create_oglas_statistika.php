<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Zbirni prikazi i klikovi oglasa po danu i mjestu (bez podataka o posjetitelju). */
    public function up(): void
    {
        Schema::create('oglas_statistika', function (Blueprint $t) {
            $t->id();
            $t->string('oglas', 60);
            $t->string('mjesto', 30);
            $t->date('datum');
            $t->unsignedInteger('prikazi')->default(0);
            $t->unsignedInteger('klikovi')->default(0);
            $t->unique(['oglas', 'mjesto', 'datum']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('oglas_statistika');
    }
};
