<?php

declare(strict_types=1);

namespace Payment\Application\Payment\Refund;

interface RefundProcessor
{
    public function refund(string $paymentId, int $amountCents): bool;
}