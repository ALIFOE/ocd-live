<?php

namespace App\Console\Commands;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Notifications\BookingReminder;
use Illuminate\Console\Command;
use Throwable;

/**
 * Rappels J-3, J-1 et H-2. Une inscription prise tardivement ne reçoit que
 * le rappel le plus proche (pas trois messages d'un coup).
 */
class SendBookingReminders extends Command
{
    protected $signature = 'bookings:send-reminders';

    protected $description = 'Envoie les rappels automatiques avant chaque événement';

    public function handle(): int
    {
        $thresholds = config('ocdlive.reminders'); // ['j3' => 4320, 'j1' => 1440, 'h2' => 120]
        asort($thresholds); // du plus proche au plus lointain
        $sent = 0;

        Booking::query()
            ->with(['user', 'business', 'package'])
            ->whereIn('status', [BookingStatus::Confirmed->value, BookingStatus::Ready->value])
            ->where('starts_at', '>', now())
            ->where('starts_at', '<=', now()->addMinutes(max($thresholds)))
            ->chunkById(100, function ($bookings) use ($thresholds, &$sent) {
                foreach ($bookings as $booking) {
                    $minutesLeft = now()->diffInMinutes($booking->starts_at, true);
                    $already = $booking->reminders_sent ?? [];

                    // Rappel le plus urgent applicable.
                    $key = collect($thresholds)->filter(fn ($m) => $minutesLeft <= $m)->keys()->first();
                    if (! $key || in_array($key, $already, true)) {
                        continue;
                    }

                    try {
                        $booking->user->notify(new BookingReminder($booking, $key));
                    } catch (Throwable $e) {
                        report($e);

                        continue;
                    }

                    // Ce rappel et tous les rappels plus lointains sont considérés comme envoyés.
                    $covered = collect($thresholds)->filter(fn ($m) => $m >= $thresholds[$key])->keys()->all();
                    $booking->update(['reminders_sent' => array_values(array_unique([...$already, ...$covered]))]);
                    $sent++;
                }
            });

        if ($sent > 0) {
            $this->info("{$sent} rappel(s) envoyé(s).");
        }

        return self::SUCCESS;
    }
}
