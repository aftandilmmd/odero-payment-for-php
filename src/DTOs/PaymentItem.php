<?php

namespace Aftandilmmd\OderoPayment\DTOs;

readonly class PaymentItem
{
    public function __construct(
        public string $name,
        public float $price,
        public ?string $externalId = null,
        public ?int $subMerchantId = null,
        public ?float $subMerchantPrice = null,
    ) {}

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'price' => $this->price,
            'externalId' => $this->externalId,
            'subMerchantId' => $this->subMerchantId,
            'subMerchantPrice' => $this->subMerchantPrice,
        ], fn ($value) => $value !== null);
    }
}
