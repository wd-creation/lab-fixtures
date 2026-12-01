<?php

declare(strict_types=1);

namespace Payment\Application\Payment\Rate;

final class ExchangeRateService
{
    public function __construct(private ExchangeRateProvider $rates)
    {
    }

    public function convert(int $amountCents, string $from, string $to): int
    {
        $rate = $this->rates->getRate($from, $to);

        return (int) round($amountCents * $rate);
    }
}