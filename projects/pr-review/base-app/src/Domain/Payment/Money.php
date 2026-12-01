<?php

declare(strict_types=1);

namespace Payment\Domain\Payment;

final readonly class Money
{
    public function __construct(
        public int $amountCents,
        public string $currency,
    ) {
    }
}