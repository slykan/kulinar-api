<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** 21.12.2026.: popis za kupnju (sastojci iz recepata i vlastite stavke) i spremljeni izračuni kalkulatora. */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('popis_stavke')) {
            Schema::create('popis_stavke', function (Blueprint $t) {
                $t->id();
                $t->foreignId('user_id')->constrained()->cascadeOnDelete();
                $t->foreignId('post_id')->nullable()->constrained()->nullOnDelete();
                $t->string('recept', 200)->nullable();   // naslov recepta u trenutku dodavanja (+ za koliko osoba)
                $t->string('tekst', 300);
                $t->boolean('kupljeno')->default(false);
                $t->timestamp('kupljeno_at')->nullable();
                $t->timestamps();
                $t->index(['user_id', 'kupljeno']);
            });
        }
        if (! Schema::hasTable('izracuni')) {
            Schema::create('izracuni', function (Blueprint $t) {
                $t->id();
                $t->foreignId('user_id')->constrained()->cascadeOnDelete();
                $t->string('slug', 60);
                $t->string('naziv', 120);
                $t->json('vrijednosti');
                $t->timestamps();
                $t->index(['user_id', 'slug']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('izracuni');
        Schema::dropIfExists('popis_stavke');
    }
};
