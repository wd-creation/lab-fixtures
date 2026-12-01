<?php

declare(strict_types=1);

namespace Payment\Domain\Payment;

interface NotificationPort
{
    public function paymentCompleted(PaymentId $id): void;
}