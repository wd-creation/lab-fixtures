<?php

declare(strict_types=1);

namespace Payment\Infrastructure\Bootstrap;

use Payment\Application\Payment\CreatePayment\CreatePaymentHandler;
use Payment\Application\Payment\GetPayment\GetPaymentHandler;
use Payment\Application\Payment\InvoiceService;
use Payment\Application\Payment\Rate\ExchangeRateService;
use Payment\Infrastructure\Http\NativeHttpClient;
use Payment\Infrastructure\Notification\LogNotificationAdapter;
use Payment\Infrastructure\Payment\PdoPaymentRepository;
use Payment\Infrastructure\Payment\RateClient;
use Psr\Http\Message\RequestFactoryInterface;

/**
 * Composition root — allowed to wire concrete infrastructure types.
 */
final class CompositionRoot
{
    public function __construct(
        private NativeHttpClient $http,
        private RequestFactoryInterface $requests,
        private PdoPaymentRepository $payments,
        private LogNotificationAdapter $notifications,
        private RateClient $rates,
        private CreatePaymentHandler $createHandler,
        private GetPaymentHandler $getHandler,
        private ExchangeRateService $exchange,
        private InvoiceService $invoices,
    ) {
    }
}