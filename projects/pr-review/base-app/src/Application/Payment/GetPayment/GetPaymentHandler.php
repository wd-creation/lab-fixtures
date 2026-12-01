<?php

declare(strict_types=1);

namespace Payment\Application\Payment\GetPayment;

use Payment\Domain\Payment\PaymentId;
use Payment\Domain\Payment\PaymentRepository;

final class GetPaymentHandler
{
    public function __construct(private PaymentRepository $payments)
    {
    }

    /**
     * @return array{id: string, amount_cents: int, currency: string, status: string}|null
     */
    public function __invoke(GetPaymentQuery $query): ?array
    {
        $payment = $this->payments->findById(new PaymentId($query->paymentId));
        if ($payment === null) {
            return null;
        }

        return [
            'id' => $payment->id->value,
            'amount_cents' => $payment->amount->amountCents,
            'currency' => $payment->amount->currency,
            'status' => $payment->status->value,
        ];
    }
}