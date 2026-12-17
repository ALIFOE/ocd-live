<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use App\Models\User;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactMessageReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public ContactMessage $message) {}

    public function via(object $notifiable): array
    {
        return $notifiable instanceof User ? ['database'] : ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $m = $this->message;

        return (new MailMessage)
            ->subject('['.config('ocdlive.brand').'] Nouveau message : '.($m->subject ?: $m->name))
            ->replyTo($m->email ?: config('mail.from.address'))
            ->line('De : '.$m->name.' · '.($m->email ?: '—').' · '.($m->phone ?: '—'))
            ->line($m->message);
    }

    public function toDatabase(object $notifiable): array
    {
        return FilamentNotification::make()
            ->title('Nouveau message de '.$this->message->name)
            ->body(str($this->message->message)->limit(120)->toString())
            ->icon('heroicon-o-envelope')
            ->getDatabaseMessage();
    }
}
