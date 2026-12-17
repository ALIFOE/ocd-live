<?php

namespace App\Filament\Auth;

use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Notifications\Notification;
use Illuminate\Validation\ValidationException;

/**
 * Connexion à l’administration habillée avec le gabarit du site (même boîte que la connexion des membres).
 * Toute la logique (limitation d'essais, session, accès au panneau) reste celle de Filament :
 * seules la vue et la mise en page changent.
 */
class Login extends BaseLogin
{
    protected string $view = 'filament.auth.login';

    protected static string $layout = 'filament.auth.layout';

    /**
     * Cette page n'embarque pas le composant de notifications Filament :
     * l'avertissement « trop d'essais » s'affiche sous le champ e-mail, comme les autres erreurs.
     */
    protected function getRateLimitedNotification(TooManyRequestsException $exception): ?Notification
    {
        throw ValidationException::withMessages([
            'data.email' => __('filament-panels::auth/pages/login.notifications.throttled.title', [
                'seconds' => $exception->secondsUntilAvailable,
                'minutes' => $exception->minutesUntilAvailable,
            ]),
        ]);
    }
}
