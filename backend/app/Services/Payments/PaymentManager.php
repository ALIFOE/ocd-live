<?php

namespace App\Services\Payments;

use InvalidArgumentException;

class PaymentManager
{
    /** @var array<string, PaymentGateway> */
    private array $resolved = [];

    /** @var array<string, callable(): PaymentGateway> */
    private array $custom = [];

    public function default(): PaymentGateway
    {
        return $this->driver(config('ocdlive.payments.driver', 'manual'));
    }

    public function driver(string $name): PaymentGateway
    {
        return $this->resolved[$name] ??= $this->make($name);
    }

    public function has(string $name): bool
    {
        return isset($this->custom[$name]) || in_array($name, ['manual', 'cinetpay'], true);
    }

    /** Permet de brancher un agrégateur supplémentaire (ou un faux en test). */
    public function extend(string $name, callable $factory): void
    {
        $this->custom[$name] = $factory;
        unset($this->resolved[$name]);
    }

    private function make(string $name): PaymentGateway
    {
        if (isset($this->custom[$name])) {
            return ($this->custom[$name])();
        }

        return match ($name) {
            'manual' => new ManualGateway,
            'cinetpay' => new CinetPayGateway(config('services.cinetpay', [])),
            default => throw new InvalidArgumentException("Moyen de paiement inconnu : {$name}"),
        };
    }
}
