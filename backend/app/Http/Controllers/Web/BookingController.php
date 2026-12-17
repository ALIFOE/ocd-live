<?php

namespace App\Http\Controllers\Web;

use App\Enums\BookingStatus;
use App\Exceptions\SlotUnavailableException;
use App\Http\Controllers\Controller;
use App\Http\Requests\ManualPaymentRequest;
use App\Http\Resources\PackageResource;
use App\Models\Credit;
use App\Models\Package;
use App\Services\Booking\BookingService;
use App\Services\Payments\ManualGateway;
use App\Services\Payments\PaymentManager;
use App\Support\BookingAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class BookingController extends Controller
{
    public function __construct(private readonly BookingService $bookings) {}

    public function wizard(Request $request): View
    {
        $user = $request->user();

        return view('booking.wizard', [
            'packages' => PackageResource::collection(Package::query()->active()->get())->resolve(),
            'credits' => $user
                ? Credit::query()->with('package')->where('user_id', $user->id)->usable()->get()->map(fn (Credit $c) => [
                    'id' => $c->id,
                    'package' => $c->package->name,
                    'modes' => $c->package->modes,
                    'remaining' => $c->remaining(),
                    'expires' => $c->expires_at?->translatedFormat('j F Y'),
                ])->values()
                : collect(),
            'business' => $user?->business,
            'preset' => [
                'mode' => in_array($request->query('mode'), ['presentiel', 'distance'], true) ? $request->query('mode') : null,
                'package' => $request->query('formule'),
                'credit' => $request->integer('credit') ?: null,
            ],
        ]);
    }

    public function show(Request $request, string $reference): View
    {
        $booking = BookingAccess::resolve($request, $reference, ['package', 'business', 'payment', 'user']);
        $gateway = $booking->payment ? app(PaymentManager::class)->driver($booking->payment->provider) : null;

        return view('booking.show', [
            'booking' => $booking,
            'key' => $request->query('cle'),
            'instructions' => ManualGateway::instructions(),
            'checkoutAvailable' => $gateway?->supportsCheckout() ?? false,
            'steps' => $this->timeline($booking->status),
        ]);
    }

    public function pay(ManualPaymentRequest $request, string $reference): RedirectResponse
    {
        $booking = BookingAccess::resolve($request, $reference, ['payment']);

        try {
            $this->bookings->submitManualPayment(
                $booking,
                $request->validated('method'),
                $request->validated('payer_phone'),
                $request->validated('payer_reference'),
            );
        } catch (SlotUnavailableException) {
            return back()->withInput()->withErrors([
                'payer_reference' => 'Le délai de paiement est dépassé et la place a été reprise. Si vous avez déjà payé, écrivez-nous sur WhatsApp avec votre référence : nous vous recréditons votre inscription.',
            ]);
        }

        return $this->redirectToBooking($booking, $request)->with('status', 'Merci ! Votre paiement est en cours de vérification.');
    }

    public function checkout(Request $request, string $reference): RedirectResponse
    {
        $booking = BookingAccess::resolve($request, $reference, ['payment', 'user', 'business']);
        $gateway = $booking->payment ? app(PaymentManager::class)->driver($booking->payment->provider) : null;

        if (! $gateway?->supportsCheckout() || ! $booking->holdIsActive()) {
            return $this->redirectToBooking($booking, $request)->withErrors(['payment' => 'Le paiement en ligne n’est pas disponible pour cette inscription.']);
        }

        try {
            return redirect()->away($gateway->createCheckout($booking->payment, $booking));
        } catch (Throwable $e) {
            report($e);

            return $this->redirectToBooking($booking, $request)->withErrors(['payment' => 'Le service de paiement ne répond pas. Réessayez ou payez par transfert Mobile Money.']);
        }
    }

    /** Retour de la page de paiement de l'agrégateur (la confirmation réelle arrive par webhook). */
    public function paymentReturn(Request $request, string $reference): RedirectResponse
    {
        $booking = BookingAccess::resolve($request, $reference);

        return $this->redirectToBooking($booking, $request)
            ->with('status', 'Paiement en cours de confirmation par l’opérateur : cette page se met à jour automatiquement.');
    }

    public function cancel(Request $request, string $reference): RedirectResponse
    {
        $booking = BookingAccess::resolve($request, $reference, ['payment']);

        if ($booking->status === BookingStatus::PendingPayment) {
            $this->bookings->cancel($booking, 'Annulée par le participant avant paiement', notify: false);
        }

        return redirect()->route('booking.wizard')->with('status', 'La place a été libérée. Vous pouvez choisir une autre date.');
    }

    private function redirectToBooking($booking, Request $request): RedirectResponse
    {
        return redirect()->route('bookings.show', array_filter([
            'reference' => $booking->reference,
            'cle' => $request->input('cle', $request->query('cle')),
        ]));
    }

    /** Étapes affichées sur la page de suivi. */
    private function timeline(BookingStatus $status): array
    {
        $order = [
            'held' => 'Place bloquée',
            'paid' => 'Paiement',
            'validated' => 'Validation',
            'confirmed' => 'Confirmée',
            'live' => 'Événement',
        ];

        $reached = match ($status) {
            BookingStatus::PendingPayment => 1,
            BookingStatus::PaymentSubmitted => 2,
            BookingStatus::ToValidate => 3,
            BookingStatus::Confirmed, BookingStatus::Ready => 4,
            BookingStatus::Live, BookingStatus::Completed => 5,
            default => 0,
        };

        $steps = [];
        $i = 0;
        foreach ($order as $key => $label) {
            $i++;
            $steps[] = ['key' => $key, 'label' => $label, 'done' => $i < $reached || ($i === $reached && $i === 5), 'current' => $i === $reached && $i !== 5];
        }

        return $steps;
    }
}
