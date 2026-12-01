<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// FCM tokeni Android aplikacije (šifrirani APP_KEY-em) i korisnikov prekidač za push obavijesti.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mobile_push_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->char('token_hash', 64)->unique();
            $table->text('token');
            $table->char('session_hash', 64)->index();
            $table->timestamps();
        });
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('push_obavijesti')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobile_push_devices');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('push_obavijesti');
        });
    }
};
