<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Exceptions;

class ValidationException extends PdfSdkException
{
    public function __construct(
        string $message = 'Validation failed',
        ?array $responseBody = null,
        ?\Exception $previous = null
    ) {
        parent::__construct($message, 400, $previous, $responseBody);
    }
}
