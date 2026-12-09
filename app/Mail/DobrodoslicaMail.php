<?php

namespace App\Mail;

use App\Http\Controllers\SiteController;
use App\Models\Post;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Pozdravni mail svakom novom korisniku (web, aplikacija, e-mail ili Google). */
class DobrodoslicaMail extends Mailable
{
    public function __construct(public User $korisnik) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Dobro došao/la na Kulinar.app 🍲',
            replyTo: [new Address('kulinar@kulinar.app', 'Kulinar.app')],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.dobrodoslica', with: [
            'ime' => trim(strtok((string) $this->korisnik->name, ' ')) ?: 'kuharu',
            'kalkulatori' => collect(SiteController::najposjecenijiKalkulatori(3))
                ->map(fn (string $naziv, string $slug) => ['naziv' => SiteController::KALKULATORI[$slug]['naziv'], 'ico' => SiteController::KALKULATORI[$slug]['ico'], 'opis' => SiteController::KALKULATORI[$slug]['opis'], 'url' => url('/kalkulatori/'.$slug)])
                ->values()->all(),
            'recepti' => Post::where('published', true)->latest('published_at')->take(3)->get(['title', 'slug', 'image']),
        ]);
    }
}
