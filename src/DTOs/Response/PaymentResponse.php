<?php

namespace Aftandilmmd\OderoPayment\DTOs\Response;

readonly class PaymentResponse extends OderoResponse
{
    public function __construct(
        public ?int $id = null,
        public ?string $conversationId = null,
        public ?string $orderId = null,
        public ?float $price = null,
        public ?float $paidPrice = null,
        public ?float $walletPrice = null,
        public ?int $installment = null,
        public ?string $paymentStatus = null,
        public ?string $paymentType = null,
        public ?string $paymentGroup = null,
        public ?string $paymentPhase = null,
        public ?string $currency = null,
        public ?bool $isThreeDS = null,
        public ?float $merchantCommissionRate = null,
        public ?float $merchantCommissionRateAmount = null,
        public ?float $pfCommissionRateAmount = null,
        public ?string $cardUserKey = null,
        public ?string $cardToken = null,
        public ?bool $paidWithStoredCard = null,
        public ?string $binNumber = null,
        public ?string $lastFourDigits = null,
        public ?string $cardType = null,
        public ?string $cardAssociation = null,
        public ?string $cardBrand = null,
        public ?string $cardHolderName = null,
        public ?int $buyerId = null,
        public ?string $createdDate = null,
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
            conversationId: $data['conversationId'] ?? null,
            orderId: $data['orderId'] ?? null,
            price: $data['price'] ?? null,
            paidPrice: $data['paidPrice'] ?? null,
            walletPrice: $data['walletPrice'] ?? null,
            installment: $data['installment'] ?? null,
            paymentStatus: $data['paymentStatus'] ?? null,
            paymentType: $data['paymentType'] ?? null,
            paymentGroup: $data['paymentGroup'] ?? null,
            paymentPhase: $data['paymentPhase'] ?? null,
            currency: $data['currency'] ?? null,
            isThreeDS: $data['isThreeDS'] ?? null,
            merchantCommissionRate: $data['merchantCommissionRate'] ?? null,
            merchantCommissionRateAmount: $data['merchantCommissionRateAmount'] ?? null,
            pfCommissionRateAmount: $data['pfCommissionRateAmount'] ?? null,
            cardUserKey: $data['cardUserKey'] ?? null,
            cardToken: $data['cardToken'] ?? null,
            paidWithStoredCard: $data['paidWithStoredCard'] ?? null,
            binNumber: $data['binNumber'] ?? null,
            lastFourDigits: $data['lastFourDigits'] ?? null,
            cardType: $data['cardType'] ?? null,
            cardAssociation: $data['cardAssociation'] ?? null,
            cardBrand: $data['cardBrand'] ?? null,
            cardHolderName: $data['cardHolderName'] ?? null,
            buyerId: $data['buyerId'] ?? null,
            createdDate: $data['createdDate'] ?? null,
            paymentTransactions: $data['paymentTransactions'] ?? null,
            data: $response['data'] ?? null,
            errors: $response['errors'] ?? null,
            rawData: $response,
        );
    }
}
