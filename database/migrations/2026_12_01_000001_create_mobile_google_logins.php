<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Jednokratni kodovi za Google prijavu iz Android aplikacije (preglednik → aplikacija), vrijede 1 minutu.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mobile_google_logins', function (Blueprint $table) {
            $table->id();
            $table->string('code_hash', 64)->unique();
            $table->string('state_hash', 64);
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('expires_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobile_google_logins');
    }
};
