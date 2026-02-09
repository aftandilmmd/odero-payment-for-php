<?php

namespace Aftandilmmd\OderoPayment\DTOs\Response;

readonly class SubscriptionResponse extends OderoResponse
{
    public function __construct(
        public ?int $id = null,
        public ?int $merchantId = null,
        public ?string $cardUserKey = null,
        public ?string $cardToken = null,
        public ?string $price = null,
        public ?string $periodType = null,
        public ?string $description = null,
        public ?string $nochargeDayCount = null,
        public ?string $nextPaymentDate = null,
        public ?int $status = null,
        public ?int $retryCount = null,
        public ?string $retryDate = null,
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
            merchantId: $data['merchantId'] ?? null,
            cardUserKey: $data['cardUserKey'] ?? null,
            cardToken: $data['cardToken'] ?? null,
            price: $data['price'] ?? null,
            periodType: $data['periodType'] ?? null,
            description: $data['description'] ?? null,
            nochargeDayCount: $data['nochargeDayCount'] ?? null,
            nextPaymentDate: $data['nextPaymentDate'] ?? null,
            status: $data['status'] ?? null,
            retryCount: $data['retryCount'] ?? null,
            retryDate: $data['retryDate'] ?? null,
            data: $response['data'] ?? null,
            errors: $response['errors'] ?? null,
            rawData: $response,
        );
    }
}
