<?php

use Aftandilmmd\OderoPayment\DTOs\Response\OderoResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\SubscriptionResponse;

it('retrieves a subscription', function () {
    $mock = createMockService([
        mockResponse(loadFixture('subscription')),
    ]);

    $response = $mock->service->retrieveSubscription(8001);

    expect($response)
        ->toBeInstanceOf(SubscriptionResponse::class)
        ->id->toBe(8001)
        ->price->toBe('29.99')
        ->periodType->toBe('30')
        ->status->toBe(0)
        ->isSuccessful()->toBeTrue();
});

it('searches subscriptions', function () {
    $mock = createMockService([
        mockResponse([
            'data' => [
                ['id' => 8001, 'status' => 0],
                ['id' => 8002, 'status' => 1],
            ],
            'errors' => null,
        ]),
    ]);

    $response = $mock->service->searchSubscriptions(['page' => 0, 'size' => 10]);

    expect($response)->toBeInstanceOf(OderoResponse::class)
        ->isSuccessful()->toBeTrue();
});

it('updates subscription status', function () {
    $mock = createMockService([
        mockResponse([
            'data' => null,
            'errors' => null,
        ]),
    ]);

    $response = $mock->service->updateSubscriptionStatus(8001, 1);

    expect($response)->toBeInstanceOf(OderoResponse::class);

    $request = $mock->history[0]['request'];
    $body = json_decode($request->getBody()->getContents(), true);

    expect((string) $request->getUri())->toContain('/payment/v1/subscription/8001/update-status')
        ->and($request->getMethod())->toBe('POST')
        ->and($body['subscriptionStatus'])->toBe(1);
});
