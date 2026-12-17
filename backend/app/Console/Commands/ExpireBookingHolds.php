<?php

namespace App\Console\Commands;

use App\Services\Booking\BookingService;
use Illuminate\Console\Command;

class ExpireBookingHolds extends Command
{
    protected $signature = 'bookings:expire-holds';

    protected $description = 'Libère les places dont le délai de paiement (10 min) est dépassé';

    public function handle(BookingService $bookings): int
    {
        $count = $bookings->expireStaleHolds();
        if ($count > 0) {
            $this->info("{$count} place(s) libérée(s).");
        }

        return self::SUCCESS;
    }
}
