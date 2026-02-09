<?php

use Aftandilmmd\OderoPayment\DTOs\Response\BuyerResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\OderoResponse;

it('creates a buyer', function () {
    $mock = createMockService([
        mockResponse(loadFixture('buyer')),
    ]);

    $response = $mock->service->createBuyer([
        'name' => 'Test',
        'surname' => 'User',
        'email' => 'test@example.com',
        'gsmNumber' => '+994501234567',
    ]);

    expect($response)
        ->toBeInstanceOf(BuyerResponse::class)
        ->id->toBe(2001)
        ->status->toBe('ACTIVE')
        ->isSuccessful()->toBeTrue();

    $request = $mock->history[0]['request'];

    expect((string) $request->getUri())->toContain('/onboarding/v1/buyers')
        ->and($request->getMethod())->toBe('POST');
});

it('updates a buyer', function () {
    $mock = createMockService([
        mockResponse(loadFixture('buyer')),
    ]);

    $response = $mock->service->updateBuyer(2001, ['name' => 'Updated']);

    expect($response)->toBeInstanceOf(BuyerResponse::class);

    $request = $mock->history[0]['request'];

    expect((string) $request->getUri())->toContain('/onboarding/v1/buyers/2001')
        ->and($request->getMethod())->toBe('PUT');
});

it('retrieves a buyer', function () {
    $mock = createMockService([
        mockResponse(loadFixture('buyer')),
    ]);

    $response = $mock->service->retrieveBuyer(2001);

    expect($response)
        ->toBeInstanceOf(BuyerResponse::class)
        ->id->toBe(2001);
});

it('approves payment transactions', function () {
    $mock = createMockService([
        mockResponse(loadFixture('approve-transactions')),
    ]);

    $response = $mock->service->approveTransactions([99, 100]);

    expect($response)->toBeInstanceOf(OderoResponse::class);

    $request = $mock->history[0]['request'];
    $body = json_decode($request->getBody()->getContents(), true);

    expect((string) $request->getUri())->toContain('/payment/v1/payment-transactions/approve')
        ->and($body['paymentTransactionIds'])->toBe([99, 100])
        ->and($body['isTransactional'])->toBe(false);
});

it('disapproves payment transactions', function () {
    $mock = createMockService([
        mockResponse(loadFixture('approve-transactions')),
    ]);

    $response = $mock->service->disapproveTransactions([99, 100], true);

    expect($response)->toBeInstanceOf(OderoResponse::class);

    $request = $mock->history[0]['request'];
    $body = json_decode($request->getBody()->getContents(), true);

    expect((string) $request->getUri())->toContain('/payment/v1/payment-transactions/disapprove')
        ->and($body['isTransactional'])->toBe(true);
});
