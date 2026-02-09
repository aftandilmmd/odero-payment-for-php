<?php

namespace Aftandilmmd\OderoPayment\Services;

use Aftandilmmd\OderoPayment\Contracts\OderoServiceInterface;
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
use Aftandilmmd\OderoPayment\Exceptions\OderoAuthenticationException;
use Aftandilmmd\OderoPayment\Exceptions\OderoException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use Psr\Log\LoggerInterface;

class OderoService implements OderoServiceInterface
{
    private Client $client;

    private ?LoggerInterface $logger;

    public function __construct(
        protected array $config,
        protected SignatureGenerator $signatureGenerator,
        ?Client $client = null,
        ?LoggerInterface $logger = null,
    ) {
        $this->client = $client ?? new Client(['timeout' => $this->config['timeout'] ?? 30]);
        $this->logger = $logger;
    }

    // ── Checkout ──

    public function initCheckout(array $data): CheckoutInitResponse
    {
        return CheckoutInitResponse::fromArray(
            $this->sendRequest('POST', '/payment/v1/checkout-payments/init', $data)
        );
    }

    public function retrieveCheckout(string $token): PaymentResponse
    {
        return PaymentResponse::fromArray(
            $this->sendRequest('GET', "/payment/v1/checkout-payments/{$token}")
        );
    }

    // ── Card Payments ──

    public function createPayment(array $data): PaymentResponse
    {
        return PaymentResponse::fromArray(
            $this->sendRequest('POST', '/payment/v1/card-payments', $data)
        );
    }

    // ── 3D Secure ──

    public function init3dsPayment(array $data): ThreeDsInitResponse
    {
        return ThreeDsInitResponse::fromArray(
            $this->sendRequest('POST', '/payment/v1/card-payments', $data)
        );
    }

    public function complete3dsPayment(int $paymentId): PaymentResponse
    {
        return PaymentResponse::fromArray(
            $this->sendRequest('POST', '/payment/v1/card-payments/3ds-complete', ['paymentId' => $paymentId])
        );
    }

    // ── Pre-Authorization ──

    public function postAuthPayment(int $paymentId, float $paidPrice): PaymentResponse
    {
        return PaymentResponse::fromArray(
            $this->sendRequest('POST', "/payment/v1/card-payments/{$paymentId}/post-auth", ['paidPrice' => $paidPrice])
        );
    }

    // ── Refunds ──

    public function refund(int $paymentId, ?string $conversationId = null, ?string $destinationType = null): RefundResponse
    {
        return RefundResponse::fromArray(
            $this->sendRequest('POST', '/payment/v1/refunds', array_filter([
                'paymentId' => $paymentId,
                'conversationId' => $conversationId,
                'refundDestinationType' => $destinationType,
            ], fn ($v) => $v !== null))
        );
    }

    public function retrieveRefund(int $refundId): RefundResponse
    {
        return RefundResponse::fromArray(
            $this->sendRequest('GET', "/payment/v1/refunds/{$refundId}")
        );
    }

    public function partialRefund(int $paymentTransactionId, ?float $refundPrice = null, ?string $conversationId = null, ?string $destinationType = null): PartialRefundResponse
    {
        return PartialRefundResponse::fromArray(
            $this->sendRequest('POST', '/payment/v1/refund-transactions', array_filter([
                'paymentTransactionId' => $paymentTransactionId,
                'refundPrice' => $refundPrice,
                'conversationId' => $conversationId,
                'refundDestinationType' => $destinationType,
            ], fn ($v) => $v !== null))
        );
    }

    public function retrievePartialRefund(int $id): PartialRefundResponse
    {
        return PartialRefundResponse::fromArray(
            $this->sendRequest('GET', "/payment/v1/refund-transactions/{$id}")
        );
    }

    // ── Payment Reporting ──

    public function retrievePayment(int $paymentId): PaymentReportResponse
    {
        return PaymentReportResponse::fromArray(
            $this->sendRequest('GET', "/payment-reporting/v1/payments/{$paymentId}")
        );
    }

    public function searchPayments(array $filters = []): SearchPaymentsResponse
    {
        return SearchPaymentsResponse::fromArray(
            $this->sendRequest('GET', '/payment-reporting/v1/payments', query: $filters)
        );
    }

    // ── Subscriptions ──

    public function retrieveSubscription(int $id): SubscriptionResponse
    {
        return SubscriptionResponse::fromArray(
            $this->sendRequest('GET', "/payment/v1/subscription/retrieve-subscription-id/{$id}")
        );
    }

    public function searchSubscriptions(array $filters = []): OderoResponse
    {
        return OderoResponse::fromArray(
            $this->sendRequest('GET', '/payment/v1/subscription', query: $filters)
        );
    }

    public function updateSubscriptionStatus(int $id, int $status): OderoResponse
    {
        return OderoResponse::fromArray(
            $this->sendRequest('POST', "/payment/v1/subscription/{$id}/update-status", ['subscriptionStatus' => $status])
        );
    }

    // ── Pay by Link ──

    public function createPayByLink(array $data): PayByLinkResponse
    {
        return PayByLinkResponse::fromArray(
            $this->sendRequest('POST', '/tokenlink/v1/products', $data)
        );
    }

    public function updatePayByLink(int $id, array $data): PayByLinkResponse
    {
        return PayByLinkResponse::fromArray(
            $this->sendRequest('PUT', "/tokenlink/v1/products/{$id}", $data)
        );
    }

    public function retrievePayByLink(int $id): PayByLinkResponse
    {
        return PayByLinkResponse::fromArray(
            $this->sendRequest('GET', "/tokenlink/v1/products/{$id}")
        );
    }

