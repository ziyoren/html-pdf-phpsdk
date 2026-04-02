<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Exceptions;

class AuthenticationException extends PdfSdkException
{
    public function __construct(
        string $message = 'Authentication failed: invalid or missing API key',
        ?array $responseBody = null,
        ?\Exception $previous = null
    ) {
        parent::__construct($message, 401, $previous, $responseBody);
    }
}
