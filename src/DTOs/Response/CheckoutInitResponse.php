<?php

namespace Aftandilmmd\OderoPayment\DTOs\Response;

readonly class CheckoutInitResponse extends OderoResponse
{
    public function __construct(
        public ?string $token = null,
        public ?string $pageUrl = null,
        public ?string $tokenExpireDate = null,
        ?array $data = null,
        ?array $errors = null,
        ?array $rawData = null,
    ) {
        parent::__construct($data, $errors, $rawData);
    }

    public static function fromArray(array $response): static
    {
        $data = $response['data'] ?? $response;

        return new static(
            token: $data['token'] ?? null,
            pageUrl: $data['pageUrl'] ?? null,
            tokenExpireDate: $data['tokenExpireDate'] ?? null,
            data: $response['data'] ?? null,
            errors: $response['errors'] ?? null,
            rawData: $response,
        );
    }
}
