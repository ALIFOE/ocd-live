<?php

namespace App\Services\Payments;

final class WebhookResult
{
    public function __construct(
        public readonly string $eventKey,
        public readonly string $paymentReference,
        public readonly bool $paid,
        public readonly ?int $amount = null,
        public readonly ?string $currency = null,
        public readonly ?string $providerReference = null,
        public readonly ?string $method = null,
        public readonly array $payload = [],
    ) {}
}
