<?php

namespace App\Mail;

use App\Models\Popis;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Poziv na zajednički popis za kupnju. */
class PopisPozivMail extends Mailable
{
    public function __construct(public User $tko, public Popis $popis, public bool $imaRacun) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->tko->name.' dijeli s tobom popis za kupnju „'.$this->popis->naziv.'”',
            replyTo: [new Address('kulinar@kulinar.app', 'Kulinar.app')],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.popis-poziv', with: [
            'ime' => $this->tko->name,
            'naziv' => $this->popis->naziv,
            'imaRacun' => $this->imaRacun,
            'url' => $this->imaRacun
                ? route('moj-kulinar', ['tab' => 'popis', 'popis' => $this->popis->id])
                : route('registracija'),
        ]);
    }
}
