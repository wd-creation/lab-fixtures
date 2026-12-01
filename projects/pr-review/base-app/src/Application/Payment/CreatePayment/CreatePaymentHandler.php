<?php

declare(strict_types=1);

namespace Payment\Application\Payment\CreatePayment;

use Payment\Domain\Payment\Money;
use Payment\Domain\Payment\Payment;
use Payment\Domain\Payment\PaymentId;
use Payment\Domain\Payment\PaymentMethod;
use Payment\Domain\Payment\PaymentRepository;
use Payment\Domain\Payment\PaymentStatus;

final class CreatePaymentHandler
{
    public function __construct(private PaymentRepository $payments)
    {
    }

    public function __invoke(CreatePaymentCommand $command): void
    {
        $method = PaymentMethod::from($command->method);
        $payment = new Payment(
            new PaymentId($command->paymentId),
            new Money($command->amountCents, $command->currency),
            PaymentStatus::Pending,
            $method,
        );
        $this->payments->save($payment);
    }
}