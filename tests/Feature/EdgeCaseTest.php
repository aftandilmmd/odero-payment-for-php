<?php

use Aftandilmmd\OderoPayment\Exceptions\OderoAuthenticationException;
use Aftandilmmd\OderoPayment\Exceptions\OderoException;
use Aftandilmmd\OderoPayment\OderoFactory;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;

// ── Retry on 5xx ──

it('retries on 500 server error and succeeds on second attempt', function () {
    $mock = new MockHandler([
        new Response(500, [], json_encode(['errors' => ['errorDescription' => 'Internal Server Error']])),
        new Response(200, [], json_encode(loadFixture('payment'))),
    ]);

    $history = [];
    $stack = HandlerStack::create($mock);
    $stack->push(Middleware::history($history));
    $client = new Client(['handler' => $stack]);

    $service = OderoFactory::create([
        'api_key' => 'key',
        'secret_key' => 'secret',
        'retry' => ['times' => 3, 'sleep' => 0],
    ], $client);

    $response = $service->createPayment(['price' => 100]);

    expect($response->id)->toBe(12345)
        ->and($history)->toHaveCount(2);
});

it('retries on 502 bad gateway', function () {
    $mock = new MockHandler([
        new Response(502, [], ''),
        new Response(503, [], ''),
        new Response(200, [], json_encode(loadFixture('payment'))),
    ]);

    $history = [];
    $stack = HandlerStack::create($mock);
    $stack->push(Middleware::history($history));
    $client = new Client(['handler' => $stack]);

    $service = OderoFactory::create([
        'api_key' => 'key',
        'secret_key' => 'secret',
        'retry' => ['times' => 3, 'sleep' => 0],
    ], $client);

    $response = $service->createPayment(['price' => 100]);

    expect($response->id)->toBe(12345)
        ->and($history)->toHaveCount(3);
});

// ── No retry on 4xx ──

it('does not retry on 400 client error', function () {
    $mock = new MockHandler([
        new Response(400, [], json_encode(loadFixture('error'))),
    ]);

    $history = [];
    $stack = HandlerStack::create($mock);
    $stack->push(Middleware::history($history));
    $client = new Client(['handler' => $stack]);

    $service = OderoFactory::create([
        'api_key' => 'key',
        'secret_key' => 'secret',
        'retry' => ['times' => 3, 'sleep' => 0],
    ], $client);

    try {
        $service->createPayment(['price' => 100]);
    } catch (OderoException) {
    }

    expect($history)->toHaveCount(1);
});

it('does not retry on 401 auth failure', function () {
    $mock = new MockHandler([
        new Response(401, [], json_encode(['message' => 'Unauthorized'])),
    ]);

    $history = [];
    $stack = HandlerStack::create($mock);
    $stack->push(Middleware::history($history));
    $client = new Client(['handler' => $stack]);

    $service = OderoFactory::create([
        'api_key' => 'key',
        'secret_key' => 'secret',
        'retry' => ['times' => 3, 'sleep' => 0],
    ], $client);

    try {
        $service->createPayment(['price' => 100]);
    } catch (OderoAuthenticationException) {
    }

    expect($history)->toHaveCount(1);
});

// ── Connection failures ──

it('retries on connection failure and succeeds', function () {
    $mock = new MockHandler([
        new ConnectException('Connection timed out', new Request('POST', '/test')),
        new Response(200, [], json_encode(loadFixture('payment'))),
    ]);

    $history = [];
    $stack = HandlerStack::create($mock);
    $stack->push(Middleware::history($history));
    $client = new Client(['handler' => $stack]);

    $service = OderoFactory::create([
        'api_key' => 'key',
        'secret_key' => 'secret',
        'retry' => ['times' => 3, 'sleep' => 0],
    ], $client);

    $response = $service->createPayment(['price' => 100]);

    expect($response->id)->toBe(12345);
});

it('throws exception after all connection retries exhausted', function () {
    $mock = new MockHandler([
        new ConnectException('Timeout', new Request('POST', '/test')),
        new ConnectException('Timeout', new Request('POST', '/test')),
        new ConnectException('Timeout', new Request('POST', '/test')),
        new ConnectException('Timeout', new Request('POST', '/test')),
    ]);

    $stack = HandlerStack::create($mock);
    $client = new Client(['handler' => $stack]);

    $service = OderoFactory::create([
        'api_key' => 'key',
        'secret_key' => 'secret',
        'retry' => ['times' => 3, 'sleep' => 0],
    ], $client);

    $service->createPayment(['price' => 100]);
})->throws(OderoException::class, 'Odero API connection failed after 4 attempts');

// ── Error response parsing ──

it('parses error with errorDescription field', function () {
    $mock = createMockService([
        mockResponse([
            'data' => null,
            'errors' => [
                'errorCode' => '10051',
                'errorDescription' => 'Insufficient funds',
                'errorGroup' => 'BANK',
            ],
        ], 400),
    ]);

    try {
        $mock->service->createPayment(['price' => 100]);
        test()->fail('Expected exception');
    } catch (OderoException $e) {
        expect($e->getMessage())->toBe('Insufficient funds')
            ->and($e->getCode())->toBe(400)
            ->and($e->errors['errorCode'])->toBe('10051')
            ->and($e->errors['errorGroup'])->toBe('BANK');
    }
});

