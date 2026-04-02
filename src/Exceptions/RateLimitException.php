<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Exceptions;

class RateLimitException extends PdfSdkException
{
    public function __construct(
        string $message = 'Rate limit exceeded',
        ?array $responseBody = null,
        ?\Exception $previous = null
    ) {
        parent::__construct($message, 429, $previous, $responseBody);
    }
}
