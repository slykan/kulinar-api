<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Prijava neprimjerenog recepta (moderacija mailom) i blokiranje kuhara (korisnik ne vidi njegove recepte). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prijave_sadrzaja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('ip', 45)->nullable();
            $table->string('razlog', 30);
            $table->text('poruka')->nullable();
            $table->string('status', 20)->default('otvorena');   // otvorena | sakriveno | odbacena
            $table->timestamp('rijeseno_at')->nullable();
            $table->timestamps();
            $table->index(['post_id', 'status']);
        });

        Schema::create('blokade', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('blokiran_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'blokiran_id']);
        });

        // recept sakriven zbog prijava (automatski ili admin); odbačena prijava ga vraća samo ako je ovo true
        Schema::table('posts', function (Blueprint $table) {
            $table->boolean('skriven_prijavom')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('posts', fn (Blueprint $table) => $table->dropColumn('skriven_prijavom'));
        Schema::dropIfExists('blokade');
        Schema::dropIfExists('prijave_sadrzaja');
    }
};
