<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\Payment;
use App\Services\Booking\AvailabilityService;
use App\Services\Booking\BookingService;
use Illuminate\Database\Seeder;

/**
 * Données de démonstration (local uniquement) : php artisan db:seed --class=DemoSeeder
 * Crée quelques réservations à différents états pour visualiser l'administration.
 */
class DemoSeeder extends Seeder
{
    public function run(BookingService $bookings, AvailabilityService $availability): void
    {
        if (app()->isProduction()) {
            $this->command?->error('DemoSeeder refusé en production.');

            return;
        }

        $vendors = [
            ['Ama Mensah', 'ama@example.com', '+228 90 11 22 33', 'Ama Beauté', 'Cosmétiques naturels', 'presentiel', 'TG', 'Beurre de karité, savon noir, huiles'],
            ['Koffi Agbeko', 'koffi@example.com', '+228 91 44 55 66', 'Koffi Tissus', 'Pagnes et wax', 'presentiel', 'TG', 'Pagnes wax, kente, tissus brodés'],
            ['Brice Ndzana', 'brice@example.com', '+237 6 77 88 99 00', 'Ndzana Électro', 'Électronique', 'distance', 'CM', 'Téléphones reconditionnés, accessoires'],
            ['Fatou Diallo', 'fatou@example.com', '+33 6 12 34 56 78', 'Saveurs de Fatou', 'Épicerie fine', 'distance', 'FR', 'Épices, bissap, gingembre séché'],
        ];

        $admin = \App\Models\User::query()->where('role', 'admin')->first();
        $packages = Package::query()->active()->get()->keyBy('slug');
        $day = $availability->openingDate();
        $i = 0;

        foreach ($vendors as [$name, $email, $phone, $business, $activity, $mode, $country, $products]) {
            $slots = array_values(array_filter($availability->slotsForDate($day->addDays($i)), fn ($s) => $s['available']));
            if ($slots === []) {
                $i++;

                continue;
            }

            $booking = $bookings->hold([
                'mode' => $mode,
                'starts_at' => $slots[0]['starts_at']->toIso8601String(),
                'package' => $mode === 'distance' && $i % 2 ? 'distance-animatrice' : ($i === 1 ? 'pack-4-seances' : 'seance-unique'),
                'country' => $country,
                'products' => $products,
                'contact' => ['name' => $name, 'email' => $email, 'phone' => $phone],
                'business' => [
                    'name' => $business, 'activity' => $activity, 'address' => 'Quartier Bè, Lomé',
                    'city' => 'Lomé', 'public_phone' => $phone, 'whatsapp' => $phone,
                ],
            ]);

            // États variés pour la démonstration.
            if ($i >= 1) {
                $bookings->submitManualPayment($booking, 'tmoney', $phone, 'TM'.random_int(10000000, 99999999));
            }
            if ($i >= 2 && $admin) {
                $bookings->confirmPayment(Payment::find($booking->payment_id), $admin);
            }
            if ($i >= 3 && $admin) {
                $bookings->validate($booking->refresh(), $admin);
            }
            $i++;
        }

        $this->command?->info('Réservations de démonstration créées.');
    }
}
