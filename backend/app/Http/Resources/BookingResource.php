<?php

namespace App\Http\Resources;

use App\Enums\BookingMode;
use App\Services\Payments\ManualGateway;
use App\Services\Payments\PaymentManager;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Représentation d'une inscription pour le site et l'application mobile.
 * N'est servie qu'au propriétaire (connecté ou porteur de la clé de suivi).
 *
 * @mixin \App\Models\Booking
 */
class BookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $payment = $this->relationLoaded('payment') ? $this->payment : null;
        $needsPayment = $this->needsPayment();

        return [
            'reference' => $this->reference,
            'access_key' => $this->access_key,
            'status' => ['value' => $this->status->value, 'label' => $this->status->getLabel()],
            'mode' => ['value' => $this->mode->value, 'label' => $this->mode->getLabel()],
            'country' => $this->country,
            'country_name' => $this->countryName(),
            'starts_at' => $this->starts_at->toIso8601ZuluString(),
            'ends_at' => $this->ends_at->toIso8601ZuluString(),
            'local' => [
                'timezone' => config('ocdlive.studio_timezone'),
                'date' => $this->localStart()->format('Y-m-d'),
                'start' => $this->localStart()->format('H:i'),
                'end' => $this->localEnd()->format('H:i'),
                'label' => $this->scheduleLabel(),
            ],
            'hold_expires_at' => $this->hold_expires_at?->toIso8601ZuluString(),
            'hold_seconds_left' => $this->holdSecondsLeft(),
            'needs_payment' => $needsPayment,
            'paid_with_credit' => $this->credit_id !== null && $this->payment_id === null,
            'products' => $this->products,
            'notes' => $this->notes,
            'package' => new PackageResource($this->whenLoaded('package')),
            'business' => $this->whenLoaded('business', fn () => [
                'name' => $this->business->name,
                'activity' => $this->business->activity,
                'address' => $this->business->address,
                'city' => $this->business->city,
                'public_phone' => $this->business->public_phone,
                'whatsapp' => $this->business->whatsapp,
            ]),
            'payment' => $payment ? [
                'reference' => $payment->reference,
                'status' => ['value' => $payment->status->value, 'label' => $payment->status->getLabel()],
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'amount_label' => $payment->formattedAmount(),
                'provider' => $payment->provider,
                'method' => $payment->method,
                'payer_reference' => $payment->payer_reference,
                'checkout_available' => $needsPayment && $this->checkoutAvailable($payment->provider),
            ] : null,
            'payment_instructions' => $needsPayment && $payment?->provider === 'manual'
                ? ManualGateway::instructions() + [
                    'amount_label' => $payment->formattedAmount(),
                    'mention' => $this->reference,
                ]
                : null,
            'connection_tested_at' => $this->connection_tested_at?->toIso8601ZuluString(),
            'refusal_reason' => $this->refusal_reason,
            'cancellation_reason' => $this->cancellation_reason,
            'links' => [
                'tracking' => $this->trackingUrl(),
                'calendar' => route('api.v1.bookings.calendar', ['reference' => $this->reference, 'cle' => $this->access_key]),
                'connection_test' => $this->mode === BookingMode::Distance ? $this->connectionTestUrl() : null,
            ],
            'created_at' => $this->created_at?->toIso8601ZuluString(),
        ];
    }

    private function checkoutAvailable(string $provider): bool
    {
        $manager = app(PaymentManager::class);

        return $manager->has($provider) && $manager->driver($provider)->supportsCheckout();
    }
}
