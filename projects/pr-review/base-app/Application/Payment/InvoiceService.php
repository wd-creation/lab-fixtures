<?php

declare(strict_types=1);

namespace Payment\Application\Payment;

use Payment\Application\Payment\Rate\ExchangeRateService;
use Payment\Domain\Payment\PaymentId;
use Payment\Domain\Payment\PaymentRepository;

final class InvoiceService
{
    public function __construct(
        private PaymentRepository $payments,
        private ExchangeRateService $rates,
    ) {
    }

    public function buildInvoiceNumber(PaymentId $id): string
    {
        return 'INV-' . $id->value;
    }
}