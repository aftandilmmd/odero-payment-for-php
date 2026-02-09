<?php

use Aftandilmmd\OderoPayment\DTOs\Response\PaymentResponse;
use Aftandilmmd\OderoPayment\Exceptions\OderoAuthenticationException;
use Aftandilmmd\OderoPayment\Exceptions\OderoException;

it('creates a card payment', function () {
    $mock = createMockService([
        mockResponse(loadFixture('payment')),
    ]);

    $response = $mock->service->createPayment([
        'price' => 100.0,
        'paidPrice' => 100.0,
        'currency' => 'AZN',
        'paymentGroup' => 'PRODUCT',
        'card' => [
            'cardHolderName' => 'Test User',
            'cardNumber' => '4508034508034509',
            'expireYear' => '2030',
            'expireMonth' => '12',
            'cvc' => '000',
        ],
        'items' => [['name' => 'Test Product', 'price' => 100.0]],
    ]);

    expect($response)
        ->toBeInstanceOf(PaymentResponse::class)
        ->id->toBe(12345)
        ->price->toBe(100.0)
        ->paidPrice->toBe(100.0)
        ->paymentStatus->toBe('SUCCESS')
        ->cardType->toBe('CREDIT_CARD')
        ->cardAssociation->toBe('VISA')
        ->binNumber->toBe('450803')
        ->lastFourDigits->toBe('4509')
        ->isThreeDS->toBeFalse()
        ->isSuccessful()->toBeTrue();
});

it('maps payment transactions correctly', function () {
    $mock = createMockService([
        mockResponse(loadFixture('payment')),
    ]);

    $response = $mock->service->createPayment(['price' => 100.0]);

    expect($response->paymentTransactions)
        ->toBeArray()
        ->toHaveCount(1)
        ->and($response->paymentTransactions[0]['id'])->toBe(99);
});

it('throws exception on authentication failure', function () {
    $mock = createMockService([
        mockResponse(['message' => 'Unauthorized'], 401),
    ]);

    $mock->service->createPayment(['price' => 100.0]);
})->throws(OderoAuthenticationException::class);

it('throws exception on api error', function () {
    $mock = createMockService([
        mockResponse(loadFixture('error'), 400),
    ]);

    $mock->service->createPayment(['price' => 100.0]);
})->throws(OderoException::class, 'Invalid card number');

it('sends correct auth headers', function () {
    $mock = createMockService([
        mockResponse(loadFixture('payment')),
    ]);

    $mock->service->createPayment(['price' => 100.0]);

    $request = $mock->history[0]['request'];

    expect($request->getHeaderLine('x-api-key'))->toBe('test-api-key')
        ->and($request->getHeaderLine('x-rnd-key'))->not->toBeEmpty()
        ->and($request->getHeaderLine('x-auth-version'))->toBe('V1')
        ->and($request->getHeaderLine('x-signature'))->not->toBeEmpty()
        ->and($request->getHeaderLine('Content-Type'))->toBe('application/json');
});
