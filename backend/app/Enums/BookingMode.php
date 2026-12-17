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
            self::Presentiel => 'Sur place',
            self::Distance => 'En ligne',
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
            self::Presentiel => 'Vous participez à l’événement sur place, au lieu indiqué.',
            self::Distance => 'Vous participez à distance (visioconférence) : le lien vous est envoyé après confirmation.',
        };
    }
}
