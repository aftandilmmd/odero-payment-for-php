<?php

use Aftandilmmd\OderoPayment\Contracts\OderoServiceInterface;
use Aftandilmmd\OderoPayment\OderoFactory;
use GuzzleHttp\Client;
use Psr\Log\LoggerInterface;

it('creates service with minimal config', function () {
    $service = OderoFactory::create([
        'api_key' => 'my-key',
        'secret_key' => 'my-secret',
    ]);

    expect($service)->toBeInstanceOf(OderoServiceInterface::class);
});

it('applies default config values', function () {
    $mock = createMockService([
        mockResponse(loadFixture('payment')),
    ]);

    $mock->service->createPayment(['price' => 100]);

    $request = $mock->history[0]['request'];
    $uri = (string) $request->getUri();

    expect($uri)->toContain('sbx-api-gateway.odero.az')
        ->and($request->getHeaderLine('x-auth-version'))->toBe('V1');
});

it('accepts custom guzzle client', function () {
    $mock = createMockService([
        mockResponse(loadFixture('payment')),
    ]);

    $response = $mock->service->createPayment(['price' => 50]);

    expect($response->id)->toBe(12345);
});

it('uses turkey sandbox url when region is tr', function () {
    $history = [];
    $mockHandler = new \GuzzleHttp\Handler\MockHandler([
        mockResponse(loadFixture('payment')),
    ]);
    $stack = \GuzzleHttp\HandlerStack::create($mockHandler);
    $stack->push(\GuzzleHttp\Middleware::history($history));

    $client = new Client(['handler' => $stack]);

    $service = OderoFactory::create([
        'api_key' => 'key',
        'secret_key' => 'secret',
        'region' => 'tr',
        'sandbox' => true,
    ], $client);

    $service->createPayment(['price' => 100]);

    $uri = (string) $history[0]['request']->getUri();

    expect($uri)->toContain('sandbox-api-gateway.oderopay.com.tr');
});

it('uses live url when sandbox is false', function () {
    $history = [];
    $mockHandler = new \GuzzleHttp\Handler\MockHandler([
        mockResponse(loadFixture('payment')),
    ]);
    $stack = \GuzzleHttp\HandlerStack::create($mockHandler);
    $stack->push(\GuzzleHttp\Middleware::history($history));

    $client = new Client(['handler' => $stack]);

    $service = OderoFactory::create([
        'api_key' => 'key',
        'secret_key' => 'secret',
        'region' => 'az',
        'sandbox' => false,
    ], $client);

    $service->createPayment(['price' => 100]);

    $uri = (string) $history[0]['request']->getUri();

    expect($uri)->toContain('api-gateway.odero.az')
        ->and($uri)->not->toContain('sbx-');
});

it('uses turkey live url', function () {
    $history = [];
    $mockHandler = new \GuzzleHttp\Handler\MockHandler([
        mockResponse(loadFixture('payment')),
    ]);
    $stack = \GuzzleHttp\HandlerStack::create($mockHandler);
    $stack->push(\GuzzleHttp\Middleware::history($history));

    $client = new Client(['handler' => $stack]);

    $service = OderoFactory::create([
        'api_key' => 'key',
        'secret_key' => 'secret',
        'region' => 'tr',
        'sandbox' => false,
    ], $client);

    $service->createPayment(['price' => 100]);

    $uri = (string) $history[0]['request']->getUri();

    expect($uri)->toContain('api-gateway.oderopay.com.tr')
        ->and($uri)->not->toContain('sandbox');
});

it('accepts psr-3 logger', function () {
    $logger = new class implements LoggerInterface
    {
        public array $logs = [];

        public function emergency(\Stringable|string $message, array $context = []): void {}

        public function alert(\Stringable|string $message, array $context = []): void {}

        public function critical(\Stringable|string $message, array $context = []): void {}

        public function error(\Stringable|string $message, array $context = []): void {}

        public function warning(\Stringable|string $message, array $context = []): void {}

        public function notice(\Stringable|string $message, array $context = []): void {}

        public function info(\Stringable|string $message, array $context = []): void {}

        public function debug(\Stringable|string $message, array $context = []): void
        {
            $this->logs[] = ['message' => $message, 'context' => $context];
        }

        public function log($level, \Stringable|string $message, array $context = []): void {}
    };

    $mockHandler = new \GuzzleHttp\Handler\MockHandler([
        mockResponse(loadFixture('payment')),
    ]);
    $stack = \GuzzleHttp\HandlerStack::create($mockHandler);
    $client = new Client(['handler' => $stack]);

    $service = OderoFactory::create([
        'api_key' => 'key',
        'secret_key' => 'secret',
        'logging' => ['enabled' => true],
    ], $client, $logger);

    $service->createPayment(['price' => 100]);

    expect($logger->logs)->toHaveCount(2)
        ->and($logger->logs[0]['message'])->toBe('Odero API Request')
        ->and($logger->logs[0]['context']['method'])->toBe('POST')
        ->and($logger->logs[1]['message'])->toBe('Odero API Response')
        ->and($logger->logs[1]['context']['status'])->toBe(200);
});

it('does not log when logging is disabled', function () {
    $logger = new class implements LoggerInterface
    {
        public array $logs = [];

        public function emergency(\Stringable|string $message, array $context = []): void {}

        public function alert(\Stringable|string $message, array $context = []): void {}

        public function critical(\Stringable|string $message, array $context = []): void {}

        public function error(\Stringable|string $message, array $context = []): void {}

        public function warning(\Stringable|string $message, array $context = []): void {}

        public function notice(\Stringable|string $message, array $context = []): void {}

        public function info(\Stringable|string $message, array $context = []): void {}

        public function debug(\Stringable|string $message, array $context = []): void
        {
            $this->logs[] = $message;
        }

        public function log($level, \Stringable|string $message, array $context = []): void {}
    };

    $mockHandler = new \GuzzleHttp\Handler\MockHandler([
        mockResponse(loadFixture('payment')),
    ]);
    $stack = \GuzzleHttp\HandlerStack::create($mockHandler);
    $client = new Client(['handler' => $stack]);

    $service = OderoFactory::create([
        'api_key' => 'key',
        'secret_key' => 'secret',
        'logging' => ['enabled' => false],
    ], $client, $logger);

    $service->createPayment(['price' => 100]);

    expect($logger->logs)->toBeEmpty();
});
