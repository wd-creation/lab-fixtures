<?php

declare(strict_types=1);

namespace Payment\Infrastructure\Http;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Minimal PSR-18 client for the fixture (no curl in application code).
 */
final class NativeHttpClient implements ClientInterface
{
    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        throw new \RuntimeException('HTTP not wired in fixture unit context.');
    }
}