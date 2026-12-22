<?php

namespace App\Mail;

use App\Http\Controllers\ModeracijaController;
use App\Models\PrijavaSadrzaja;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Adminu: netko je prijavio recept; gumbi za odluku (potpisane poveznice). */
class PrijavaSadrzajaMail extends Mailable
{
    public function __construct(public PrijavaSadrzaja $prijava, public int $prijava_ukupno, public bool $sakriven) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: ($this->sakriven ? '⛔ Recept automatski sakriven: ' : '⚑ Prijavljen recept: ').$this->prijava->post->title);
    }

    public function content(): Content
    {
        $p = $this->prijava->load('post.user', 'user');

        return new Content(view: 'mail.prijava-sadrzaja', with: [
            'p' => $p,
            'ukupno' => $this->prijava_ukupno,
            'sakriven' => $this->sakriven,
            'poveznice' => ModeracijaController::poveznice($p),
            'receptUrl' => route('recept', $p->post->slug),
        ]);
    }
}
