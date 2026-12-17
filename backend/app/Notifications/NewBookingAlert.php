<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Models\User;
use App\Notifications\Channels\WhatsAppChannel;
use App\Notifications\Channels\WhatsAppMessage;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Alerte interne pour l'équipe de l'église : qui, quelle église locale / groupe,
 * quel jour, quelle heure, sur place ou en ligne.
 */
class NewBookingAlert extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Booking $booking, public string $context)
    {
        $this->afterCommit();
    }

    public function via(object $notifiable): array
    {
        if ($notifiable instanceof User) {
            return ['database'];
        }

        return ['mail', WhatsAppChannel::class];
    }

    public function title(): string
    {
        $name = $this->booking->business->name;

        return match ($this->context) {
            'payment_submitted' => "Paiement à vérifier — {$name}",
            'paid' => "Nouvelle inscription payée — {$name}",
            'credit' => "Nouvelle inscription (crédit) — {$name}",
            'slot_lost' => "Paiement reçu, place reprise — {$name}",
            default => "Inscription — {$name}",
        };
    }

    /** @return list<string> */
    public function details(): array
    {
        $b = $this->booking->loadMissing(['user', 'business', 'package', 'payment']);

        $lines = [
            'Réf. '.$b->reference.' · '.$b->user->name.' · '.$b->business->name.' ('.$b->business->activity.')',
            $b->scheduleLabel().' (heure de Lomé)',
            $b->modeLabel(),
            'Formule : '.$b->package->name,
            'Téléphone : '.($b->user->phone ?: $b->business->public_phone),
        ];

        if ($b->payment && $b->payment->payer_reference) {
            $lines[] = 'Mobile Money : '.$b->payment->methodLabel().' · réf. '.$b->payment->payer_reference
                .' · '.$b->payment->formattedAmount().' · payeur '.$b->payment->payer_phone;
        }

        return $lines;
    }

    public function adminUrl(): string
    {
        return url('/admin/bookings/'.$this->booking->reference);
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)->subject('['.config('ocdlive.brand').'] '.$this->title())->greeting($this->title());
        foreach ($this->details() as $line) {
            $mail->line($line);
        }

        return $mail->action('Ouvrir dans l’administration', $this->adminUrl());
    }

    public function toWhatsApp(object $notifiable): WhatsAppMessage
    {
        return new WhatsAppMessage(
            text: '🔴 '.$this->title()."\n".implode("\n", $this->details())."\n".$this->adminUrl(),
            template: config('services.whatsapp.templates.admin_alert'),
            parameters: [$this->title(), $this->booking->scheduleLabel(), $this->booking->modeLabel()],
        );
    }

    public function toDatabase(object $notifiable): array
    {
        return FilamentNotification::make()
            ->title($this->title())
            ->body(implode("\n", array_slice($this->details(), 1, 3)))
            ->icon('heroicon-o-video-camera')
            ->iconColor($this->context === 'payment_submitted' ? 'warning' : 'success')
            ->actions([
                Action::make('voir')->label('Ouvrir')->url($this->adminUrl()),
            ])
            ->getDatabaseMessage();
    }
}
