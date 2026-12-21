<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** 21.12.2026.: više popisa za kupnju po korisniku, dijeljenje popisa s drugim korisnicima (i pozivom na e-mail). */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('popisi')) {
            Schema::create('popisi', function (Blueprint $t) {
                $t->id();
                $t->foreignId('user_id')->constrained()->cascadeOnDelete();   // vlasnik
                $t->string('naziv', 80);
                $t->timestamps();
            });
        }
        if (! Schema::hasTable('popis_clanovi')) {
            Schema::create('popis_clanovi', function (Blueprint $t) {
                $t->id();
                $t->foreignId('popis_id')->constrained('popisi')->cascadeOnDelete();
                $t->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();   // null = pozvan e-mailom, još nema račun
                $t->string('email', 190);
                $t->timestamps();
                $t->unique(['popis_id', 'email']);
                $t->index('email');
            });
        }
        Schema::table('popis_stavke', function (Blueprint $t) {
            if (! Schema::hasColumn('popis_stavke', 'popis_id')) {
                $t->foreignId('popis_id')->nullable()->after('user_id')->constrained('popisi')->cascadeOnDelete();
                $t->foreignId('kupio_id')->nullable()->after('kupljeno')->constrained('users')->nullOnDelete();
            }
        });
        Schema::table('users', function (Blueprint $t) {
            if (! Schema::hasColumn('users', 'zadnji_popis_id')) {
                $t->unsignedBigInteger('zadnji_popis_id')->nullable();
            }
        });

        // postojeće stavke: svaki korisnik dobije popis „Kupovina”
        foreach (DB::table('popis_stavke')->whereNull('popis_id')->distinct()->pluck('user_id') as $uid) {
            $id = DB::table('popisi')->insertGetId(['user_id' => $uid, 'naziv' => 'Kupovina', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('popis_stavke')->where('user_id', $uid)->whereNull('popis_id')->update(['popis_id' => $id]);
        }
    }

    public function down(): void
    {
        Schema::table('popis_stavke', function (Blueprint $t) {
            $t->dropConstrainedForeignId('popis_id');
            $t->dropConstrainedForeignId('kupio_id');
        });
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('zadnji_popis_id'));
        Schema::dropIfExists('popis_clanovi');
        Schema::dropIfExists('popisi');
    }
};
