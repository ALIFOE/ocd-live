<?php

namespace App\Support;

use App\Models\Booking;
use Illuminate\Http\Request;

/**
 * Accès à une inscription : propriétaire connecté, membre de l'équipe,
 * ou porteur de la clé de suivi (lien reçu par e-mail / WhatsApp, en-tête X-Booking-Key).
 * Toute autre demande reçoit un 404 pour ne pas révéler l'existence de la référence.
 */
final class BookingAccess
{
    public static function resolve(Request $request, string $reference, array $with = []): Booking
    {
        $booking = Booking::query()->with($with)->where('reference', strtoupper($reference))->firstOrFail();

        $user = $request->user() ?? $request->user('sanctum');
        if ($user && ($user->id === $booking->user_id || $user->isStaff())) {
            return $booking;
        }

        $key = $request->header('X-Booking-Key') ?? $request->query('cle') ?? $request->input('cle');
        abort_unless($booking->canBeViewedWithKey(is_string($key) ? $key : null), 404);

        return $booking;
    }
}
