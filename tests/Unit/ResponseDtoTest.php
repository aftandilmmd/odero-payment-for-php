<?php

use Aftandilmmd\OderoPayment\DTOs\Response\CheckoutInitResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\OderoResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\PaymentResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\ThreeDsInitResponse;

// ── OderoResponse ──

it('is successful when errors is null', function () {
    $response = OderoResponse::fromArray([
        'data' => ['id' => 1],
        'errors' => null,
    ]);

    expect($response->isSuccessful())->toBeTrue()
        ->and($response->hasErrors())->toBeFalse();
});

it('has errors when errors array is present', function () {
    $response = OderoResponse::fromArray([
        'data' => null,
        'errors' => ['errorCode' => '10051', 'errorDescription' => 'Invalid card'],
    ]);

    expect($response->isSuccessful())->toBeFalse()
        ->and($response->hasErrors())->toBeTrue()
        ->and($response->errors['errorCode'])->toBe('10051');
});

it('preserves raw data', function () {
    $raw = ['data' => ['id' => 5], 'errors' => null, 'statusCode' => 200];
    $response = OderoResponse::fromArray($raw);

    expect($response->rawData)->toBe($raw);
});

it('handles empty response', function () {
    $response = OderoResponse::fromArray([]);

    expect($response->data)->toBeNull()
        ->and($response->errors)->toBeNull()
        ->and($response->isSuccessful())->toBeTrue();
});

// ── PaymentResponse ──

it('maps all payment response fields', function () {
    $response = PaymentResponse::fromArray([
        'data' => [
            'id' => 123,
            'conversationId' => 'conv-1',
            'orderId' => 'ord-1',
            'price' => 100.0,
            'paidPrice' => 100.0,
            'walletPrice' => 0.0,
            'installment' => 1,
            'paymentStatus' => 'SUCCESS',
            'paymentType' => 'CARD',
            'paymentGroup' => 'PRODUCT',
            'paymentPhase' => 'AUTH',
            'currency' => 'AZN',
            'isThreeDS' => false,
            'merchantCommissionRate' => 0.029,
            'merchantCommissionRateAmount' => 2.9,
            'pfCommissionRateAmount' => 0.5,
            'cardUserKey' => 'cuk-1',
            'cardToken' => 'ct-1',
            'paidWithStoredCard' => false,
            'binNumber' => '450803',
            'lastFourDigits' => '4509',
            'cardType' => 'CREDIT_CARD',
            'cardAssociation' => 'VISA',
            'cardBrand' => 'Bonus',
            'cardHolderName' => 'John Doe',
            'buyerId' => 2001,
            'createdDate' => '2026-01-15',
            'paymentTransactions' => [['id' => 99]],
        ],
        'errors' => null,
    ]);

    expect($response->id)->toBe(123)
        ->and($response->conversationId)->toBe('conv-1')
        ->and($response->orderId)->toBe('ord-1')
        ->and($response->price)->toBe(100.0)
        ->and($response->installment)->toBe(1)
        ->and($response->paymentStatus)->toBe('SUCCESS')
        ->and($response->isThreeDS)->toBeFalse()
        ->and($response->binNumber)->toBe('450803')
        ->and($response->cardUserKey)->toBe('cuk-1')
        ->and($response->paidWithStoredCard)->toBeFalse()
        ->and($response->buyerId)->toBe(2001)
        ->and($response->paymentTransactions)->toHaveCount(1);
});

it('handles payment response with missing optional fields', function () {
    $response = PaymentResponse::fromArray([
        'data' => [
            'id' => 123,
            'paymentStatus' => 'SUCCESS',
        ],
        'errors' => null,
    ]);

    expect($response->id)->toBe(123)
        ->and($response->conversationId)->toBeNull()
        ->and($response->binNumber)->toBeNull()
        ->and($response->cardUserKey)->toBeNull()
        ->and($response->paymentTransactions)->toBeNull();
});

// ── ThreeDsInitResponse ──

it('decodes 3ds html content', function () {
    $html = '<html>3DS</html>';
    $encoded = base64_encode($html);

    $response = ThreeDsInitResponse::fromArray([
        'data' => [
            'htmlContent' => $encoded,
            'conversationId' => 'conv-1',
        ],
        'errors' => null,
    ]);

    expect($response->htmlContent)->toBe($encoded)
        ->and($response->decodedHtml())->toBe($html);
});

it('returns null decoded html when content is null', function () {
    $response = ThreeDsInitResponse::fromArray([
        'data' => [],
        'errors' => null,
    ]);

    expect($response->decodedHtml())->toBeNull();
});

// ── CheckoutInitResponse ──

it('maps checkout init response fields', function () {
    $response = CheckoutInitResponse::fromArray([
        'data' => [
            'token' => 'tok-123',
            'pageUrl' => 'https://payment.odero.az/tok-123',
            'tokenExpireDate' => '2026-03-01T12:00:00',
        ],
        'errors' => null,
    ]);

    expect($response->token)->toBe('tok-123')
        ->and($response->pageUrl)->toBe('https://payment.odero.az/tok-123')
        ->and($response->tokenExpireDate)->toBe('2026-03-01T12:00:00');
});
