<?php

namespace Aftandilmmd\OderoPayment\Services;

class SignatureGenerator
{
    public function __construct(
        private string $apiKey,
        private string $secretKey,
    ) {}

    /**
     * Generate the x-signature header value.
     *
     * Algorithm: base64(sha256(fullUrl + apiKey + secretKey + randomKey + requestBody))
     */
    public function generate(string $fullUrl, string $randomKey, string $requestBody = ''): string
    {
        $hashStr = $fullUrl.$this->apiKey.$this->secretKey.$randomKey.$requestBody;

        return base64_encode(hash('sha256', $hashStr, true));
    }

    public function getApiKey(): string
    {
        return $this->apiKey;
    }
}
