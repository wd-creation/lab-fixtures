<?php

declare(strict_types=1);

namespace Payment\Application\Payment\GetPayment;

final readonly class GetPaymentQuery
{
    public function __construct(public string $paymentId)
    {
    }
}