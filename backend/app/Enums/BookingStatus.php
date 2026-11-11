<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/**
 * Machine à états d'une réservation (section 7 du cadrage).
 *
 * pending_payment ─► payment_submitted ─► to_validate ─► confirmed ─► ready ─► live ─► completed
 *        │                   │                  │             │
 *        ▼                   ▼                  ▼             ▼
 *     expired            cancelled           refused      cancelled
 */
enum BookingStatus: string implements HasColor, HasLabel
{
    case PendingPayment = 'pending_payment';
    case PaymentSubmitted = 'payment_submitted';
    case ToValidate = 'to_validate';
    case Confirmed = 'confirmed';
    case Ready = 'ready';
    case Live = 'live';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case Expired = 'expired';
    case Refused = 'refused';

    public function getLabel(): string
    {
        return match ($this) {
            self::PendingPayment => 'En attente de paiement',
            self::PaymentSubmitted => 'Paiement à vérifier',
            self::ToValidate => 'À valider',
            self::Confirmed => 'Confirmé',
            self::Ready => 'Prêt',
            self::Live => 'En direct',
            self::Completed => 'Terminé',
            self::Cancelled => 'Annulé',
            self::Expired => 'Expiré',
            self::Refused => 'Refusé',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::PendingPayment, self::PaymentSubmitted => 'warning',
            self::ToValidate => 'info',
            self::Confirmed, self::Ready => 'success',
            self::Live, self::Refused => 'danger',
            self::Completed, self::Cancelled, self::Expired => 'gray',
        };
    }

    /** Couleur utilisée par le site public (badges Bootstrap). */
    public function badgeClass(): string
    {
        return 'status-'.str_replace('_', '-', $this->value);
    }

    /** La réservation occupe-t-elle (encore) le studio ? */
    public function holdsSlot(): bool
    {
        return ! in_array($this, [self::Cancelled, self::Expired, self::Refused], true);
    }

    public function isCancellable(): bool
    {
        return in_array($this, [
            self::PendingPayment, self::PaymentSubmitted, self::ToValidate, self::Confirmed, self::Ready,
        ], true);
    }

    /** Statuts qui comptent comme « réservation ferme » pour le planning. */
    public static function scheduled(): array
    {
        return [self::ToValidate, self::Confirmed, self::Ready, self::Live];
    }

    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->getLabel();
        }

        return $options;
    }
}
