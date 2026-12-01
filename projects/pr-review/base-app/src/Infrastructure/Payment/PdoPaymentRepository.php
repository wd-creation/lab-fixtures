<?php

declare(strict_types=1);

namespace Payment\Infrastructure\Payment;

use Payment\Domain\Payment\Money;
use Payment\Domain\Payment\Payment;
use Payment\Domain\Payment\PaymentId;
use Payment\Domain\Payment\PaymentMethod;
use Payment\Domain\Payment\PaymentRepository;
use Payment\Domain\Payment\PaymentStatus;

final class PdoPaymentRepository implements PaymentRepository
{
    /** @var array<string, array<string, mixed>> */
    private array $store = [];

    public function save(Payment $payment): void
    {
        $this->store[$payment->id->value] = [
            'amount' => $payment->amount->amountCents,
            'currency' => $payment->amount->currency,
            'status' => $payment->status->value,
            'method' => $payment->method->value,
        ];
    }

    public function findById(PaymentId $id): ?Payment
    {
        if (!isset($this->store[$id->value])) {
            return null;
        }
        $row = $this->store[$id->value];

        return new Payment(
            $id,
            new Money((int) $row['amount'], (string) $row['currency']),
            PaymentStatus::from((string) $row['status']),
            PaymentMethod::from((string) $row['method']),
        );
    }
}