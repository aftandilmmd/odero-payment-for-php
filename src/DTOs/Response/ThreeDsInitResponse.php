<?php

namespace Aftandilmmd\OderoPayment\DTOs\Response;

readonly class ThreeDsInitResponse extends OderoResponse
{
    public function __construct(
        public ?string $htmlContent = null,
        public ?string $conversationId = null,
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
            htmlContent: $data['htmlContent'] ?? null,
            conversationId: $data['conversationId'] ?? null,
            data: $response['data'] ?? null,
            errors: $response['errors'] ?? null,
            rawData: $response,
        );
    }

    public function decodedHtml(): ?string
    {
        return $this->htmlContent ? base64_decode($this->htmlContent) : null;
    }
}
