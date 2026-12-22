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
        'apple_refresh_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'push_obavijesti' => 'boolean',
            'apple_refresh_token' => 'encrypted',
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

    /** Svaki novi korisnik (web, aplikacija, e-mail ili Google) dobije pozdravni mail; admin (MAIL_ADMIN) skrivenu kopiju. Šalje se nakon odgovora. */
    protected static function booted(): void
    {
        static::created(function (User $user): void {
            if (! $user->email || $user->email === self::UREDNISTVO_EMAIL) {
                return;
            }
            dispatch(function () use ($user): void {
                try {
                    $mail = \Illuminate\Support\Facades\Mail::to($user->email);
                    if ($admin = config('mail.admin')) {
                        $mail->bcc($admin);
                    }
                    $mail->send(new \App\Mail\DobrodoslicaMail($user));
                } catch (\Throwable $e) {
                    report($e);
                }
            })->afterResponse();
        });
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

    /** Kuhari koje je korisnik blokirao: njihove recepte više ne vidi. */
    public function blokirani()
    {
        return $this->belongsToMany(User::class, 'blokade', 'user_id', 'blokiran_id')->withTimestamps();
    }
}
