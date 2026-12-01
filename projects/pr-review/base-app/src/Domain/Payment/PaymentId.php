<?php

declare(strict_types=1);

namespace Payment\Domain\Payment;

final readonly class PaymentId
{
    public function __construct(public string $value)
    {
    }
}