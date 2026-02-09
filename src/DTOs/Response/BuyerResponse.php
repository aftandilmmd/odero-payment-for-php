<?php

namespace Aftandilmmd\OderoPayment\DTOs\Response;

readonly class BuyerResponse extends OderoResponse
{
    public function __construct(
        public ?int $id = null,
        public ?string $status = null,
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
            id: $data['id'] ?? null,
            status: $data['status'] ?? null,
            data: $response['data'] ?? null,
            errors: $response['errors'] ?? null,
            rawData: $response,
        );
    }
}