    // ── Card Storage ──

    public function searchStoredCards(array $filters = []): CardStorageResponse
    {
        return CardStorageResponse::fromArray(
            $this->sendRequest('GET', '/payment/v1/cards', query: $filters)
        );
    }

    public function deleteStoredCard(array $params): OderoResponse
    {
        return OderoResponse::fromArray(
            $this->sendRequest('DELETE', '/payment/v1/cards', query: $params)
        );
    }

    // ── BIN & Installments ──

    public function getInstallments(float $price, string $currency, ?string $binNumber = null): InstallmentResponse
    {
        return InstallmentResponse::fromArray(
            $this->sendRequest('POST', '/payment/v1/installment-prices', array_filter([
                'price' => $price,
                'currency' => $currency,
                'binNumber' => $binNumber,
            ], fn ($v) => $v !== null))
        );
    }

    public function lookupBin(string $binNumber): BinResponse
    {
        return BinResponse::fromArray(
            $this->sendRequest('POST', '/payment/v1/bin-numbers/lookup', ['binNumber' => $binNumber])
        );
    }

    // ── Buyers ──

    public function createBuyer(array $data): BuyerResponse
    {
        return BuyerResponse::fromArray(
            $this->sendRequest('POST', '/onboarding/v1/buyers', $data)
        );
    }

    public function updateBuyer(int $id, array $data): BuyerResponse
    {
        return BuyerResponse::fromArray(
            $this->sendRequest('PUT', "/onboarding/v1/buyers/{$id}", $data)
        );
    }

    public function retrieveBuyer(int $id): BuyerResponse
    {
        return BuyerResponse::fromArray(
            $this->sendRequest('GET', "/onboarding/v1/buyers/{$id}")
        );
    }

    // ── Payment Transactions ──

    public function approveTransactions(array $ids, bool $isTransactional = false): OderoResponse
    {
        return OderoResponse::fromArray(
            $this->sendRequest('POST', '/payment/v1/payment-transactions/approve', [
                'paymentTransactionIds' => $ids,
                'isTransactional' => $isTransactional,
            ])
        );
    }

    public function disapproveTransactions(array $ids, bool $isTransactional = false): OderoResponse
    {
        return OderoResponse::fromArray(
            $this->sendRequest('POST', '/payment/v1/payment-transactions/disapprove', [
                'paymentTransactionIds' => $ids,
                'isTransactional' => $isTransactional,
            ])
        );
    }

    // ── Internal ──

    protected function baseUrl(): string
    {
        $region = $this->config['region'] ?? 'az';
        $mode = ($this->config['sandbox'] ?? true) ? 'sandbox' : 'live';

        return $this->config['base_urls'][$region][$mode];
    }

    protected function generateUuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    /**
     * @throws OderoException
     * @throws OderoAuthenticationException
     */
    protected function sendRequest(string $method, string $path, array $data = [], array $query = []): array
    {
        $fullUrl = $this->baseUrl() . $path;

        if ($query) {
            $fullUrl .= '?' . http_build_query($query);
        }

        $randomKey = $this->generateUuid();
        $requestBody = ($method !== 'GET' && ! empty($data)) ? json_encode($data) : '';

        $signature = $this->signatureGenerator->generate($fullUrl, $randomKey, $requestBody);

        $headers = [
            'x-api-key' => $this->signatureGenerator->getApiKey(),
            'x-rnd-key' => $randomKey,
            'x-auth-version' => $this->config['auth_version'] ?? 'V1',
            'x-signature' => $signature,
            'Content-Type' => 'application/json',
        ];

        if ($this->logger && ($this->config['logging']['enabled'] ?? false)) {
            $this->logger->debug('Odero API Request', ['method' => $method, 'url' => $fullUrl, 'body' => $data]);
        }

        $options = ['headers' => $headers];

        if ($method !== 'GET' && ! empty($data)) {
            $options['json'] = $data;
        }

        if ($query && $method === 'GET') {
            $options['query'] = $query;
        }

        $retryTimes = $this->config['retry']['times'] ?? 3;
        $retrySleep = $this->config['retry']['sleep'] ?? 100;
        $lastException = null;
        $response = null;

        for ($attempt = 0; $attempt <= $retryTimes; $attempt++) {
            if ($attempt > 0) {
                usleep($retrySleep * 1000);
            }

            try {
                $response = $this->client->request($method, $fullUrl, $options);

                break;
            } catch (ConnectException $e) {
                $lastException = $e;

                continue;
            } catch (RequestException $e) {
                if ($e->hasResponse()) {
                    $response = $e->getResponse();
                    $statusCode = $response->getStatusCode();

                    if ($statusCode >= 500) {
                        $lastException = $e;

                        continue;
                    }

                    break;
                }

                $lastException = $e;

                continue;
            }
        }

        if ($response === null) {
            throw new OderoException(
                'Odero API connection failed after ' . ($retryTimes + 1) . ' attempts: ' . ($lastException?->getMessage() ?? 'Unknown error'),
                0,
            );
        }

        $statusCode = $response->getStatusCode();
        $body = json_decode($response->getBody()->getContents(), true) ?? [];

        if ($this->logger && ($this->config['logging']['enabled'] ?? false)) {
            $this->logger->debug('Odero API Response', ['status' => $statusCode, 'body' => $body]);
        }

        if ($statusCode === 401) {
            throw new OderoAuthenticationException('OderoPay authentication failed.', 401);
        }

        if ($statusCode >= 400) {
            throw new OderoException(
                $body['errors']['errorDescription'] ?? $body['message'] ?? 'Odero API error',
                $statusCode,
                $body['errors'] ?? null,
            );
        }

        return $body;
    }
}
