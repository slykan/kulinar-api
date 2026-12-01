<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NovaLozinka extends Notification
{
    public function __construct(private string $token) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('lozinka.nova', ['token' => $this->token, 'email' => $notifiable->getEmailForPasswordReset()]);

        return (new MailMessage)
            ->subject('Nova lozinka za Kulinar.app')
            ->greeting('Bok '.$notifiable->name.',')
            ->line('Zatražena je nova lozinka za tvoj račun na Kulinar.app.')
            ->action('Postavi novu lozinku', $url)
            ->line('Poveznica vrijedi 60 minuta. Ako nisi ti zatražio novu lozinku, samo zanemari ovaj mail, stara lozinka ostaje ista.')
            ->salutation('Kulinar.app');
    }
}
