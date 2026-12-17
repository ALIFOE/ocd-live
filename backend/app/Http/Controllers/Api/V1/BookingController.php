<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Resources\BookingResource;
use App\Services\Booking\BookingService;
use App\Support\BookingAccess;
use App\Support\IcsCalendar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public const RELATIONS = ['package', 'business', 'payment', 'user'];

    public function __construct(private readonly BookingService $bookings) {}

    /** POST /api/v1/bookings — bloque la place 10 minutes et prépare le paiement. */
    public function store(StoreBookingRequest $request): JsonResponse
    {
        $booking = $this->bookings->hold(
            $request->validated(),
            $request->user() ?? $request->user('sanctum'),
            $request->header('X-Client') === 'mobile' ? 'mobile' : 'web',
        );

        return (new BookingResource($booking->load(self::RELATIONS)))->response()->setStatusCode(201);
    }

    public function show(Request $request, string $reference): BookingResource
    {
        return new BookingResource(BookingAccess::resolve($request, $reference, self::RELATIONS));
    }

    /** Le participant abandonne avant de payer : la place est libérée tout de suite. */
    public function cancel(Request $request, string $reference): BookingResource
    {
        $booking = BookingAccess::resolve($request, $reference, self::RELATIONS);

        if ($booking->status !== BookingStatus::PendingPayment) {
            throw ValidationException::withMessages([
                'status' => 'Pour annuler une inscription payée, contactez l’équipe (WhatsApp ou téléphone).',
            ]);
        }

        $this->bookings->cancel($booking, 'Annulée par le participant avant paiement', notify: false);

        return new BookingResource($booking->refresh()->load(self::RELATIONS));
    }

    public function calendar(Request $request, string $reference): Response
    {
        $booking = BookingAccess::resolve($request, $reference, ['package', 'business']);

        return response(IcsCalendar::forBooking($booking), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="evenement-'.$booking->reference.'.ics"',
        ]);
    }
}
