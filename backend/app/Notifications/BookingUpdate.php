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

/** Messages envoyés au vendeur à chaque étape de sa réservation. */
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
            'held' => 'Créneau bloqué '.config('ocdlive.hold_minutes').' min : finalisez votre paiement',
            'payment_submitted' => 'Paiement reçu, vérification en cours',
            'payment_received' => 'Paiement confirmé : votre live est en validation',
            'credit_used' => 'Réservation reçue : votre live est en validation',
            'confirmed' => 'Votre live est confirmé',
            'refused' => 'Votre réservation n’a pas été retenue',
            'cancelled' => 'Votre réservation est annulée',
            'rescheduled' => 'Votre live a changé d’horaire',
            'payment_rejected' => 'Paiement non vérifié',
            'slot_lost' => 'Paiement reçu : choisissez un nouveau créneau',
            default => 'Votre réservation '.config('ocdlive.brand'),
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
                "Votre créneau du {$when} vous est réservé pendant ".config('ocdlive.hold_minutes').' minutes.',
                'Montant : '.($b->payment ? $b->payment->formattedAmount() : Money::format($b->package->price, $b->package->currency))
                    .'. Payez par T-Money ou Flooz, puis saisissez la référence de transaction sur la page de votre réservation.',
            ],
            'payment_submitted' => [
                'Nous avons bien reçu la référence de votre paiement ('.($b->payment?->payer_reference ?? '—').').',
                "L’équipe {$operator} la vérifie : vous recevrez une confirmation très vite.",
            ],
            'payment_received', 'credit_used' => [
                "Votre live du {$when} est enregistré.",
                "L’équipe {$operator} vérifie maintenant les produits que vous allez présenter, puis confirme votre séance.",
            ],
            'confirmed' => array_values(array_filter([
                "Rendez-vous le {$when}. ".$b->modeLabel().'.',
                'Préparez vos produits, leurs prix, votre numéro de téléphone et votre adresse : ils seront affichés à l’écran pendant le direct.',
                $b->mode === BookingMode::Presentiel
                    ? 'Arrivez 20 minutes avant au studio : '.config('ocdlive.contact.address').'.'
                    : 'Faites le test de connexion (caméra, micro, débit) la veille du live : '.$b->connectionTestUrl(),
            ])),
            'refused' => [
                "Votre réservation du {$when} n’a pas été retenue.",
                'Motif : '.($this->detail ?: 'non précisé').'.',
                'La séance a été recréditée sur votre compte. Contactez-nous pour un remboursement ou pour en parler.',
            ],
            'cancelled' => array_values(array_filter([
                "Votre réservation du {$when} est annulée.",
                $this->detail ? 'Motif : '.$this->detail.'.' : null,
                $b->credit_id ? 'La séance a été recréditée sur votre compte : vous pouvez réserver un autre créneau.' : null,
            ])),
            'rescheduled' => [
                "Nouvel horaire : {$when}.",
                $this->detail ? 'Ancien horaire : '.$this->detail.'.' : 'Merci de mettre à jour votre agenda.',
            ],
            'payment_rejected' => [
                'Nous n’avons pas retrouvé votre paiement sur notre relevé Mobile Money.',
                'Motif : '.($this->detail ?: 'référence introuvable').'.',
                'Le créneau a été libéré. Écrivez-nous sur WhatsApp au '.config('ocdlive.contact.phone').' avec votre reçu si vous avez bien payé.',
            ],
            'slot_lost' => [
                'Votre paiement est bien reçu, mais le créneau a été repris pendant le délai de paiement.',
                'Votre séance est créditée sur votre compte : connectez-vous pour choisir un nouvel horaire.',
            ],
            default => [],
        };
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('[OCD Live] '.$this->subject().' · '.$this->booking->reference)
            ->greeting('Bonjour '.($notifiable->name ?? '').',');

        foreach ($this->lines() as $line) {
            $mail->line($line);
        }

        $mail->action($this->event === 'held' ? 'Finaliser le paiement' : 'Voir ma réservation', $this->booking->trackingUrl())
            ->salutation('L’équipe '.config('ocdlive.brand').' · '.config('ocdlive.operator'));

        if (in_array($this->event, ['confirmed', 'rescheduled'], true)) {
            $mail->attachData(IcsCalendar::forBooking($this->booking), 'live-'.$this->booking->reference.'.ics', [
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
