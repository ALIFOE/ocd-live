<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\Payment;
use App\Models\User;
use App\Services\Booking\AvailabilityService;
use App\Services\Booking\BookingService;
use Illuminate\Database\Seeder;

/**
 * Données de démonstration (local uniquement) : php artisan db:seed --class=DemoSeeder
 * Crée quelques inscriptions à différents états pour visualiser l’administration.
 * Nécessite d’avoir lancé DatabaseSeeder avant.
 */
class DemoSeeder extends Seeder
{
    public function run(BookingService $bookings, AvailabilityService $availability): void
    {
        if (app()->isProduction()) {
            $this->command?->error('DemoSeeder refusé en production.');

            return;
        }

        if (! Package::query()->exists()) {
            $this->command?->error('Lancez d’abord : php artisan db:seed');

            return;
        }

        $participants = [
            ['Ama Kossi', 'ama@example.com', '+228 90 11 22 33', 'Église locale de Bè', 'Membre', 'presentiel', 'TG', 'Participation à la veillée de prière'],
            ['Koffi Mensah', 'koffi@example.com', '+228 91 44 55 66', 'Groupe des jeunes SHALOM', 'Responsable jeunesse', 'presentiel', 'TG', 'Inscription pour 2 jeunes'],
            ['Grâce Adjo', 'grace@example.com', '+228 92 77 88 99', 'Église locale d’Aflao', 'Choriste', 'presentiel', 'TG', 'Participation à la formation chorale'],
            ['Samuel Doe', 'samuel@example.com', '+33 6 12 34 56 78', 'Diaspora — Europe', 'Membre', 'distance', 'FR', 'Suivi en ligne du séminaire'],
        ];

        $preferred = [
            'inscription-simple', 'inscription-couple', 'retraite-jeunes', 'participation-en-ligne',
        ];

        $admin = User::query()->where('role', 'admin')->first();
        $packages = Package::query()->active()->get()->keyBy('slug');
        $day = $availability->openingDate();
        $i = 0;

        foreach ($participants as [$name, $email, $phone, $business, $activity, $mode, $country, $products]) {
            $slug = $preferred[$i] ?? 'inscription-simple';
            $package = $packages[$slug] ?? $packages->first();
            if (! $package) {
                $i++;

                continue;
            }

            $mode = in_array($mode, $package->modes ?? [], true) ? $mode : ($package->modes[0] ?? 'presentiel');

            $slots = [];
            for ($offset = 0; $offset < 7 && $slots === []; $offset++) {
                $slots = array_values(array_filter(
                    $availability->slotsForDate($day->addDays($i + $offset)),
                    fn ($s) => $s['available'],
                ));
            }
            if ($slots === []) {
                $i++;

                continue;
            }

            $booking = $bookings->hold([
                'mode' => $mode,
                'starts_at' => $slots[0]['starts_at']->toIso8601String(),
                'package' => $package->slug,
                'country' => $country,
                'products' => $products,
                'contact' => ['name' => $name, 'email' => $email, 'phone' => $phone],
                'business' => [
                    'name' => $business, 'activity' => $activity, 'address' => '[Adresse à compléter], Lomé',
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

        $this->command?->info('Inscriptions de démonstration créées.');
    }
}
