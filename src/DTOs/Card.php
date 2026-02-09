<?php

namespace Aftandilmmd\OderoPayment\DTOs;

readonly class Card
{
    public function __construct(
        public ?string $cardHolderName = null,
        public ?string $cardNumber = null,
        public ?string $expireYear = null,
        public ?string $expireMonth = null,
        public ?string $cvc = null,
        public ?string $cardAlias = null,
        public ?string $cardUserKey = null,
        public ?string $cardToken = null,
        public ?bool $storeCardAfterSuccessPayment = null,
    ) {}

    public function toArray(): array
    {
        return array_filter([
            'cardHolderName' => $this->cardHolderName,
            'cardNumber' => $this->cardNumber,
            'expireYear' => $this->expireYear,
            'expireMonth' => $this->expireMonth,
            'cvc' => $this->cvc,
            'cardAlias' => $this->cardAlias,
            'cardUserKey' => $this->cardUserKey,
            'cardToken' => $this->cardToken,
            'storeCardAfterSuccessPayment' => $this->storeCardAfterSuccessPayment,
        ], fn ($value) => $value !== null);
    }
}
