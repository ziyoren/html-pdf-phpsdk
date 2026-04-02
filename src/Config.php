<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf;

use InvalidArgumentException;

class Config
{
    public readonly string $baseUrl;
    public readonly string $apiKey;
    public readonly array $guzzleOptions;

    public function __construct(
        string $baseUrl,
        string $apiKey,
        array $guzzleOptions = []
    ) {
        if (empty($apiKey)) {
            throw new InvalidArgumentException('API key is required');
        }

        $this->baseUrl = rtrim($baseUrl, '/');
        $this->apiKey = $apiKey;
        $this->guzzleOptions = $guzzleOptions;
    }

    public function getHttpClientConfig(): array
    {
        return array_merge([
            'base_uri' => $this->baseUrl,
            'timeout' => 30,
            'headers' => [
                'Accept' => 'application/json',
                'X-API-Key' => $this->apiKey,
            ],
        ], $this->guzzleOptions);
    }
}
