<?php

namespace App\Services\Payments;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

/**
 * Contrat commun à tous les moyens de paiement.
 * Ajouter un agrégateur (PayDunya, FedaPay, Hub2…) = écrire une classe qui
 * implémente cette interface et la déclarer dans PaymentManager.
 */
interface PaymentGateway
{
    public function name(): string;

    /** Le client est-il redirigé vers une page de paiement hébergée ? */
    public function supportsCheckout(): bool;

    /** Crée la transaction chez l'agrégateur et renvoie l'URL de paiement. */
    public function createCheckout(Payment $payment, Booking $booking): string;

    /**
     * Authentifie une notification (signature + contre-vérification par API).
     * Ne jamais confirmer un paiement sur la seule foi du contenu reçu.
     *
     * @throws InvalidWebhookException
     */
    public function parseWebhook(Request $request): ?WebhookResult;
}