it('parses error with message field when no errorDescription', function () {
    $mock = createMockService([
        mockResponse(['message' => 'Bad request'], 400),
    ]);

    try {
        $mock->service->createPayment(['price' => 100]);
        test()->fail('Expected exception');
    } catch (OderoException $e) {
        expect($e->getMessage())->toBe('Bad request')
            ->and($e->getCode())->toBe(400);
    }
});

it('uses default error message when body has no message', function () {
    $mock = createMockService([
        mockResponse([], 400),
    ]);

    try {
        $mock->service->createPayment(['price' => 100]);
        test()->fail('Expected exception');
    } catch (OderoException $e) {
        expect($e->getMessage())->toBe('Odero API error')
            ->and($e->getCode())->toBe(400);
    }
});

it('handles 403 forbidden error', function () {
    $mock = createMockService([
        mockResponse(['message' => 'Forbidden'], 403),
    ]);

    $mock->service->createPayment(['price' => 100]);
})->throws(OderoException::class, 'Forbidden');

it('handles 404 not found error', function () {
    $mock = createMockService([
        mockResponse(['message' => 'Not found'], 404),
    ]);

    $mock->service->retrievePayment(999999);
})->throws(OderoException::class, 'Not found');

it('handles 422 validation error', function () {
    $mock = createMockService([
        mockResponse([
            'errors' => [
                'errorDescription' => 'Price must be greater than 0',
                'errorGroup' => 'VALIDATION',
            ],
        ], 422),
    ]);

    $mock->service->createPayment(['price' => -1]);
})->throws(OderoException::class, 'Price must be greater than 0');

// ── GET requests send no body ──

it('does not send body for GET requests', function () {
    $mock = createMockService([
        mockResponse(loadFixture('payment-report')),
    ]);

    $mock->service->retrievePayment(12345);

    $request = $mock->history[0]['request'];

    expect($request->getMethod())->toBe('GET')
        ->and((string) $request->getBody())->toBe('');
});

// ── Query parameters on GET ──

it('appends query parameters to URL for search', function () {
    $mock = createMockService([
        mockResponse(loadFixture('search-payments')),
    ]);

    $mock->service->searchPayments([
        'paymentStatus' => 'SUCCESS',
        'currency' => 'AZN',
        'minPrice' => 10,
        'maxPrice' => 500,
        'page' => 0,
        'size' => 20,
    ]);

    $request = $mock->history[0]['request'];
    $uri = (string) $request->getUri();

    expect($uri)->toContain('paymentStatus=SUCCESS')
        ->and($uri)->toContain('currency=AZN')
        ->and($uri)->toContain('minPrice=10')
        ->and($uri)->toContain('maxPrice=500')
        ->and($uri)->toContain('page=0')
        ->and($uri)->toContain('size=20');
});

// ── DELETE with query ──

it('sends DELETE request with query params for card deletion', function () {
    $mock = createMockService([
        mockResponse(['data' => null, 'errors' => null]),
    ]);

    $mock->service->deleteStoredCard([
        'cardUserKey' => 'cuk-abc',
        'cardToken' => 'ct-xyz',
    ]);

    $request = $mock->history[0]['request'];
    $uri = (string) $request->getUri();

    expect($request->getMethod())->toBe('DELETE')
        ->and($uri)->toContain('cardUserKey=cuk-abc')
        ->and($uri)->toContain('cardToken=ct-xyz');
});

// ── PUT method ──

it('sends PUT request for updates', function () {
    $mock = createMockService([
        mockResponse(loadFixture('pay-by-link')),
    ]);

    $mock->service->updatePayByLink(9001, ['name' => 'Updated', 'price' => 59.99]);

    $request = $mock->history[0]['request'];
    $body = json_decode($request->getBody()->getContents(), true);

    expect($request->getMethod())->toBe('PUT')
        ->and($body['name'])->toBe('Updated')
        ->and($body['price'])->toEqual(59.99);
});

// ── UUID format ──

it('generates valid uuid v4 in request headers', function () {
    $mock = createMockService([
        mockResponse(loadFixture('payment')),
    ]);

    $mock->service->createPayment(['price' => 100]);

    $rndKey = $mock->history[0]['request']->getHeaderLine('x-rnd-key');

    expect($rndKey)->toMatch('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/');
});

// ── Signature is computed correctly ──

it('computes signature using full url with query params', function () {
    $mock = createMockService([
        mockResponse(loadFixture('search-payments')),
    ]);

    $mock->service->searchPayments(['status' => 'SUCCESS']);

    $request = $mock->history[0]['request'];
    $signature = $request->getHeaderLine('x-signature');

    expect($signature)->not->toBeEmpty()
        ->and(base64_decode($signature, true))->not->toBeFalse();
});

// ── Custom retry config ──

it('respects custom retry times config of zero', function () {
    $mock = new MockHandler([
        new ConnectException('Timeout', new Request('POST', '/test')),
    ]);

    $stack = HandlerStack::create($mock);
    $client = new Client(['handler' => $stack]);

    $service = OderoFactory::create([
        'api_key' => 'key',
        'secret_key' => 'secret',
        'retry' => ['times' => 0, 'sleep' => 0],
    ], $client);

    $service->createPayment(['price' => 100]);
})->throws(OderoException::class, 'Odero API connection failed after 1 attempts');
