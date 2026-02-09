<?php

namespace Aftandilmmd\OderoPayment\DTOs\Response;

readonly class SearchPaymentsResponse extends OderoResponse
{
    public function __construct(
        public ?array $items = null,
        public ?int $totalSize = null,
        public ?int $size = null,
        ?array $data = null,
        ?array $errors = null,
        ?array $rawData = null,
    ) {
        parent::__construct($data, $errors, $rawData);
    }

    public static function fromArray(array $response): static
    {
        return new static(
            items: $response['items'] ?? null,
            totalSize: $response['totalSize'] ?? null,
            size: $response['size'] ?? null,
            data: $response['data'] ?? null,
            errors: $response['errors'] ?? null,
            rawData: $response,
        );
    }
}
