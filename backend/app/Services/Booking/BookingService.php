<?php

namespace App\Services\Booking;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Exceptions\SlotUnavailableException;
use App\Models\Booking;
use App\Models\Business;
use App\Models\Credit;
use App\Models\Package;
use App\Models\Payment;
use App\Models\User;
use App\Services\Tracking\Tracker;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Le moteur central : une place ne peut appartenir qu'à un seul participant,
 * même si deux personnes cliquent au même instant.
 *
 * Trois verrous : verrou court (cache/Redis) → index unique `slot_lock`
 * (+ contrainte d'exclusion sous PostgreSQL) → balayeur des blocages expirés.
 */
class BookingService
{
    public function __construct(
        private readonly AvailabilityService $availability,
        private readonly BookingNotifier $notifier,
        private readonly Tracker $tracker,
    ) {}

    /**
     * Bloque une place pour un participant.
     *
     * @param  array{mode: string, starts_at: string, package?: ?string, credit_id?: ?int, country: string,
     *     products: string, notes?: ?string, contact: array, business: array}  $data
     */
    public function hold(array $data, ?User $actor = null, string $source = 'web'): Booking
    {
        $startsAt = $this->availability->parseStart($data['starts_at']);
        $this->availability->assertBookable($startsAt);

        [$package, $credit] = $this->resolveOffer($data, $actor);

        if (! $package->supportsMode($data['mode'])) {
            throw ValidationException::withMessages(['package' => 'Cette formule n’est pas proposée pour ce mode de participation.']);
        }

        $user = $this->resolveUser($data['contact'], $actor);
        $business = $this->upsertBusiness($user, $data['business'], $data['country']);
        $lockKey = $this->availability->lockKey($startsAt);

        try {
            $booking = Cache::lock('slot:'.$lockKey, 10)->block(5, function () use (
                $data, $startsAt, $package, $credit, $user, $business, $lockKey, $source
            ) {
                return DB::transaction(function () use ($data, $startsAt, $package, $credit, $user, $business, $lockKey, $source) {
                    $this->releaseStaleHold($lockKey);

                    if ($credit) {
                        $credit = Credit::query()->lockForUpdate()->findOrFail($credit->id);
                        if (! $credit->isUsable()) {
                            throw ValidationException::withMessages(['credit_id' => 'Ce crédit n’est plus disponible.']);
                        }
                    }

                    try {
                        $booking = Booking::create([
                            'reference' => Booking::newReference(),
                            'access_key' => Booking::newAccessKey(),
                            'user_id' => $user->id,
                            'business_id' => $business->id,
                            'package_id' => $package->id,
                            'credit_id' => $credit?->id,
                            'mode' => $data['mode'],
                            'country' => $data['country'],
                            'starts_at' => $startsAt,
                            'ends_at' => $this->availability->endsAt($startsAt),
                            'blocked_until' => $this->availability->blockedUntil($startsAt),
                            'status' => $credit ? BookingStatus::ToValidate : BookingStatus::PendingPayment,
                            'slot_lock' => $lockKey,
                            'hold_expires_at' => $credit ? null : now()->addMinutes((int) config('ocdlive.hold_minutes')),
                            'products' => $data['products'],
                            'notes' => $data['notes'] ?? null,
                            'consent_recording_at' => now(),
                            'terms_accepted_at' => now(),
                            'source' => $source,
                        ]);
                    } catch (UniqueConstraintViolationException) {
                        throw new SlotUnavailableException('taken');
                    }

                    if ($credit) {
                        $credit->increment('sessions_used');
                    } else {
                        $payment = Payment::create([
                            'reference' => Payment::newReference(),
                            'user_id' => $user->id,
                            'business_id' => $business->id,
                            'package_id' => $package->id,
                            'amount' => $package->price,
                            'currency' => $package->currency,
                            'provider' => config('ocdlive.payments.driver', 'manual'),
                            'status' => PaymentStatus::Pending,
                        ]);
                        $booking->update(['payment_id' => $payment->id]);
                    }

                    return $booking;
                });
            });
        } catch (LockTimeoutException) {
            throw new SlotUnavailableException('busy');
        }

        $booking->load(['user', 'business', 'package', 'payment', 'credit']);
        $this->tracker->record('booking_held', $booking, ['mode' => $booking->mode->value, 'package' => $package->slug], $user->id, $source);

        if ($credit) {
            $this->notifier->vendor($booking, 'credit_used');
            $this->notifier->staff($booking, 'credit');
        } else {
            $this->notifier->vendor($booking, 'held');
        }

        return $booking;
    }

    /** Mode manuel : le client déclare avoir payé et fournit la référence Mobile Money. */
    public function submitManualPayment(Booking $booking, string $method, string $payerPhone, string $payerReference): Booking
    {
        $booking = DB::transaction(function () use ($booking, $method, $payerPhone, $payerReference) {
            $booking = Booking::query()->lockForUpdate()->with('payment')->findOrFail($booking->id);
            $payment = $booking->payment;

            if (! $payment || ! in_array($booking->status, [BookingStatus::PendingPayment, BookingStatus::Expired], true)) {
                throw ValidationException::withMessages(['payer_reference' => 'Cette inscription n’attend pas de paiement.']);
            }

            // Paiement déclaré après l'expiration : on tente de récupérer la place.
            if ($booking->status === BookingStatus::Expired || $booking->slot_lock === null) {
                $this->reacquireSlot($booking);
            }

            try {
                $payment->update([
                    'status' => PaymentStatus::Submitted,
                    'method' => $method,
                    'payer_phone' => $payerPhone,
                    'payer_reference' => strtoupper(trim($payerReference)),
                    'submitted_at' => now(),
                ]);
            } catch (UniqueConstraintViolationException) {
                throw ValidationException::withMessages(['payer_reference' => 'Cette référence de transaction a déjà été utilisée.']);
            }

            $booking->update(['status' => BookingStatus::PaymentSubmitted, 'hold_expires_at' => null]);

            return $booking;
        });

        $booking->load(['user', 'business', 'package', 'payment']);
        $this->tracker->record('payment_submitted', $booking, ['method' => $method], $booking->user_id);
        $this->notifier->vendor($booking, 'payment_submitted');
        $this->notifier->staff($booking, 'payment_submitted');

        return $booking;
    }

    /**
     * Paiement confirmé (webhook signé ou vérification admin sur le relevé).
     * Idempotent : un second appel ne crédite rien de plus.
     */
    public function confirmPayment(Payment $payment, ?User $verifier = null, ?string $providerReference = null, ?string $method = null): ?Booking
    {
        $outcome = DB::transaction(function () use ($payment, $verifier, $providerReference, $method) {
            $payment = Payment::query()->lockForUpdate()->with('package')->findOrFail($payment->id);
            if ($payment->status === PaymentStatus::Paid) {
                return null;
            }

            $payment->update([
                'status' => PaymentStatus::Paid,
                'paid_at' => now(),
                'verified_by' => $verifier?->id,
                'provider_reference' => $providerReference ?? $payment->provider_reference,
                'method' => $method ?? $payment->method,
            ]);

            $credit = Credit::firstOrCreate(['payment_id' => $payment->id], [
                'user_id' => $payment->user_id,
                'business_id' => $payment->business_id,
                'package_id' => $payment->package_id,
                'sessions_total' => $payment->package->sessions_count,
                'sessions_used' => 0,
                'expires_at' => $payment->package->validity_days ? now()->addDays($payment->package->validity_days) : null,
            ]);

            $booking = Booking::query()->lockForUpdate()->where('payment_id', $payment->id)->first();
            if (! $booking || ! in_array($booking->status, [BookingStatus::PendingPayment, BookingStatus::PaymentSubmitted, BookingStatus::Expired], true)) {
                return $booking ? [$booking, 'already'] : null;
            }

            if ($booking->slot_lock === null) {
                try {
                    $this->reacquireSlot($booking);
                } catch (SlotUnavailableException) {
                    // La place a été reprise : le crédit d’inscription reste disponible, à réutiliser.
                    $booking->update(['status' => BookingStatus::Expired, 'hold_expires_at' => null]);

                    return [$booking, 'slot_lost'];
                }
            }

            $credit->increment('sessions_used');
            $booking->update([
                'credit_id' => $credit->id,
                'status' => BookingStatus::ToValidate,
                'hold_expires_at' => null,
            ]);

            return [$booking, 'paid'];
        });

        if (! $outcome) {
            return null;
        }

        [$booking, $result] = $outcome;
        if ($result === 'already') {
            return $booking;
        }

        $booking->load(['user', 'business', 'package', 'payment']);
        $this->tracker->record('payment_paid', $booking, ['provider' => $payment->provider], $booking->user_id);
        $this->notifier->vendor($booking, $result === 'paid' ? 'payment_received' : 'slot_lost');
        $this->notifier->staff($booking, $result);

        return $booking;
    }

    /** L'équipe ne retrouve pas le paiement : place libérée. */
    public function rejectPayment(Payment $payment, User $admin, string $reason): void
    {
        $booking = DB::transaction(function () use ($payment, $admin, $reason) {
            $payment = Payment::query()->lockForUpdate()->findOrFail($payment->id);
            if ($payment->status === PaymentStatus::Paid) {
                throw ValidationException::withMessages(['payment' => 'Ce paiement est déjà confirmé.']);
            }
            $payment->update(['status' => PaymentStatus::Rejected, 'verified_by' => $admin->id, 'meta' => array_merge($payment->meta ?? [], ['rejection' => $reason])]);

            $booking = Booking::query()->where('payment_id', $payment->id)->first();
            $booking?->update([
                'status' => BookingStatus::Cancelled,
                'slot_lock' => null,
                'hold_expires_at' => null,
                'cancelled_at' => now(),
                'cancellation_reason' => 'Paiement non vérifié : '.$reason,
            ]);

            return $booking;
        });

        if ($booking) {
            $this->notifier->vendor($booking->load('user'), 'payment_rejected', $reason);
        }
    }

    /** Validation par l'équipe (précisions vérifiées) → inscription confirmée. */
    public function validate(Booking $booking, User $admin): Booking
    {
        $this->expectStatus($booking, [BookingStatus::ToValidate]);

        $booking->update([
            'status' => BookingStatus::Confirmed,
            'validated_by' => $admin->id,
            'validated_at' => now(),
        ]);

        $this->tracker->record('booking_confirmed', $booking, [], $booking->user_id);
        $this->notifier->vendor($booking, 'confirmed');

        return $booking;
    }

    public function refuse(Booking $booking, User $admin, string $reason): Booking
    {
        // Un paiement « à vérifier » se confirme ou se rejette d'abord (rejectPayment).
        $this->expectStatus($booking, [BookingStatus::ToValidate, BookingStatus::Confirmed, BookingStatus::Ready]);

        DB::transaction(function () use ($booking, $admin, $reason) {
            $this->restoreCredit($booking);
            $booking->update([
                'status' => BookingStatus::Refused,
                'slot_lock' => null,
                'refusal_reason' => $reason,
                'validated_by' => $admin->id,
                'validated_at' => now(),
            ]);
        });

        $this->notifier->vendor($booking, 'refused', $reason);

        return $booking;
    }

    public function cancel(Booking $booking, ?string $reason = null, bool $notify = true): Booking
    {
        if (! $booking->status->isCancellable()) {
            throw ValidationException::withMessages(['status' => 'Cette inscription ne peut plus être annulée.']);
        }

        $booking->loadMissing('payment');

        DB::transaction(function () use ($booking, $reason) {
            $this->restoreCredit($booking);
            $booking->update([
                'status' => BookingStatus::Cancelled,
                'slot_lock' => null,
                'hold_expires_at' => null,
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
            ]);
            if ($booking->payment && in_array($booking->payment->status, [PaymentStatus::Pending], true)) {
                $booking->payment->update(['status' => PaymentStatus::Expired]);
            }
        });

        $this->tracker->record('booking_cancelled', $booking, ['reason' => $reason], $booking->user_id);
        if ($notify) {
            $this->notifier->vendor($booking, 'cancelled', $reason);
        }

        return $booking;
    }

    public function reschedule(Booking $booking, string $newStart): Booking
    {
        if (! $booking->status->holdsSlot() || in_array($booking->status, [BookingStatus::Live, BookingStatus::Completed], true)) {
            throw ValidationException::withMessages(['starts_at' => 'Cette inscription ne peut plus être déplacée.']);
        }

        $startsAt = $this->availability->parseStart($newStart);
        $this->availability->assertBookable($startsAt, $booking->id);
        $previous = $booking->scheduleLabel();

        try {
            DB::transaction(fn () => $booking->update([
                'starts_at' => $startsAt,
                'ends_at' => $this->availability->endsAt($startsAt),
                'blocked_until' => $this->availability->blockedUntil($startsAt),
                'slot_lock' => $this->availability->lockKey($startsAt),
                'reminders_sent' => null,
            ]));
        } catch (UniqueConstraintViolationException) {
            throw new SlotUnavailableException('taken');
        }

        $this->notifier->vendor($booking, 'rescheduled', $previous);

        return $booking;
    }

    /** Transitions de régie : prêt → en direct → terminé. */
    public function transition(Booking $booking, BookingStatus $to): Booking
    {
        $allowed = [
            BookingStatus::Ready->value => [BookingStatus::Confirmed],
            BookingStatus::Live->value => [BookingStatus::Confirmed, BookingStatus::Ready],
            BookingStatus::Completed->value => [BookingStatus::Live, BookingStatus::Ready, BookingStatus::Confirmed],
        ];

        $this->expectStatus($booking, $allowed[$to->value] ?? []);
        $booking->update(['status' => $to]);

        return $booking;
    }

    public function recordConnectionTest(Booking $booking, array $result): Booking
    {
        $booking->update(['connection_test' => $result, 'connection_tested_at' => ($result['passed'] ?? false) ? now() : $booking->connection_tested_at]);
        $this->tracker->record('connection_test', $booking, $result, $booking->user_id);

        return $booking;
    }

    /** Libère les places dont le délai de paiement est dépassé (tâche planifiée). */
    public function expireStaleHolds(): int
    {
        $count = 0;

        Booking::query()
            ->where('status', BookingStatus::PendingPayment->value)
            ->where('hold_expires_at', '<', now())
            ->with('payment')
            ->chunkById(100, function ($bookings) use (&$count) {
                foreach ($bookings as $booking) {
                    DB::transaction(function () use ($booking) {
                        $booking->update(['status' => BookingStatus::Expired, 'slot_lock' => null]);
                        if ($booking->payment?->status === PaymentStatus::Pending) {
                            $booking->payment->update(['status' => PaymentStatus::Expired]);
                        }
                    });
                    $count++;
                }
            });

        return $count;
    }

    /* ------------------------------------------------------------------ */

    /** @return array{0: Package, 1: ?Credit} */
    private function resolveOffer(array $data, ?User $actor): array
    {
        if (! empty($data['credit_id'])) {
            if (! $actor) {
                throw ValidationException::withMessages(['credit_id' => 'Connectez-vous pour utiliser vos crédits d’inscription.']);
            }
            $credit = Credit::query()->with('package')->usable()->where('user_id', $actor->id)->find($data['credit_id']);
            if (! $credit) {
                throw ValidationException::withMessages(['credit_id' => 'Ce crédit n’est plus disponible.']);
            }

            return [$credit->package, $credit];
        }

        $package = Package::query()->where('is_active', true)->where('slug', $data['package'] ?? '')->first();
        if (! $package) {
            throw ValidationException::withMessages(['package' => 'Choisissez une formule.']);
        }

        return [$package, null];
    }

    private function resolveUser(array $contact, ?User $actor): User
    {
        if ($actor) {
            $actor->fill(array_filter([
                'phone' => $actor->phone ?: ($contact['phone'] ?? null),
                'name' => $actor->name ?: ($contact['name'] ?? null),
            ]))->save();

            return $actor;
        }

        $email = strtolower(trim($contact['email']));
        $user = User::query()->where('email', $email)->first();

        if ($user?->isStaff()) {
            // On ne rattache pas une inscription publique à un compte de l'équipe sans connexion.
            throw ValidationException::withMessages(['contact.email' => 'Connectez-vous pour vous inscrire avec cette adresse.']);
        }

        if (! $user) {
            return User::create([
                'name' => $contact['name'],
                'email' => $email,
                'phone' => $contact['phone'],
                'role' => UserRole::Vendor,
            ]);
        }

        // Compte existant non connecté : on ne modifie pas son profil, on rattache seulement.
        return $user;
    }

    private function upsertBusiness(User $user, array $data, string $country): Business
    {
        $attributes = [
            'name' => $data['name'],
            'activity' => $data['activity'],
            'description' => $data['description'] ?? null,
            'address' => $data['address'] ?? null,
            'city' => $data['city'] ?? null,
            'country' => $country,
            'public_phone' => $data['public_phone'],
            'whatsapp' => $data['whatsapp'] ?? null,
            'socials' => array_filter($data['socials'] ?? []) ?: null,
        ];

        $business = $user->businesses()->whereRaw('lower(name) = ?', [mb_strtolower($data['name'])])->first();

        if ($business) {
            $business->update($attributes);

            return $business;
        }

        return $user->businesses()->create($attributes);
    }

    /** Si le blocage de cette place a expiré, on la libère avant d'insérer. */
    private function releaseStaleHold(string $lockKey): void
    {
        Booking::query()
            ->where('slot_lock', $lockKey)
            ->where('status', BookingStatus::PendingPayment->value)
            ->where('hold_expires_at', '<', now())
            ->update(['status' => BookingStatus::Expired->value, 'slot_lock' => null, 'updated_at' => now()]);
    }

    private function reacquireSlot(Booking $booking): void
    {
        $lockKey = $this->availability->lockKey($booking->starts_at);
        $this->releaseStaleHold($lockKey);

        try {
            // Transaction imbriquée = point de sauvegarde : un conflit ne casse pas la transaction parente.
            DB::transaction(fn () => $booking->update(['slot_lock' => $lockKey]));
        } catch (UniqueConstraintViolationException) {
            throw new SlotUnavailableException('taken');
        }
    }

    private function restoreCredit(Booking $booking): void
    {
        if ($booking->credit_id && $booking->status->holdsSlot()) {
            Credit::query()->whereKey($booking->credit_id)->where('sessions_used', '>', 0)->decrement('sessions_used');
        }
    }

    /** @param  list<BookingStatus>  $allowed */
    private function expectStatus(Booking $booking, array $allowed): void
    {
        if (! in_array($booking->status, $allowed, true)) {
            throw ValidationException::withMessages([
                'status' => 'Action impossible : l’inscription est « '.$booking->status->getLabel().' ».',
            ]);
        }
    }
}
