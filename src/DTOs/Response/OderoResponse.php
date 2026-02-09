<?php

namespace Aftandilmmd\OderoPayment\DTOs\Response;

readonly class OderoResponse
{
    public function __construct(
        public ?array $data = null,
        public ?array $errors = null,
        public ?array $rawData = null,
    ) {}

    public static function fromArray(array $response): static
    {
        return new static(
            data: $response['data'] ?? null,
            errors: $response['errors'] ?? null,
            rawData: $response,
        );
    }

    public function isSuccessful(): bool
    {
        return empty($this->errors);
    }

    public function hasErrors(): bool
    {
        return ! empty($this->errors);
    }
}
