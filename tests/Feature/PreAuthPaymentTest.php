<?php

use Aftandilmmd\OderoPayment\DTOs\Response\PaymentResponse;

it('completes post-auth payment', function () {
    $mock = createMockService([
        mockResponse(loadFixture('payment')),
    ]);

    $response = $mock->service->postAuthPayment(12345, 100.0);

    expect($response)
        ->toBeInstanceOf(PaymentResponse::class)
        ->id->toBe(12345)
        ->paymentStatus->toBe('SUCCESS');

    $request = $mock->history[0]['request'];
    $body = json_decode($request->getBody()->getContents(), true);

    expect((string) $request->getUri())->toContain('/payment/v1/card-payments/12345/post-auth')
        ->and($request->getMethod())->toBe('POST')
        ->and($body['paidPrice'])->toEqual(100.0);
});
