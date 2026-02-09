<?php

namespace Aftandilmmd\OderoPayment\Contracts;

use Aftandilmmd\OderoPayment\DTOs\Response\BinResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\BuyerResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\CardStorageResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\CheckoutInitResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\InstallmentResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\OderoResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\PartialRefundResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\PayByLinkResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\PaymentReportResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\PaymentResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\RefundResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\SearchPaymentsResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\SubscriptionResponse;
use Aftandilmmd\OderoPayment\DTOs\Response\ThreeDsInitResponse;

interface OderoServiceInterface
{
    // Checkout
    public function initCheckout(array $data): CheckoutInitResponse;

    public function retrieveCheckout(string $token): PaymentResponse;

    // Card Payments (Non-3D)
    public function createPayment(array $data): PaymentResponse;

    // 3D Secure
    public function init3dsPayment(array $data): ThreeDsInitResponse;

    public function complete3dsPayment(int $paymentId): PaymentResponse;

    // Pre-Authorization
    public function postAuthPayment(int $paymentId, float $paidPrice): PaymentResponse;

    // Refunds
    public function refund(int $paymentId, ?string $conversationId = null, ?string $destinationType = null): RefundResponse;

    public function retrieveRefund(int $refundId): RefundResponse;

    public function partialRefund(int $paymentTransactionId, ?float $refundPrice = null, ?string $conversationId = null, ?string $destinationType = null): PartialRefundResponse;

    public function retrievePartialRefund(int $id): PartialRefundResponse;

    // Payment Reporting
    public function retrievePayment(int $paymentId): PaymentReportResponse;

    public function searchPayments(array $filters = []): SearchPaymentsResponse;

    // Subscriptions
    public function retrieveSubscription(int $id): SubscriptionResponse;

    public function searchSubscriptions(array $filters = []): OderoResponse;

    public function updateSubscriptionStatus(int $id, int $status): OderoResponse;

    // Pay by Link
    public function createPayByLink(array $data): PayByLinkResponse;

    public function updatePayByLink(int $id, array $data): PayByLinkResponse;

    public function retrievePayByLink(int $id): PayByLinkResponse;

    // Card Storage
    public function searchStoredCards(array $filters = []): CardStorageResponse;

    public function deleteStoredCard(array $params): OderoResponse;

    // BIN & Installments
    public function getInstallments(float $price, string $currency, ?string $binNumber = null): InstallmentResponse;

    public function lookupBin(string $binNumber): BinResponse;

    // Buyers
    public function createBuyer(array $data): BuyerResponse;

    public function updateBuyer(int $id, array $data): BuyerResponse;

    public function retrieveBuyer(int $id): BuyerResponse;

    // Payment Transactions
    public function approveTransactions(array $ids, bool $isTransactional = false): OderoResponse;

    public function disapproveTransactions(array $ids, bool $isTransactional = false): OderoResponse;
}
