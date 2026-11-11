<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ManualPaymentRequest;
use App\Http\Resources\BookingResource;
use App\Services\Booking\BookingService;
use App\Services\Payments\PaymentManager;
use App\Support\BookingAccess;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BookingPaymentController extends Controller
{
    public function __construct(
        private readonly BookingService $bookings,
        private readonly PaymentManager $payments,
    ) {}

    /** Paiement manuel : référence de transaction T-Money / Flooz. */
    public function manual(ManualPaymentRequest $request, string $reference): BookingResource
    {
        $booking = BookingAccess::resolve($request, $reference, ['payment']);

        $booking = $this->bookings->submitManualPayment(
            $booking,
            $request->validated('method'),
            $request->validated('payer_phone'),
            $request->validated('payer_reference'),
        );

        return new BookingResource($booking->load(BookingController::RELATIONS));
    }

    /** Paiement via agrégateur : renvoie l'URL de la page de paiement hébergée. */
    public function checkout(Request $request, string $reference): JsonResponse
    {
        $booking = BookingAccess::resolve($request, $reference, ['payment', 'user', 'business']);
        $payment = $booking->payment;

        if (! $payment || ! $booking->needsPayment() || ! $booking->holdIsActive()) {
            throw ValidationException::withMessages(['payment' => 'Cette réservation n’attend pas de paiement en ligne.']);
        }

        $gateway = $this->payments->driver($payment->provider);
        if (! $gateway->supportsCheckout()) {
            throw ValidationException::withMessages(['payment' => 'Le paiement en ligne n’est pas encore activé.']);
        }

        return response()->json(['checkout_url' => $gateway->createCheckout($payment, $booking)]);
    }
}
