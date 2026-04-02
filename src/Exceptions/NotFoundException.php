<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Exceptions;

class NotFoundException extends PdfSdkException
{
    public function __construct(
        string $message = 'Resource not found',
        ?array $responseBody = null,
        ?\Exception $previous = null
    ) {
        parent::__construct($message, 404, $previous, $responseBody);
    }
}
