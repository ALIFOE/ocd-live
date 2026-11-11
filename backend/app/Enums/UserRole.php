<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum UserRole: string implements HasLabel
{
    case Vendor = 'vendor';
    case Admin = 'admin';
    case Regisseur = 'regisseur';
    case Animateur = 'animateur';

    public function getLabel(): string
    {
        return match ($this) {
            self::Vendor => 'Vendeur (client OCD)',
            self::Admin => 'Administrateur',
            self::Regisseur => 'Régisseur',
            self::Animateur => 'Animateur / animatrice',
        };
    }

    public function isStaff(): bool
    {
        return $this !== self::Vendor;
    }
}
