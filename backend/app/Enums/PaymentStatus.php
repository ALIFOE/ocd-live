<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PaymentStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';       // créé, en attente d'action du client
    case Submitted = 'submitted';   // référence Mobile Money saisie, à vérifier
    case Paid = 'paid';
    case Failed = 'failed';
    case Rejected = 'rejected';     // référence invalide après vérification
    case Expired = 'expired';
    case Refunded = 'refunded';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'En attente',
            self::Submitted => 'À vérifier',
            self::Paid => 'Payé',
            self::Failed => 'Échoué',
            self::Rejected => 'Rejeté',
            self::Expired => 'Expiré',
            self::Refunded => 'Remboursé',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending, self::Submitted => 'warning',
            self::Paid => 'success',
            self::Failed, self::Rejected => 'danger',
            self::Expired, self::Refunded => 'gray',
        };
    }
}
