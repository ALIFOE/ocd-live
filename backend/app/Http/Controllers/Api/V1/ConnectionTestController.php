<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\Booking\BookingService;
use App\Support\BookingAccess;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Test de connexion conseillé avant un événement en ligne (caméra, micro, débit montant). */
class ConnectionTestController extends Controller
{
    public const MIN_UPLOAD_MBPS = 1.5;

    /** Puits de données pour mesurer le débit montant : le contenu est ignoré. */
    public function upload(Request $request): JsonResponse
    {
        $bytes = strlen((string) $request->getContent());
        abort_if($bytes > 4 * 1024 * 1024, 413);

        return response()->json(['bytes' => $bytes])->header('Cache-Control', 'no-store');
    }

    public function store(Request $request, string $reference, BookingService $bookings): JsonResponse
    {
        $booking = BookingAccess::resolve($request, $reference);

        $data = $request->validate([
            'camera' => ['required', 'boolean'],
            'microphone' => ['required', 'boolean'],
            'upload_mbps' => ['required', 'numeric', 'min:0', 'max:10000'],
            'download_mbps' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'latency_ms' => ['nullable', 'integer', 'min:0', 'max:60000'],
            'device' => ['nullable', 'string', 'max:255'],
        ]);

        $data['passed'] = $data['camera'] && $data['microphone'] && $data['upload_mbps'] >= self::MIN_UPLOAD_MBPS;
        $data['tested_at'] = now()->toIso8601ZuluString();

        $bookings->recordConnectionTest($booking, $data);

        return response()->json([
            'passed' => $data['passed'],
            'min_upload_mbps' => self::MIN_UPLOAD_MBPS,
            'advice' => $data['passed']
                ? 'Votre connexion convient pour la participation en ligne.'
                : 'Connexion insuffisante : rapprochez-vous du routeur, coupez les autres appareils ou prévoyez de participer sur place.',
        ]);
    }
}
