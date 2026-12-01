<?php

declare(strict_types=1);

namespace Payment\Domain\Payment;

enum PaymentMethod: string
{
    case Card = 'card';
    case Sepa = 'sepa';
    case Wallet = 'wallet';
}