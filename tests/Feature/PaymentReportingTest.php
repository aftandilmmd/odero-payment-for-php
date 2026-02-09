<?php

use Aftandilmmd\OderoPayment\DTOs\Response\PaymentReportResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\SearchPaymentsResponse;

it('retrieves a payment report', function () {
    $mock = createMockService([
        mockResponse(loadFixture('payment-report')),
    ]);

    $response = $mock->service->retrievePayment(12345);

    expect($response)
        ->toBeInstanceOf(PaymentReportResponse::class)
        ->id->toBe(12345)
        ->orderId->toBe('order-456')
        ->price->toBe(100.0)
        ->paymentStatus->toBe('SUCCESS')
        ->paymentCard->toBeArray()
        ->paymentTransactions->toBeArray()
        ->isSuccessful()->toBeTrue();
});

it('searches payments', function () {
    $mock = createMockService([
        mockResponse(loadFixture('search-payments')),
    ]);

    $response = $mock->service->searchPayments([
        'paymentStatus' => 'SUCCESS',
        'currency' => 'AZN',
    ]);

    expect($response)
        ->toBeInstanceOf(SearchPaymentsResponse::class)
        ->items->toBeArray()
        ->items->toHaveCount(2)
        ->totalSize->toBe(2)
        ->size->toBe(10);
});

it('sends query parameters for search', function () {
    $mock = createMockService([
        mockResponse(loadFixture('search-payments')),
    ]);

    $mock->service->searchPayments([
        'paymentStatus' => 'SUCCESS',
        'page' => 0,
        'size' => 10,
    ]);

    $request = $mock->history[0]['request'];
    $uri = (string) $request->getUri();

    expect($uri)->toContain('paymentStatus=SUCCESS')
        ->and($uri)->toContain('page=0');
});
