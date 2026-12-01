<?php

declare(strict_types=1);

namespace Payment\Infrastructure\Notification;

use Payment\Domain\Payment\NotificationPort;
use Payment\Domain\Payment\PaymentId;

final class LogNotificationAdapter implements NotificationPort
{
    public function paymentCompleted(PaymentId $id): void
    {
        // fixture: no-op
    }
}