<?php

namespace Aftandilmmd\OderoPayment\DTOs\Response;

readonly class PartialRefundResponse extends OderoResponse
{
    public function __construct(
        public ?int $id = null,
        public ?string $conversationId = null,
        public ?string $createdDate = null,
        public ?string $status = null,
        public ?bool $isAfterSettlement = null,
        public ?float $refundPrice = null,
        public ?float $refundBankPrice = null,
        public ?float $refundWalletPrice = null,
        public ?string $refundDestinationType = null,
        public ?string $currency = null,
        public ?int $paymentTransactionId = null,
        public ?int $paymentId = null,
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
            conversationId: $data['conversationId'] ?? null,
            createdDate: $data['createdDate'] ?? null,
            status: $data['status'] ?? null,
            isAfterSettlement: $data['isAfterSettlement'] ?? null,
            refundPrice: $data['refundPrice'] ?? null,
            refundBankPrice: $data['refundBankPrice'] ?? null,
            refundWalletPrice: $data['refundWalletPrice'] ?? null,
            refundDestinationType: $data['refundDestinationType'] ?? null,
            currency: $data['currency'] ?? null,
            paymentTransactionId: $data['paymentTransactionId'] ?? null,
            paymentId: $data['paymentId'] ?? null,
            data: $response['data'] ?? null,
            errors: $response['errors'] ?? null,
            rawData: $response,
        );
    }
}
