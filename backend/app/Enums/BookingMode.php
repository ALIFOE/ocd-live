<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum BookingMode: string implements HasColor, HasLabel
{
    case Presentiel = 'presentiel';
    case Distance = 'distance';

    public function getLabel(): string
    {
        return match ($this) {
            self::Presentiel => 'Présentiel',
            self::Distance => 'À distance',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Presentiel => 'primary',
            self::Distance => 'info',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Presentiel => 'Vous venez au studio à Lomé : caméras, lumière et régie sont prêtes.',
            self::Distance => 'Vous restez chez vous : une animatrice au studio vous accompagne en direct.',
        };
    }
}
