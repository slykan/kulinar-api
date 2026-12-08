<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Brojač otvaranja recepata i kalkulatora (početno stanje iz Pulsa: php artisan pregledi:uvezi). */
    public function up(): void
    {
        Schema::create('pregledi', function (Blueprint $t) {
            $t->string('tip', 20);
            $t->string('kljuc', 150);
            $t->unsignedBigInteger('broj')->default(0);
            $t->primary(['tip', 'kljuc']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pregledi');
    }
};
