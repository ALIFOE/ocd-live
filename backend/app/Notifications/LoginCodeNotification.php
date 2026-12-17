<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoginCodeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $code) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Votre code de connexion '.config('ocdlive.brand').' : '.$this->code)
            ->greeting('Votre code de connexion')
            ->line('Saisissez ce code pour accéder à votre espace membre :')
            ->line('**'.$this->code.'**')
            ->line('Il est valable 10 minutes. Si vous n’avez rien demandé, ignorez ce message.');
    }
}
