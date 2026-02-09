<?php

use Aftandilmmd\OderoPayment\DTOs\Response\CheckoutInitResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\PaymentResponse;

it('initializes checkout payment', function () {
    $mock = createMockService([
        mockResponse(loadFixture('checkout-init')),
    ]);

    $response = $mock->service->initCheckout([
        'price' => 100.0,
        'paidPrice' => 100.0,
        'currency' => 'AZN',
        'paymentGroup' => 'PRODUCT',
        'conversationId' => 'conv-123',
        'items' => [['name' => 'Test', 'price' => 100.0]],
    ]);

    expect($response)
        ->toBeInstanceOf(CheckoutInitResponse::class)
        ->token->toBe('ckm-test-token-123')
        ->pageUrl->toBe('https://sbx-payment.odero.az/ckm-test-token-123')
        ->tokenExpireDate->toBe('2026-03-01T12:00:00')
        ->isSuccessful()->toBeTrue();

    $request = $mock->history[0]['request'];

    expect($request->getHeaderLine('x-api-key'))->not->toBeEmpty()
        ->and($request->getHeaderLine('x-rnd-key'))->not->toBeEmpty()
        ->and($request->getHeaderLine('x-auth-version'))->not->toBeEmpty()
        ->and($request->getHeaderLine('x-signature'))->not->toBeEmpty();
});

it('retrieves checkout payment', function () {
    $mock = createMockService([
        mockResponse(loadFixture('payment')),
    ]);

    $response = $mock->service->retrieveCheckout('ckm-test-token-123');

    expect($response)
        ->toBeInstanceOf(PaymentResponse::class)
        ->id->toBe(12345)
        ->paymentStatus->toBe('SUCCESS');
});
