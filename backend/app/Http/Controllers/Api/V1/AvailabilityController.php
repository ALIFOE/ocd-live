<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\SlotUnavailableException;
use App\Http\Controllers\Controller;
use App\Services\Booking\AvailabilityService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    public function __construct(private readonly AvailabilityService $availability) {}

    /** GET /api/v1/availability/month?month=2026-12 */
    public function month(Request $request): JsonResponse
    {
        $request->validate(['month' => ['nullable', 'date_format:Y-m']]);

        $tz = $this->availability->timezone();
        $first = $request->filled('month')
            ? CarbonImmutable::createFromFormat('Y-m-d', $request->query('month').'-01', $tz)
            : CarbonImmutable::now($tz)->max($this->availability->openingDate())->startOfMonth();

        $opening = $this->availability->openingDate()->startOfMonth();
        $last = $this->availability->lastBookableDate()->startOfMonth();

        return response()->json([
            'month' => $first->format('Y-m'),
            'label' => ucfirst($first->locale('fr')->translatedFormat('F Y')),
            'timezone' => $tz,
            'opens_on' => config('ocdlive.opens_on'),
            'previous' => $first->subMonth()->gte($opening) ? $first->subMonth()->format('Y-m') : null,
            'next' => $first->addMonth()->lte($last) ? $first->addMonth()->format('Y-m') : null,
            'days' => $this->availability->monthOverview($first->year, $first->month),
        ])->header('Cache-Control', 'no-store');
    }

    /** GET /api/v1/availability/day?date=2026-12-01 */
    public function day(Request $request): JsonResponse
    {
        $request->validate(['date' => ['required', 'date_format:Y-m-d']]);

        $date = CarbonImmutable::parse($request->query('date'), $this->availability->timezone());

        $slots = array_map(fn (array $s) => [
            'starts_at' => $s['starts_at']->toIso8601ZuluString(),
            'local_start' => $s['local_start'],
            'local_end' => $s['local_end'],
            'available' => $s['available'],
            'reason' => $s['reason'],
            'reason_label' => $s['reason'] ? SlotUnavailableException::messageFor($s['reason']) : null,
        ], $this->availability->slotsForDate($date));

        return response()->json([
            'date' => $date->format('Y-m-d'),
            'label' => ucfirst($date->locale('fr')->translatedFormat('l j F Y')),
            'timezone' => $this->availability->timezone(),
            'slots' => $slots,
        ])->header('Cache-Control', 'no-store');
    }
}
