<?php

namespace App\Services\Tracking;

use App\Models\TrackingEvent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Enregistre les signaux de comportement (vues, clics Appeler/WhatsApp,
 * étapes de réservation). Ne doit jamais casser le parcours : erreurs avalées.
 */
class Tracker
{
    public const TYPES = [
        'page_view', 'mode_selected', 'day_viewed', 'slot_selected', 'package_selected',
        'booking_held', 'payment_submitted', 'payment_paid', 'booking_confirmed', 'booking_cancelled',
        'cta_call', 'cta_whatsapp', 'cta_directions', 'connection_test',
    ];

    public function record(
        string $type,
        ?Model $subject = null,
        array $properties = [],
        ?int $userId = null,
        string $channel = 'web',
        ?string $sessionId = null,
    ): void {
        try {
            TrackingEvent::create([
                'type' => $type,
                'subject_type' => $subject?->getMorphClass(),
                'subject_id' => $subject?->getKey(),
                'properties' => $properties ?: null,
                'user_id' => $userId ?? auth()->id(),
                'channel' => $channel,
                'session_id' => $sessionId,
            ]);
        } catch (Throwable $e) {
            Log::warning('Tracking ignoré : '.$e->getMessage());
        }
    }
}
