<?php

namespace App\Services\Payments;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Agrégateur CinetPay (T-Money, Flooz, cartes) — API checkout v2.
 *
 * À VALIDER EN SANDBOX dès l'ouverture du compte marchand : noms de champs,
 * calcul du jeton x-token et statuts renvoyés par /payment/check.
 */
class CinetPayGateway implements PaymentGateway
{
    public function __construct(private readonly array $config) {}

    public function name(): string
    {
        return 'cinetpay';
    }

    public function supportsCheckout(): bool
    {
        return filled($this->config['api_key'] ?? null) && filled($this->config['site_id'] ?? null);
    }

    public function createCheckout(Payment $payment, Booking $booking): string
    {
        $user = $booking->user;

        $response = Http::timeout(20)->acceptJson()->post($this->baseUrl().'/payment', [
            'apikey' => $this->config['api_key'],
            'site_id' => $this->config['site_id'],
            'transaction_id' => $payment->reference,
            'amount' => $payment->amount,
            'currency' => $payment->currency,
            // Pas de caractères spéciaux dans la description (exigence CinetPay).
            'description' => 'Eglise Baptiste SHALOM - inscription '.$booking->reference,
            'notify_url' => route('webhooks.payments', ['provider' => 'cinetpay']),
            'return_url' => route('bookings.payment-return', ['reference' => $booking->reference, 'cle' => $booking->access_key]),
            'channels' => 'ALL',
            'lang' => 'fr',
            'customer_name' => $user->name,
            'customer_surname' => $booking->business->name,
            'customer_email' => $user->email,
            'customer_phone_number' => $user->phone,
        ]);

        $url = $response->json('data.payment_url');
        if (! $response->successful() || ! $url) {
            throw new RuntimeException('CinetPay : création du paiement impossible ('.$response->json('message', $response->status()).').');
        }

        $payment->forceFill([
            'checkout_url' => $url,
            'meta' => array_merge($payment->meta ?? [], ['payment_token' => $response->json('data.payment_token')]),
        ])->save();

        return $url;
    }

    public function parseWebhook(Request $request): ?WebhookResult
    {
        $transactionId = (string) $request->input('cpm_trans_id', '');
        if ($transactionId === '') {
            return null; // ping de test CinetPay
        }

        $this->verifyToken($request);

        // Contre-vérification : on ne croit que l'API, jamais le contenu du webhook.
        $check = Http::timeout(20)->acceptJson()->post($this->baseUrl().'/payment/check', [
            'apikey' => $this->config['api_key'],
            'site_id' => $this->config['site_id'],
            'transaction_id' => $transactionId,
        ]);

        if (! $check->successful()) {
            throw new RuntimeException('CinetPay : vérification impossible ('.$check->status().').');
        }

        $status = (string) $check->json('data.status');

        return new WebhookResult(
            eventKey: $transactionId.':'.$status,
            paymentReference: $transactionId,
            paid: $status === 'ACCEPTED',
            amount: (int) $check->json('data.amount'),
            currency: $check->json('data.currency'),
            providerReference: $check->json('data.operator_id') ?: $check->json('data.payment_token'),
            method: $this->normalizeMethod((string) $check->json('data.payment_method')),
            payload: ['webhook' => $request->all(), 'check' => $check->json()],
        );
    }

    private function verifyToken(Request $request): void
    {
        $secret = $this->config['secret_key'] ?? null;
        if (! filled($secret)) {
            return; // la contre-vérification par API reste obligatoire
        }

        $fields = [
            'cpm_site_id', 'cpm_trans_id', 'cpm_trans_date', 'cpm_amount', 'cpm_currency', 'signature',
            'payment_method', 'cel_phone_num', 'cpm_phone_prefixe', 'cpm_language', 'cpm_version',
            'cpm_payment_config', 'cpm_page_action', 'cpm_custom', 'cpm_designation', 'cpm_error_message',
        ];
        $data = implode('', array_map(fn ($f) => (string) $request->input($f, ''), $fields));
        $expected = hash_hmac('sha256', $data, $secret);

        if (! hash_equals($expected, (string) $request->header('x-token'))) {
            throw new InvalidWebhookException('Jeton x-token CinetPay invalide.');
        }
    }

    private function normalizeMethod(string $method): ?string
    {
        $method = strtoupper($method);

        return match (true) {
            str_contains($method, 'TMONEY') || str_contains($method, 'TOGOCEL') => 'tmoney',
            str_contains($method, 'FLOOZ') || str_contains($method, 'MOOV') => 'flooz',
            str_contains($method, 'CARD') || str_contains($method, 'VISA') || str_contains($method, 'MASTER') => 'card',
            $method === '' => null,
            default => strtolower($method),
        };
    }

    private function baseUrl(): string
    {
        return rtrim($this->config['base_url'] ?? 'https://api-checkout.cinetpay.com/v2', '/');
    }
}
