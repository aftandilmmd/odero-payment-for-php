<?php

use Aftandilmmd\OderoPayment\DTOs\Response\PayByLinkResponse;

it('creates a pay by link product', function () {
    $mock = createMockService([
        mockResponse(loadFixture('pay-by-link')),
    ]);

    $response = $mock->service->createPayByLink([
        'name' => 'Test Product',
        'price' => 49.99,
        'currency' => 'AZN',
    ]);

    expect($response)
        ->toBeInstanceOf(PayByLinkResponse::class)
        ->id->toBe(9001)
        ->status->toBe('ACTIVE')
        ->name->toBe('Test Product')
        ->price->toBe(49.99)
        ->token->toBe('pbl-token-abc')
        ->url->not->toBeNull()
        ->qrCodeUrl->not->toBeNull()
        ->isSuccessful()->toBeTrue();

    $request = $mock->history[0]['request'];

    expect((string) $request->getUri())->toContain('/tokenlink/v1/products')
        ->and($request->getMethod())->toBe('POST');
});

it('updates a pay by link product', function () {
    $mock = createMockService([
        mockResponse(loadFixture('pay-by-link')),
    ]);

    $response = $mock->service->updatePayByLink(9001, ['name' => 'Updated Product']);

    expect($response)->toBeInstanceOf(PayByLinkResponse::class);

    $request = $mock->history[0]['request'];

    expect((string) $request->getUri())->toContain('/tokenlink/v1/products/9001')
        ->and($request->getMethod())->toBe('PUT');
});

it('retrieves a pay by link product', function () {
    $mock = createMockService([
        mockResponse(loadFixture('pay-by-link')),
    ]);

    $response = $mock->service->retrievePayByLink(9001);

    expect($response)
        ->toBeInstanceOf(PayByLinkResponse::class)
        ->id->toBe(9001);
});
