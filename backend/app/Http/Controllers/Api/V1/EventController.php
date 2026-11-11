<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\Tracking\Tracker;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

/** Signaux envoyés par le site et l'application (clics Appeler / WhatsApp, étapes du parcours). */
class EventController extends Controller
{
    public function store(Request $request, Tracker $tracker): Response
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(Tracker::TYPES)],
            'booking' => ['nullable', 'string', 'max:16'],
            'properties' => ['nullable', 'array', 'max:20'],
            'properties.*' => ['nullable', function (string $attribute, mixed $value, Closure $fail): void {
                if (! is_scalar($value)) {
                    $fail('Chaque propriété doit être une valeur simple.');
                }
            }],
            'session' => ['nullable', 'string', 'max:100'],
        ]);

        $subject = isset($data['booking']) ? Booking::query()->where('reference', $data['booking'])->first() : null;
        $user = $request->user() ?? $request->user('sanctum');

        $tracker->record(
            $data['type'],
            $subject,
            $data['properties'] ?? [],
            $user?->id,
            $request->header('X-Client') === 'mobile' ? 'mobile' : 'web',
            $data['session'] ?? null,
        );

        return response()->noContent();
    }
}
