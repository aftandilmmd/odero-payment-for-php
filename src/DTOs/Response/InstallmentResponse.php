<?php

namespace Aftandilmmd\OderoPayment\DTOs\Response;

readonly class InstallmentResponse extends OderoResponse
{
    public function __construct(
        public ?string $binNumber = null,
        public ?float $price = null,
        public ?string $cardType = null,
        public ?string $cardAssociation = null,
        public ?string $cardBrand = null,
        public ?string $bankName = null,
        public ?int $bankCode = null,
        public ?bool $force3ds = null,
        public ?bool $commercial = null,
        public ?array $installmentPrices = null,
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
            price: $data['price'] ?? null,
            cardType: $data['cardType'] ?? null,
            cardAssociation: $data['cardAssociation'] ?? null,
            cardBrand: $data['cardBrand'] ?? null,
            bankName: $data['bankName'] ?? null,
            bankCode: $data['bankCode'] ?? null,
            force3ds: $data['force3ds'] ?? null,
            commercial: $data['commercial'] ?? null,
            installmentPrices: $data['installmentPrices'] ?? null,
            data: $response['data'] ?? null,
            errors: $response['errors'] ?? null,
            rawData: $response,
        );
    }
}
