<?php

namespace App\Support;

final class Money
{
    /** 15000, 'XOF' → « 15 000 FCFA ». Le XOF et le XAF n'ont pas de centimes. */
    public static function format(int $amount, string $currency = 'XOF'): string
    {
        $label = match (strtoupper($currency)) {
            'XOF', 'XAF' => 'FCFA',
            'EUR' => '€',
            'USD' => '$',
            default => strtoupper($currency),
        };

        return number_format($amount, 0, ',', "\u{202F}").' '.$label;
    }
}
