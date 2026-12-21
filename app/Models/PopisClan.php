<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Član podijeljenog popisa (user_id null = pozvan e-mailom, poveže se kad se registrira). */
class PopisClan extends Model
{
    protected $table = 'popis_clanovi';

    protected $fillable = ['popis_id', 'user_id', 'email'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
