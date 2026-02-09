<?php

use Aftandilmmd\OderoPayment\DTOs\Response\PartialRefundResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\RefundResponse;

it('creates a full refund', function () {
    $mock = createMockService([
        mockResponse(loadFixture('refund')),
    ]);

    $response = $mock->service->refund(12345);

    expect($response)
        ->toBeInstanceOf(RefundResponse::class)
        ->id->toBe(5001)
        ->status->toBe('SUCCESS')
        ->refundPrice->toBe(100.0)
        ->refundType->toBe('REFUND')
        ->refundDestinationType->toBe('CARD')
        ->paymentId->toBe(12345)
        ->isSuccessful()->toBeTrue();

    $request = $mock->history[0]['request'];
    $body = json_decode($request->getBody()->getContents(), true);

    expect((string) $request->getUri())->toContain('/payment/v1/refunds')
        ->and($request->getMethod())->toBe('POST')
        ->and($body['paymentId'])->toBe(12345);
});

it('creates a refund with optional params', function () {
    $mock = createMockService([
        mockResponse(loadFixture('refund')),
    ]);

    $mock->service->refund(12345, 'conv-123', 'CARD');

    $request = $mock->history[0]['request'];
    $body = json_decode($request->getBody()->getContents(), true);

    expect($body['paymentId'])->toBe(12345)
        ->and($body['conversationId'])->toBe('conv-123')
        ->and($body['refundDestinationType'])->toBe('CARD');
});

it('retrieves a refund', function () {
    $mock = createMockService([
        mockResponse(loadFixture('refund')),
    ]);

    $response = $mock->service->retrieveRefund(5001);

    expect($response)
        ->toBeInstanceOf(RefundResponse::class)
        ->id->toBe(5001);
});

it('creates a partial refund', function () {
    $mock = createMockService([
        mockResponse(loadFixture('partial-refund')),
    ]);

    $response = $mock->service->partialRefund(99, 30.0);

    expect($response)
        ->toBeInstanceOf(PartialRefundResponse::class)
        ->id->toBe(7001)
        ->status->toBe('SUCCESS')
        ->refundPrice->toBe(30.0)
        ->isAfterSettlement->toBeFalse()
        ->paymentTransactionId->toBe(99);

    $request = $mock->history[0]['request'];
    $body = json_decode($request->getBody()->getContents(), true);

    expect((string) $request->getUri())->toContain('/payment/v1/refund-transactions')
        ->and($body['paymentTransactionId'])->toBe(99)
        ->and($body['refundPrice'])->toEqual(30.0);
});

it('retrieves a partial refund', function () {
    $mock = createMockService([
        mockResponse(loadFixture('partial-refund')),
    ]);

    $response = $mock->service->retrievePartialRefund(7001);

    expect($response)
        ->toBeInstanceOf(PartialRefundResponse::class)
        ->id->toBe(7001);
});
