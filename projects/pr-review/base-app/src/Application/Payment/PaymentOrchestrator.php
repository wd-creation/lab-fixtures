<?php

declare(strict_types=1);

namespace Payment\Application\Payment;

use Payment\Application\Payment\CreatePayment\CreatePaymentCommand;
use Payment\Application\Payment\CreatePayment\CreatePaymentHandler;
use Payment\Domain\Payment\PaymentId;
use Payment\Domain\Payment\PaymentRepository;

final class PaymentOrchestrator
{
    public function __construct(
        private CreatePaymentHandler $create,
        private PaymentRepository $payments,
    ) {
    }

    public function createAndRemember(CreatePaymentCommand $command): PaymentId
    {
        ($this->create)($command);

        return new PaymentId($command->paymentId);
    }
}