<?php

namespace App\Services\Payments;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use LogicException;

/**
 * Solution de repli du lancement : le client paie sur le numéro Mobile Money
 * affiché, saisit la référence de transaction, l'équipe vérifie sur le relevé.
 */
class ManualGateway implements PaymentGateway
{
    public function name(): string
    {
        return 'manual';
    }

    public function supportsCheckout(): bool
    {
        return false;
    }

    public function createCheckout(Payment $payment, Booking $booking): string
    {
        throw new LogicException('Le paiement manuel n’a pas de page de paiement hébergée.');
    }

    public function parseWebhook(Request $request): ?WebhookResult
    {
        throw new InvalidWebhookException('Aucun webhook pour le paiement manuel.');
    }

    /** Informations affichées au client. */
    public static function instructions(): array
    {
        $cfg = config('ocdlive.payments.manual');

        return [
            'account_name' => $cfg['account_name'],
            'numbers' => array_filter([
                'tmoney' => $cfg['tmoney'],
                'flooz' => $cfg['flooz'],
            ]),
        ];
    }
}
