<?php

namespace App\Support;

use App\Enums\BookingMode;
use App\Models\Booking;

/** Fichier calendrier (.ics) joint à la confirmation. */
final class IcsCalendar
{
    public static function forBooking(Booking $booking): string
    {
        $fmt = fn ($date) => $date->copy()->utc()->format('Ymd\THis\Z');
        $brand = config('ocdlive.brand');

        $location = $booking->mode === BookingMode::Presentiel
            ? config('ocdlive.contact.address')
            : 'En ligne (visioconférence)';

        $description = implode('\n', [
            'Inscription '.$booking->reference.' – '.$booking->package->name,
            $booking->modeLabel(),
            'Suivi : '.$booking->trackingUrl(),
            'Contact : '.config('ocdlive.contact.phone'),
        ]);

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//'.$brand.'//Inscriptions//FR',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:'.$booking->reference.'@eglise-shalom',
            'DTSTAMP:'.$fmt(now()),
            'DTSTART:'.$fmt($booking->starts_at),
            'DTEND:'.$fmt($booking->ends_at),
            'SUMMARY:'.self::escape('Événement '.$brand.' – '.$booking->business->name),
            'LOCATION:'.self::escape($location),
            'DESCRIPTION:'.self::escape($description, keepNewlines: true),
            'URL:'.$booking->trackingUrl(),
            'BEGIN:VALARM',
            'TRIGGER:-PT2H',
            'ACTION:DISPLAY',
            'DESCRIPTION:'.self::escape('Votre événement '.$brand.' commence dans 2 heures'),
            'END:VALARM',
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        return implode("\r\n", $lines)."\r\n";
    }

    private static function escape(string $value, bool $keepNewlines = false): string
    {
        $value = str_replace(['\\', ';', ','], ['\\\\', '\;', '\,'], $value);
        if ($keepNewlines) {
            $value = str_replace('\\\\n', '\n', $value);
        }

        return str_replace(["\r\n", "\n"], '\n', $value);
    }
}
