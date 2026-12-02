<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Ocjene kalkulatora (1–5), jedna po korisniku i kalkulatoru, kao ocjene recepata. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kalkulator_ocjene', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 40);
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('ocjena');
            $table->timestamps();
            $table->unique(['slug', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kalkulator_ocjene');
    }
};
