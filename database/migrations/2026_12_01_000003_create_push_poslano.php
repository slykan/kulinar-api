<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Zapis poslanih obavijesti svima (raspored i recept tjedna), da se ništa ne pošalje dvaput ni ne ponovi isti recept.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('push_poslano', function (Blueprint $table) {
            $table->id();
            $table->string('kljuc', 120)->unique();
            $table->foreignId('post_id')->nullable()->constrained()->nullOnDelete();
            $table->string('naslov');
            $table->unsignedInteger('uredjaja')->default(0);
            $table->timestamp('poslano_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('push_poslano');
    }
};
