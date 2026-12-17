<?php

namespace App\Notifications;

use App\Enums\BookingMode;
use App\Models\Booking;
use App\Notifications\Channels\WhatsAppChannel;
use App\Notifications\Channels\WhatsAppMessage;
use App\Support\IcsCalendar;
use App\Support\Money;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Messages envoyés au participant à chaque étape de son inscription. */
class BookingUpdate extends Notification implements ShouldQueue
{
    use Queueable;

    /** Étapes assez importantes pour un message WhatsApp en plus de l'e-mail. */
    private const WHATSAPP_EVENTS = [
        'payment_received', 'credit_used', 'confirmed', 'refused', 'cancelled', 'rescheduled', 'payment_rejected', 'slot_lost',
    ];

    public function __construct(public Booking $booking, public string $event, public ?string $detail = null)
    {
        $this->afterCommit();
    }

    public function via(object $notifiable): array
    {
        return in_array($this->event, self::WHATSAPP_EVENTS, true)
            ? ['mail', WhatsAppChannel::class]
            : ['mail'];
    }

    public function subject(): string
    {
        return match ($this->event) {
            'held' => 'Place bloquée '.config('ocdlive.hold_minutes').' min : finalisez votre paiement',
            'payment_submitted' => 'Paiement reçu, vérification en cours',
            'payment_received' => 'Paiement confirmé : votre inscription est en validation',
            'credit_used' => 'Inscription reçue : validation en cours',
            'confirmed' => 'Votre inscription est confirmée',
            'refused' => 'Votre inscription n’a pas été retenue',
            'cancelled' => 'Votre inscription est annulée',
            'rescheduled' => 'Votre événement a changé d’horaire',
            'payment_rejected' => 'Paiement non vérifié',
            'slot_lost' => 'Paiement reçu : choisissez une autre date',
            default => 'Votre inscription '.config('ocdlive.brand'),
        };
    }

    /** @return list<string> */
    public function lines(): array
    {
        $b = $this->booking->loadMissing(['package', 'payment', 'business']);
        $when = $b->scheduleLabel().' (heure de Lomé)';
        $operator = config('ocdlive.operator');

        return match ($this->event) {
            'held' => [
                "Votre place pour le {$when} vous est réservée pendant ".config('ocdlive.hold_minutes').' minutes.',
                'Montant : '.($b->payment ? $b->payment->formattedAmount() : Money::format($b->package->price, $b->package->currency))
                    .'. Payez par T-Money ou Flooz, puis saisissez la référence de transaction sur la page de votre inscription.',
            ],
            'payment_submitted' => [
                'Nous avons bien reçu la référence de votre paiement ('.($b->payment?->payer_reference ?? '—').').',
                "L’équipe {$operator} la vérifie : vous recevrez une confirmation très vite.",
            ],
            'payment_received', 'credit_used' => [
                "Votre inscription pour le {$when} est enregistrée.",
                "L’équipe {$operator} vérifie vos précisions puis confirme votre inscription.",
            ],
            'confirmed' => array_values(array_filter([
                "Rendez-vous le {$when}. ".$b->modeLabel().'.',
                'Présentez-vous avec votre référence '.$b->reference.' ; arrivez à l’heure indiquée.',
                $b->mode === BookingMode::Presentiel
                    ? 'Lieu : '.config('ocdlive.contact.address').'.'
                    : 'Faites le test de connexion (caméra, micro, débit) avant l’événement : '.$b->connectionTestUrl(),
            ])),
            'refused' => [
                "Votre inscription du {$when} n’a pas été retenue.",
                'Motif : '.($this->detail ?: 'non précisé').'.',
                'La place a été recréditée sur votre compte. Contactez-nous pour en parler.',
            ],
            'cancelled' => array_values(array_filter([
                "Votre inscription du {$when} est annulée.",
                $this->detail ? 'Motif : '.$this->detail.'.' : null,
                $b->credit_id ? 'Votre crédit d’inscription a été recrédité : vous pouvez choisir une autre date.' : null,
            ])),
            'rescheduled' => [
                "Nouvel horaire : {$when}.",
                $this->detail ? 'Ancien horaire : '.$this->detail.'.' : 'Merci de mettre à jour votre agenda.',
            ],
            'payment_rejected' => [
                'Nous n’avons pas retrouvé votre paiement sur notre relevé Mobile Money.',
                'Motif : '.($this->detail ?: 'référence introuvable').'.',
                'La place a été libérée. Écrivez-nous sur WhatsApp au '.config('ocdlive.contact.phone').' avec votre reçu si vous avez bien payé.',
            ],
            'slot_lost' => [
                'Votre paiement est bien reçu, mais la place a été reprise pendant le délai de paiement.',
                'Votre crédit d’inscription est disponible : connectez-vous pour choisir une nouvelle date.',
            ],
            default => [],
        };
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('['.config('ocdlive.brand').'] '.$this->subject().' · '.$this->booking->reference)
            ->greeting('Bonjour '.($notifiable->name ?? '').',');

        foreach ($this->lines() as $line) {
            $mail->line($line);
        }

        $mail->action($this->event === 'held' ? 'Finaliser le paiement' : 'Voir mon inscription', $this->booking->trackingUrl())
            ->salutation('L’équipe '.config('ocdlive.brand').' · '.config('ocdlive.operator'));

        if (in_array($this->event, ['confirmed', 'rescheduled'], true)) {
            $mail->attachData(IcsCalendar::forBooking($this->booking), 'evenement-'.$this->booking->reference.'.ics', [
                'mime' => 'text/calendar',
            ]);
        }

        return $mail;
    }

    public function toWhatsApp(object $notifiable): WhatsAppMessage
    {
        return new WhatsAppMessage(
            text: '*'.config('ocdlive.brand').' — '.$this->subject()."*\n"
                .implode("\n", $this->lines())."\n"
                .'Réf. '.$this->booking->reference.' · '.$this->booking->trackingUrl(),
            template: config('services.whatsapp.templates.'.$this->event),
            parameters: [$notifiable->name ?? '', $this->booking->reference, $this->booking->scheduleLabel()],
        );
    }
}
