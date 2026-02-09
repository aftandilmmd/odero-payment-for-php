<?php

use Aftandilmmd\OderoPayment\DTOs\Response\CardStorageResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\OderoResponse;

it('searches stored cards', function () {
    $mock = createMockService([
        mockResponse(loadFixture('card-storage')),
    ]);

    $response = $mock->service->searchStoredCards([
        'cardUserKey' => 'card-user-key-abc',
    ]);

    expect($response)
        ->toBeInstanceOf(CardStorageResponse::class)
        ->items->toBeArray()
        ->items->toHaveCount(1)
        ->totalSize->toBe(1);
});

it('deletes a stored card', function () {
    $mock = createMockService([
        mockResponse([
            'data' => null,
            'errors' => null,
        ]),
    ]);

    $response = $mock->service->deleteStoredCard([
        'cardUserKey' => 'card-user-key-abc',
        'cardToken' => 'card-token-xyz',
    ]);

    expect($response)->toBeInstanceOf(OderoResponse::class)
        ->isSuccessful()->toBeTrue();

    $request = $mock->history[0]['request'];

    expect($request->getMethod())->toBe('DELETE');
});
