<?php

use Aftandilmmd\OderoPayment\DTOs\Response\BinResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\InstallmentResponse;

it('retrieves installment prices', function () {
    $mock = createMockService([
        mockResponse(loadFixture('installment')),
    ]);

    $response = $mock->service->getInstallments(100.0, 'AZN', '450803');

    expect($response)
        ->toBeInstanceOf(InstallmentResponse::class)
        ->binNumber->toBe('450803')
        ->price->toBe(100.0)
        ->cardType->toBe('CREDIT_CARD')
        ->cardAssociation->toBe('VISA')
        ->bankName->toBe('Kapital Bank')
        ->installmentPrices->toBeArray()
        ->installmentPrices->toHaveCount(2)
        ->isSuccessful()->toBeTrue();

    $request = $mock->history[0]['request'];
    $body = json_decode($request->getBody()->getContents(), true);

    expect((string) $request->getUri())->toContain('/payment/v1/installment-prices')
        ->and($body['price'])->toEqual(100.0)
        ->and($body['currency'])->toBe('AZN')
        ->and($body['binNumber'])->toBe('450803');
});

it('retrieves installments without bin number', function () {
    $mock = createMockService([
        mockResponse(loadFixture('installment')),
    ]);

    $mock->service->getInstallments(100.0, 'AZN');

    $request = $mock->history[0]['request'];
    $body = json_decode($request->getBody()->getContents(), true);

    expect($body['price'])->toEqual(100.0)
        ->and($body['currency'])->toBe('AZN')
        ->and(array_key_exists('binNumber', $body))->toBeFalse();
});

it('looks up a bin number', function () {
    $mock = createMockService([
        mockResponse(loadFixture('bin-lookup')),
    ]);

    $response = $mock->service->lookupBin('450803');

    expect($response)
        ->toBeInstanceOf(BinResponse::class)
        ->binNumber->toBe('450803')
        ->cardType->toBe('CREDIT_CARD')
        ->cardAssociation->toBe('VISA')
        ->bankName->toBe('Kapital Bank')
        ->bankCode->toBe(101)
        ->commercial->toBeFalse();

    $request = $mock->history[0]['request'];
    $body = json_decode($request->getBody()->getContents(), true);

    expect((string) $request->getUri())->toContain('/payment/v1/bin-numbers/lookup')
        ->and($body['binNumber'])->toBe('450803');
});
