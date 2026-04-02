<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Exceptions;

class ServerException extends PdfSdkException
{
    public function __construct(
        string $message = 'Server error',
        ?array $responseBody = null,
        ?\Exception $previous = null
    ) {
        parent::__construct($message, 500, $previous, $responseBody);
    }
}
