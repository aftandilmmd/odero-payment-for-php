<?php

namespace Aftandilmmd\OderoPayment\DTOs\Response;

readonly class PaymentReportResponse extends OderoResponse
{
    public function __construct(
        public ?int $id = null,
        public ?string $orderId = null,
        public ?string $conversationId = null,
        public ?string $createdDate = null,
        public ?string $updatedDate = null,
        public ?float $price = null,
        public ?float $paidPrice = null,
        public ?float $walletPrice = null,
        public ?string $paymentType = null,
        public ?string $paymentStatus = null,
        public ?string $currency = null,
        public ?array $paymentCard = null,
        public ?array $paymentRefunds = null,
        public ?array $paymentTransactions = null,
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
            orderId: $data['orderId'] ?? null,
            conversationId: $data['conversationId'] ?? null,
            createdDate: $data['createdDate'] ?? null,
            updatedDate: $data['updatedDate'] ?? null,
            price: $data['price'] ?? null,
            paidPrice: $data['paidPrice'] ?? null,
            walletPrice: $data['walletPrice'] ?? null,
            paymentType: $data['paymentType'] ?? null,
            paymentStatus: $data['paymentStatus'] ?? null,
            currency: $data['currency'] ?? null,
            paymentCard: $data['paymentCard'] ?? null,
            paymentRefunds: $data['paymentRefunds'] ?? null,
            paymentTransactions: $data['paymentTransactions'] ?? null,
            data: $response['data'] ?? null,
            errors: $response['errors'] ?? null,
            rawData: $response,
        );
    }
}
