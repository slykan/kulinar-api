<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'avatar',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'push_obavijesti' => 'boolean',
        ];
    }

    /** Mail za novu lozinku na hrvatskom. */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new \App\Notifications\NovaLozinka($token));
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    /** Račun uredništva (recepti Kulinar.app): slika profila je logo. */
    public const UREDNISTVO_EMAIL = 'urednistvo@kulinar.app';

    /** Slika profila za prikaz uz recepte; null = prikaži prvo slovo imena. */
    public function slikaUrl(): ?string
    {
        return $this->avatar ?: ($this->email === self::UREDNISTVO_EMAIL ? '/icons/Icon-192.png' : null);
    }

    /** Javna stranica autora s njegovim receptima, npr. /kuhari/12-alan-fadljevic. */
    public function profilUrl(): string
    {
        return '/kuhari/'.$this->id.'-'.(\Illuminate\Support\Str::slug($this->name) ?: 'kuhar');
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    public function bookmarkedPosts()
    {
        return $this->belongsToMany(Post::class, 'bookmarks');
    }
}
