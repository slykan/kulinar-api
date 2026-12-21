<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Stavka popisa za kupnju (iz recepta ili upisana ručno). */
class PopisStavka extends Model
{
    protected $table = 'popis_stavke';

    protected $fillable = ['user_id', 'popis_id', 'post_id', 'recept', 'tekst', 'kupljeno', 'kupio_id', 'kupljeno_at'];

    protected $casts = ['kupljeno' => 'boolean', 'kupljeno_at' => 'datetime'];

    public function dodao()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
