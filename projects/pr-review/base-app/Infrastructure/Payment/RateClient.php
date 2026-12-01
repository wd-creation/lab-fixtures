<?php

declare(strict_types=1);

namespace Payment\Infrastructure\Payment;

use Payment\Application\Payment\Rate\ExchangeRateProvider;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;

final class RateClient implements ExchangeRateProvider
{
    public function __construct(
        private ClientInterface $http,
        private RequestFactoryInterface $requests,
    ) {
    }

    public function getRate(string $from, string $to): float
    {
        $request = $this->requests->createRequest(
            'GET',
            sprintf('https://rates.test/v1?from=%s&to=%s', rawurlencode($from), rawurlencode($to)),
        );
        $response = $this->http->sendRequest($request);
        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        return (float) ($data['rate'] ?? 1.0);
    }
}