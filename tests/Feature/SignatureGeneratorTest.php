<?php

use Aftandilmmd\OderoPayment\Services\SignatureGenerator;

it('generates correct signature', function () {
    $generator = new SignatureGenerator('api-key-123', 'secret-key-456');

    $fullUrl = 'https://sbx-api-gateway.odero.az/payment/v1/card-payments';
    $randomKey = 'random-uuid-789';
    $requestBody = '{"price":100}';

    $signature = $generator->generate($fullUrl, $randomKey, $requestBody);

    $expected = base64_encode(hash('sha256', $fullUrl.'api-key-123'.'secret-key-456'.$randomKey.$requestBody, true));

    expect($signature)->toBe($expected);
});

it('generates signature with empty body for GET requests', function () {
    $generator = new SignatureGenerator('api-key-123', 'secret-key-456');

    $fullUrl = 'https://sbx-api-gateway.odero.az/payment/v1/cards';
    $randomKey = 'random-uuid-789';

    $signature = $generator->generate($fullUrl, $randomKey);

    $expected = base64_encode(hash('sha256', $fullUrl.'api-key-123'.'secret-key-456'.$randomKey, true));

    expect($signature)->toBe($expected);
});

it('returns the api key', function () {
    $generator = new SignatureGenerator('my-api-key', 'my-secret');

    expect($generator->getApiKey())->toBe('my-api-key');
});

it('produces different signatures for different urls', function () {
    $generator = new SignatureGenerator('api-key', 'secret-key');
    $randomKey = 'same-random-key';

    $sig1 = $generator->generate('https://example.com/path-a', $randomKey);
    $sig2 = $generator->generate('https://example.com/path-b', $randomKey);

    expect($sig1)->not->toBe($sig2);
});

it('produces different signatures for different random keys', function () {
    $generator = new SignatureGenerator('api-key', 'secret-key');
    $url = 'https://example.com/path';

    $sig1 = $generator->generate($url, 'key-1');
    $sig2 = $generator->generate($url, 'key-2');

    expect($sig1)->not->toBe($sig2);
});
