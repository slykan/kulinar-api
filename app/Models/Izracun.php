<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Spremljeni izračun kalkulatora: vrijednosti polja (id => vrijednost) za ponovno otvaranje. */
class Izracun extends Model
{
    protected $table = 'izracuni';

    protected $fillable = ['user_id', 'slug', 'naziv', 'vrijednosti'];

    protected $casts = ['vrijednosti' => 'array'];
}
