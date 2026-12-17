<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class SlotUnavailableException extends RuntimeException
{
    public const MESSAGES = [
        'taken' => 'Cette date vient d’être prise. Choisissez un autre horaire.',
        'before_opening' => 'Les inscriptions commencent le :date.',
        'too_soon' => 'Cette date est trop proche : inscrivez-vous au moins :hours h à l’avance.',
        'beyond_horizon' => 'Cette date est trop loin dans le calendrier.',
        'closed' => 'Aucun événement n’est prévu ce jour-là.',
        'not_a_slot' => 'Cet horaire ne correspond à aucun événement programmé.',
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
