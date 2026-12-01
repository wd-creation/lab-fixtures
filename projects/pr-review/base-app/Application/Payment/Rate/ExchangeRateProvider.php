<?php

declare(strict_types=1);

namespace Payment\Application\Payment\Rate;

interface ExchangeRateProvider
{
    public function getRate(string $from, string $to): float;
}