<?php

declare(strict_types=1);

namespace Payment\Application\Payment\Factory;

use Payment\Domain\Payment\PaymentMethod;

final class PaymentMethodFactory
{
    public function fromCode(string $code): PaymentMethod
    {
        return match ($code) {
            'card' => PaymentMethod::Card,
            'sepa' => PaymentMethod::Sepa,
            'wallet' => PaymentMethod::Wallet,
            default => throw new \InvalidArgumentException('Unknown method'),
        };
    }
}