<?php

declare(strict_types=1);

namespace Payment\Domain\Payment;

final class Payment
{
    public function __construct(
        public PaymentId $id,
        public Money $amount,
        public PaymentStatus $status,
        public PaymentMethod $method,
    ) {
    }
}