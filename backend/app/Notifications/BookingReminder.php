<?php

namespace App\Notifications;

use App\Enums\BookingMode;
use App\Models\Booking;
use App\Notifications\Channels\WhatsAppChannel;
use App\Notifications\Channels\WhatsAppMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Rappels J-3, J-1 et H-2 (avec lien de test de connexion pour la participation en ligne). */
class BookingReminder extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Booking $booking, public string $key) {}

    public function via(object $notifiable): array
    {
        return ['mail', WhatsAppChannel::class];
    }

    private function when(): string
    {
        return match ($this->key) {
            'j3' => 'dans 3 jours',
            'j1' => 'demain',
            'h2' => 'dans 2 heures',
            default => 'bientôt',
        };
    }

    /** @return list<string> */
    private function lines(): array
    {
        $b = $this->booking;
        $lines = ['Votre participation à l’événement '.config('ocdlive.brand').' a lieu '.$this->when().' : '.$b->scheduleLabel().' (heure de Lomé).'];

        if ($b->mode === BookingMode::Distance) {
            $lines[] = $b->connection_tested_at
                ? 'Test de connexion réussi le '.$b->connection_tested_at->format('d/m à H\hi').'. Gardez votre appareil chargé et branché.'
                : 'Test de connexion conseillé (caméra, micro, débit) : '.$b->connectionTestUrl();
        } else {
            $lines[] = 'Lieu : '.config('ocdlive.contact.address').'. Arrivez 20 minutes avant.';
        }

        $lines[] = match ($this->key) {
            'j3' => 'Merci de confirmer votre présence et d’organiser votre trajet.',
            'j1' => 'Préparez votre Bible, un carnet et votre eau ; relisez le thème de l’événement.',
            default => 'Tout est prêt de notre côté. À tout à l’heure !',
        };

        return $lines;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('['.config('ocdlive.brand').'] Rappel : votre événement '.$this->when().' · '.$this->booking->reference)
            ->greeting('Bonjour '.($notifiable->name ?? '').',');

        foreach ($this->lines() as $line) {
            $mail->line($line);
        }

        return $mail->action('Voir mon inscription', $this->booking->trackingUrl());
    }

    public function toWhatsApp(object $notifiable): WhatsAppMessage
    {
        return new WhatsAppMessage(
            text: '*Rappel '.config('ocdlive.brand')."*\n".implode("\n", $this->lines()),
            template: config('services.whatsapp.templates.reminder'),
            parameters: [$notifiable->name ?? '', $this->when(), $this->booking->scheduleLabel()],
        );
    }
}
