<?php

namespace Aftandilmmd\OderoPayment\DTOs\Response;

readonly class BinResponse extends OderoResponse
{
    public function __construct(
        public ?string $binNumber = null,
        public ?string $cardType = null,
        public ?string $cardAssociation = null,
        public ?string $cardBrand = null,
        public ?string $bankName = null,
        public ?int $bankCode = null,
        public ?bool $commercial = null,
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
            binNumber: $data['binNumber'] ?? null,
            cardType: $data['cardType'] ?? null,
            cardAssociation: $data['cardAssociation'] ?? null,
            cardBrand: $data['cardBrand'] ?? null,
            bankName: $data['bankName'] ?? null,
            bankCode: $data['bankCode'] ?? null,
            commercial: $data['commercial'] ?? null,
            data: $response['data'] ?? null,
            errors: $response['errors'] ?? null,
            rawData: $response,
        );
    }
}
