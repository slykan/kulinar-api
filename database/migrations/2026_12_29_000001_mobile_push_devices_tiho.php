<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Uređaj zna primiti tihu poruku (samo osvježi widget, bez obavijesti) – Android 2.0.11+. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mobile_push_devices', function (Blueprint $table) {
            $table->boolean('tiho')->default(false)->after('session_hash');
        });
    }

    public function down(): void
    {
        Schema::table('mobile_push_devices', function (Blueprint $table) {
            $table->dropColumn('tiho');
        });
    }
};
