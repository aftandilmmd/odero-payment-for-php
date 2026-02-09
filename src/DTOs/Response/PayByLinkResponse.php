<?php

namespace Aftandilmmd\OderoPayment\DTOs\Response;

readonly class PayByLinkResponse extends OderoResponse
{
    public function __construct(
        public ?int $id = null,
        public ?string $status = null,
        public ?string $name = null,
        public ?string $description = null,
        public ?float $price = null,
        public ?int $stock = null,
        public ?int $soldCount = null,
        public ?string $enabledInstallments = null,
        public ?string $expireDate = null,
        public ?string $token = null,
        public ?string $url = null,
        public ?string $qrCodeUrl = null,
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
            name: $data['name'] ?? null,
            description: $data['description'] ?? null,
            price: $data['price'] ?? null,
            stock: $data['stock'] ?? null,
            soldCount: $data['soldCount'] ?? null,
            enabledInstallments: $data['enabledInstallments'] ?? null,
            expireDate: $data['expireDate'] ?? null,
            token: $data['token'] ?? null,
            url: $data['url'] ?? null,
            qrCodeUrl: $data['qrCodeUrl'] ?? null,
            data: $response['data'] ?? null,
            errors: $response['errors'] ?? null,
            rawData: $response,
        );
    }
}
