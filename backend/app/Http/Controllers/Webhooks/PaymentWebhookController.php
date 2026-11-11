<?php

namespace App\Http\Controllers\Webhooks;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\WebhookEvent;
use App\Services\Booking\BookingService;
use App\Services\Payments\InvalidWebhookException;
use App\Services\Payments\PaymentManager;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Notifications des agrégateurs. Règles : signature vérifiée, contre-vérification
 * par API dans le driver, chaque événement traité une seule fois, montant contrôlé.
 */
class PaymentWebhookController extends Controller
{
    public function __invoke(Request $request, string $provider, PaymentManager $payments, BookingService $bookings): JsonResponse
    {
        abort_unless($payments->has($provider), 404);

        try {
            $result = $payments->driver($provider)->parseWebhook($request);
        } catch (InvalidWebhookException $e) {
            Log::warning("Webhook {$provider} rejeté : ".$e->getMessage(), ['ip' => $request->ip()]);

            return response()->json(['ok' => false], 403);
        }

        if (! $result) {
            return response()->json(['ok' => true]);
        }

        try {
            $event = WebhookEvent::create([
                'provider' => $provider,
                'event_key' => $result->eventKey,
                'payload' => $result->payload,
            ]);
        } catch (UniqueConstraintViolationException) {
            return response()->json(['ok' => true, 'duplicate' => true]);
        }

        $payment = Payment::query()
            ->where('provider', $provider)
            ->where('reference', $result->paymentReference)
            ->first();

        $outcome = match (true) {
            ! $payment => 'unknown_payment',
            ! $result->paid => 'not_paid',
            $result->amount !== null && $result->amount < $payment->amount => 'amount_mismatch',
            $result->currency !== null && strtoupper($result->currency) !== strtoupper($payment->currency) => 'currency_mismatch',
            default => 'paid',
        };

        try {
            if ($outcome === 'paid') {
                $bookings->confirmPayment($payment, null, $result->providerReference, $result->method);
            } elseif ($outcome === 'not_paid' && $payment->status === PaymentStatus::Pending) {
                $payment->update(['status' => PaymentStatus::Failed]);
            } elseif (in_array($outcome, ['amount_mismatch', 'currency_mismatch'], true)) {
                Log::error("Webhook {$provider} : {$outcome}", ['payment' => $payment->reference, 'amount' => $result->amount]);
            }
        } catch (Throwable $e) {
            // Échec de traitement : on oublie l'événement pour que la relance de l'agrégateur soit retraitée.
            $event->delete();
            throw $e;
        }

        $event->update(['result' => $outcome, 'processed_at' => now()]);

        return response()->json(['ok' => true]);
    }
}
