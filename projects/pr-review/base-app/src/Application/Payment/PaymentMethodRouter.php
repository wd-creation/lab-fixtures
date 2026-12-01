<?php

declare(strict_types=1);

namespace Payment\Application\Payment;

use Payment\Domain\Payment\PaymentMethod;

final class PaymentMethodRouter
{
    public function gatewayFor(PaymentMethod $method): string
    {
        return match ($method) {
            PaymentMethod::Card => 'card-gateway',
            PaymentMethod::Sepa => 'sepa-gateway',
            PaymentMethod::Wallet => 'wallet-gateway',
        };
    }
}