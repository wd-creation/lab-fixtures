<?php

declare(strict_types=1);

namespace Payment\Application\Payment\CreatePayment;

final readonly class CreatePaymentCommand
{
    public function __construct(
        public string $paymentId,
        public int $amountCents,
        public string $currency,
        public string $method,
    ) {
    }
}