<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class SlotUnavailableException extends RuntimeException
{
    public const MESSAGES = [
        'taken' => 'Ce créneau vient d’être réservé par un autre vendeur. Choisissez un autre horaire.',
        'before_opening' => 'Les réservations commencent le :date.',
        'too_soon' => 'Ce créneau est trop proche : réservez au moins :hours h à l’avance.',
        'beyond_horizon' => 'Ce créneau est trop loin dans le calendrier.',
        'closed' => 'Le studio est fermé ce jour-là.',
        'not_a_slot' => 'Cet horaire ne correspond à aucun créneau du studio.',
        'busy' => 'Beaucoup de demandes en même temps : réessayez dans quelques secondes.',
    ];

    public function __construct(public readonly string $reason)
    {
        parent::__construct(self::messageFor($reason));
    }

    public static function messageFor(string $reason): string
    {
        $message = self::MESSAGES[$reason] ?? self::MESSAGES['taken'];

        return strtr($message, [
            ':date' => \Carbon\Carbon::parse(config('ocdlive.opens_on'))->locale('fr')->translatedFormat('j F Y'),
            ':hours' => (string) config('ocdlive.min_notice_hours'),
        ]);
    }

    public function render(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => $this->getMessage(),
                'code' => 'slot_'.$this->reason,
            ], 409);
        }

        return back()->withInput()->withErrors(['starts_at' => $this->getMessage()]);
    }
}
