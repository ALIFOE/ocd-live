<?php

namespace App\Services\Booking;

use App\Enums\BookingStatus;
use App\Exceptions\SlotUnavailableException;
use App\Models\Blackout;
use App\Models\Booking;
use App\Models\StudioSlot;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Calcule les horaires d'événements à partir du gabarit hebdomadaire,
 * des fermetures et des inscriptions qui occupent déjà la place.
 */
class AvailabilityService
{
    public function timezone(): string
    {
        return config('ocdlive.studio_timezone');
    }

    public function sessionMinutes(): int
    {
        return (int) config('ocdlive.session_minutes');
    }

    public function bufferMinutes(): int
    {
        return (int) config('ocdlive.buffer_minutes');
    }

    /** Clé du verrou unique d'un horaire. */
    public function lockKey(CarbonInterface $startsAt): string
    {
        return 'evenement:'.$startsAt->copy()->utc()->format('Y-m-d\TH:i\Z');
    }

    /** Accepte « 2026-12-01 14:00 » (heure de Lomé) ou une date ISO avec fuseau. */
    public function parseStart(string $value): CarbonImmutable
    {
        return CarbonImmutable::parse($value, $this->timezone())->utc()->startOfMinute();
    }

    public function openingDate(): CarbonImmutable
    {
        return CarbonImmutable::parse(config('ocdlive.opens_on'), $this->timezone())->startOfDay();
    }

    public function lastBookableDate(): CarbonImmutable
    {
        $base = CarbonImmutable::now($this->timezone())->max($this->openingDate());

        return $base->addDays((int) config('ocdlive.horizon_days'))->endOfDay();
    }

    /**
     * Horaires d'une journée (heure de Lomé).
     *
     * @return list<array{starts_at: CarbonImmutable, ends_at: CarbonImmutable, local_start: string, local_end: string, available: bool, reason: ?string}>
     */
    public function slotsForDate(string|CarbonInterface $date): array
    {
        $day = CarbonImmutable::parse($date instanceof CarbonInterface ? $date->format('Y-m-d') : $date, $this->timezone())->startOfDay();

        $context = $this->context($day, $day->endOfDay());

        return $this->buildDay($day, $context);
    }

    /**
     * Vue mensuelle : statut de chaque jour pour le calendrier.
     *
     * @return list<array{date: string, day: int, weekday: int, status: string, available: int, total: int}>
     */
    public function monthOverview(int $year, int $month): array
    {
        $first = CarbonImmutable::create($year, $month, 1, 0, 0, 0, $this->timezone());
        $last = $first->endOfMonth();
        $context = $this->context($first, $last);

        $days = [];
        for ($day = $first; $day->lte($last); $day = $day->addDay()) {
            $slots = $this->buildDay($day, $context);
            $available = count(array_filter($slots, fn ($s) => $s['available']));
            $total = count($slots);

            $status = match (true) {
                $total === 0 => 'closed',
                $available > 0 => 'available',
                collect($slots)->contains(fn ($s) => $s['reason'] === 'taken') => 'full',
                default => 'closed',
            };

            $days[] = [
                'date' => $day->format('Y-m-d'),
                'day' => $day->day,
                'weekday' => $day->isoWeekday(),
                'status' => $status,
                'available' => $available,
                'total' => $total,
            ];
        }

        return $days;
    }

    /** Lève une exception si ce début d'événement n'est pas disponible à l'inscription. */
    public function assertBookable(CarbonImmutable $startsAt, ?int $ignoreBookingId = null): void
    {
        $local = $startsAt->setTimezone($this->timezone());
        $context = $this->context($local->startOfDay(), $local->endOfDay(), $ignoreBookingId);

        foreach ($this->buildDay($local->startOfDay(), $context) as $slot) {
            if ($slot['starts_at']->equalTo($startsAt)) {
                if (! $slot['available']) {
                    throw new SlotUnavailableException($slot['reason'] ?? 'taken');
                }

                return;
            }
        }

        $reason = $this->dayReason($local->startOfDay(), $context['blackouts']);
        throw new SlotUnavailableException($reason ?? 'not_a_slot');
    }

    public function endsAt(CarbonImmutable $startsAt): CarbonImmutable
    {
        return $startsAt->addMinutes($this->sessionMinutes());
    }

    public function blockedUntil(CarbonImmutable $startsAt): CarbonImmutable
    {
        return $this->endsAt($startsAt)->addMinutes($this->bufferMinutes());
    }

    /* ------------------------------------------------------------------ */

    /** Charge en 3 requêtes tout ce qu'il faut pour une période. */
    private function context(CarbonImmutable $fromLocal, CarbonImmutable $toLocal, ?int $ignoreBookingId = null): array
    {
        $templates = StudioSlot::query()
            ->where('is_active', true)
            ->orderBy('start_time')
            ->get()
            ->groupBy('weekday');

        $blackouts = Blackout::query()
            ->whereDate('starts_on', '<=', $toLocal->format('Y-m-d'))
            ->whereDate('ends_on', '>=', $fromLocal->format('Y-m-d'))
            ->get();

        $taken = Booking::query()
            ->whereNotNull('slot_lock')
            ->whereBetween('starts_at', [$fromLocal->utc(), $toLocal->utc()])
            ->when($ignoreBookingId, fn ($q) => $q->whereKeyNot($ignoreBookingId))
            ->where(function ($q) {
                // Un blocage de paiement expiré ne compte plus, même avant le passage du balayeur.
                $q->where('status', '!=', BookingStatus::PendingPayment->value)
                    ->orWhere('hold_expires_at', '>', now());
            })
            ->pluck('slot_lock')
            ->flip()
            ->all();

        return ['templates' => $templates, 'blackouts' => $blackouts, 'taken' => $taken];
    }

    private function buildDay(CarbonImmutable $day, array $context): array
    {
        /** @var Collection<int, StudioSlot> $templates */
        $templates = $context['templates']->get($day->isoWeekday(), collect());
        if ($templates->isEmpty()) {
            return [];
        }

        $dayReason = $this->dayReason($day, $context['blackouts']);
        $minStart = now()->addHours((int) config('ocdlive.min_notice_hours'));

        $slots = [];
        foreach ($templates as $template) {
            [$h, $m] = array_map('intval', explode(':', $template->start_time));
            $localStart = $day->setTime($h, $m);
            $start = $localStart->utc();
            $end = $this->endsAt($start);

            $reason = $dayReason;
            if ($reason === null && $start->lt($minStart)) {
                $reason = 'too_soon';
            }
            if ($reason === null && isset($context['taken'][$this->lockKey($start)])) {
                $reason = 'taken';
            }

            $slots[] = [
                'starts_at' => $start,
                'ends_at' => $end,
                'local_start' => $localStart->format('H:i'),
                'local_end' => $end->setTimezone($this->timezone())->format('H:i'),
                'available' => $reason === null,
                'reason' => $reason,
            ];
        }

        return $slots;
    }

    private function dayReason(CarbonImmutable $day, Collection $blackouts): ?string
    {
        if ($day->lt($this->openingDate())) {
            return 'before_opening';
        }
        if ($day->gt($this->lastBookableDate())) {
            return 'beyond_horizon';
        }
        $date = $day->format('Y-m-d');
        foreach ($blackouts as $blackout) {
            if ($blackout->starts_on->format('Y-m-d') <= $date && $blackout->ends_on->format('Y-m-d') >= $date) {
                return 'closed';
            }
        }

        return null;
    }
}
