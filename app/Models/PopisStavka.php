<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Stavka popisa za kupnju (iz recepta ili upisana ručno). */
class PopisStavka extends Model
{
    protected $table = 'popis_stavke';

    protected $fillable = ['user_id', 'post_id', 'recept', 'tekst', 'kupljeno', 'kupljeno_at'];

    protected $casts = ['kupljeno' => 'boolean', 'kupljeno_at' => 'datetime'];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
