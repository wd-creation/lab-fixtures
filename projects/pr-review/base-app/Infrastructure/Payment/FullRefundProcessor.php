<?php

declare(strict_types=1);

namespace Payment\Infrastructure\Payment;

use Payment\Application\Payment\Refund\RefundProcessor;

final class FullRefundProcessor implements RefundProcessor
{
    public function refund(string $paymentId, int $amountCents): bool
    {
        return $amountCents > 0;
    }
}