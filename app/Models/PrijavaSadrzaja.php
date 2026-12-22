<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Prijava neprimjerenog recepta; admin odlučuje preko potpisane poveznice iz maila. */
class PrijavaSadrzaja extends Model
{
    protected $table = 'prijave_sadrzaja';

    protected $fillable = ['post_id', 'user_id', 'ip', 'razlog', 'poruka', 'status', 'rijeseno_at'];

    protected $casts = ['rijeseno_at' => 'datetime'];

    public const RAZLOZI = [
        'uvredljivo' => 'Uvredljiv ili mrzilački sadržaj',
        'neprimjereno' => 'Neprimjerena slika ili tekst',
        'spam' => 'Reklama ili spam',
        'opasno' => 'Opasno ili štetno (npr. nejestivo, otrovno)',
        'autorska' => 'Tuđi recept ili slika bez dopuštenja',
        'ostalo' => 'Nešto drugo',
    ];

    /** Toliko različitih prijava sakrije recept odmah, prije nego admin pogleda. */
    public const AUTOMATSKI_SAKRIJ = 3;

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function razlogTekst(): string
    {
        return self::RAZLOZI[$this->razlog] ?? $this->razlog;
    }
}
